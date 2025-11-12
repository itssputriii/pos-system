<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Cash;
use App\Models\Transaction;
use App\Models\ProfitLoss;
use App\Models\LogHistory;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionCategory;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['unit', 'productUnits' => fn($q) => $q->where('is_base', true)])
            ->where('status_active', 1)
            ->orderBy('base_stock', 'asc')
            ->get();

        $customers = Customer::all();
        $cashList = Cash::all();

        return view('sales.index', compact('products', 'customers', 'cashList'));
    }

    public function getProduct($id)
    {
        $product = Product::with(['unit', 'productUnits' => fn($q) => $q->where('is_base', true)])->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['customer_id' => $request->customer_id ?: null]);

        $validator = Validator::make($request->all(), [
            'customer_id' => 'nullable|exists:customers,id',
            'cash_id' => 'required|exists:cash,id',
            'type_payment' => 'required|in:cash,transfer,card',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.order_price' => 'required|numeric|min:0',
            'percent_discount' => 'nullable|numeric|min:0|max:100',
            'amount_discount' => 'nullable|numeric|min:0',
            'input_payment' => 'required|numeric|min:0',
            'return_payment' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . mt_rand(1000, 9999);
            $totalCostBefore = collect($request->items)->sum(fn($item) => $item['quantity'] * $item['order_price']);

            $order = Order::create([
                'order_date' => now(),
                'order_number' => $orderNumber,
                'customer_id' => $request->customer_id ?: null,
                'cash_id' => $request->cash_id,
                'type_payment' => $request->type_payment,
                'percent_discount' => $request->percent_discount ?? 0,
                'amount_discount' => $request->amount_discount ?? 0,
                'total_cost_before' => $totalCostBefore,
                'total_cost' => $totalCostBefore - ($request->amount_discount ?? 0),
                'input_payment' => $request->input_payment,
                'return_payment' => $request->return_payment,
                'status' => 'completed',
            ]);

            $order->customer_name = optional($order->customer)->name ?? 'General';

            LogHistory::create([
                'table_name' => 'orders',
                'entity_id' => $order->id,
                'action' => 'created',
                'user' => auth()->id() ?? 1,
                'old_data' => null,
                'new_data' => json_encode($order->toArray()),
                'timestamp' => now(),
            ]);

            ProfitLoss::create([
                'cash_id' => $order->cash_id,
                'order_id' => $order->id,
                'purchase_id' => null,
                'transaction_id' => null,
                'date' => now(),
                'category' => 'Sales',
                'amount' => $order->total_cost,
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'order_price' => $item['order_price'],
                    'total_price' => $item['quantity'] * $item['order_price'],
                ]);

                $product = Product::find($item['product_id']);
                if ($product && $product->base_stock !== null) {
                    $product->base_stock -= $item['quantity'];
                    $product->save();
                }
            }

            Transaction::create([
                'date' => now(),
                'transaction_category_id' => TransactionCategory::firstWhere('name', 'Penjualan')->id ?? 1,
                'cash_id' => $request->cash_id,
                'name' => 'Pembayaran Order ' . $orderNumber,
                'amount' => $order->total_cost,
                'description' => 'Transaksi Sales POS',
            ]);

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Sales Store Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan transaksi!',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->merge(['customer_id' => $request->customer_id ?: null]);

        $validator = Validator::make($request->all(), [
            'customer_id' => 'nullable|exists:customers,id',
            'cash_id' => 'required|exists:cash,id',
            'type_payment' => 'required|in:cash,transfer,card',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.order_price' => 'required|numeric|min:0',
            'percent_discount' => 'nullable|numeric|min:0|max:100',
            'amount_discount' => 'nullable|numeric|min:0',
            'input_payment' => 'required|numeric|min:0',
            'return_payment' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
      
            foreach ($order->orderItems as $item) {
                $product = Product::find($item->product_id);
                if ($product && $product->base_stock !== null) {
                    $product->base_stock += $item->quantity;
                    $product->save();
                }
            }

            $totalCostBefore = collect($request->items)->sum(fn($item) => $item['quantity'] * $item['order_price']);

            $oldData = $order->toArray();
            $order->update([
                'customer_id' => $request->customer_id ?: null,
                'cash_id' => $request->cash_id,
                'type_payment' => $request->type_payment,
                'percent_discount' => $request->percent_discount ?? 0,
                'amount_discount' => $request->amount_discount ?? 0,
                'total_cost_before' => $totalCostBefore,
                'total_cost' => $totalCostBefore - ($request->amount_discount ?? 0),
                'input_payment' => $request->input_payment,
                'return_payment' => $request->return_payment,
            ]);

            LogHistory::create([
                'table_name' => 'orders',
                'entity_id' => $order->id,
                'action' => 'updated',
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => json_encode($order->toArray()),
                'timestamp' => now(),
            ]);

            $order->orderItems()->delete();

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'order_price' => $item['order_price'],
                    'total_price' => $item['quantity'] * $item['order_price'],
                ]);

            $product = Product::find($item['product_id']);
                if ($product && $product->base_stock !== null) {
                    $product->base_stock -= $item['quantity'];
                    $product->save();
                }
            }

            $profitLoss = ProfitLoss::where('order_id', $order->id)->first();
            if ($profitLoss) {
                $profitLoss->update([
                    'cash_id' => $order->cash_id,
                    'amount' => $order->total_cost,
                    'date' => now(),
                    'category' => 'Sales',
                ]);
            } else {
                ProfitLoss::create([
                    'cash_id' => $order->cash_id,
                    'order_id' => $order->id,
                    'purchase_id' => null,
                    'transaction_id' => null,
                    'date' => now(),
                    'category' => 'Sales',
                    'amount' => $order->total_cost,
                ]);
            }

            DB::commit();
                return response()->json(['success' => true, 'order_id' => $order->id]);
            } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Sales Update Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui transaksi!',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);

            foreach ($order->orderItems as $item) {
                $product = Product::find($item->product_id);
                if ($product && $product->base_stock !== null) {
                    $product->base_stock += $item->quantity;
                    $product->save();
                }
            }

            $order->orderItems()->delete();
            ProfitLoss::where('order_id', $order->id)->delete();

            $oldData = $order->toArray();
            $order->delete();

            LogHistory::create([
                'table_name' => 'orders',
                'entity_id' => $order->id,
                'action' => 'deleted',  
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => null,
                'timestamp' => now(),
            ]);

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $order = Order::with(['orderItems.product', 'customer', 'cash'])->findOrFail($id);
        return response()->json($order);
    }

    public function print($id)
    {
        $sale = Order::with(['orderItems.product', 'customer', 'cash'])->findOrFail($id);
        $sale->customer_name = optional($sale->customer)->name ?? 'General';
        $sale->transaction_time = $sale->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i');

        return view('sales.print', compact('sale'));
    }
}
