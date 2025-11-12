<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\ProfitLoss;
use App\Models\LogHistory;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PurchasesController extends Controller
{
    public function index()
    {
        return view('purchases.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $purchases = Purchase::with('supplier')->select('purchases.*');

            return DataTables::of($purchases)
                ->addIndexColumn()
                ->addColumn('supplier_name', fn($row) => $row->supplier->name ?? '-')
                ->editColumn('total_cost', fn($row) => 'Rp ' . number_format($row->total_cost, 0, ',', '.'))
                ->addColumn('action', function ($row) {
                    return '
                        <button class="btn btn-sm btn-primary edit-btn" data-id="' . $row->id . '">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">
                            <i class="fa fa-trash"></i>
                        </button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return response()->json(['message' => 'Invalid request'], 400);
    }

    /**
     * Store a newly created purchase and record ProfitLoss.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_date' => 'required|date',
            'purchase_number' => 'required|string|max:100|unique:purchases',
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'total_cost' => 'required|numeric',
            'status' => 'required|string|max:50',
            'type_payment' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal!',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $purchase = Purchase::create([
                'purchase_date' => $request->purchase_date,
                'purchase_number' => $request->purchase_number,
                'supplier_id' => $request->supplier_id,
                'cash_id' => $request->cash_id ?? 1, 
                'total_cost' => $request->total_cost,
                'status' => $request->status,
                'type_payment' => $request->type_payment,
                'description' => $request->description,
            ]);

            LogHistory::create([
                'table_name' => 'purchases',
                'entity_id' => $purchase->id,
                'action' => 'created',
                'user' => auth()->id() ?? 1,
                'old_data' => null,
                'new_data' => json_encode($purchase->toArray()),
                'timestamp' => now(),
            ]);

            ProfitLoss::create([
                'cash_id' => $purchase->cash_id,
                'purchase_id' => $purchase->id,
                'order_id' => null,
                'transaction_id' => null,
                'date' => $purchase->purchase_date,
                'category' => 'Purchase',
                'amount' => -$purchase->total_cost, 
            ]);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Pembelian berhasil ditambahkan!',
                'data' => $purchase
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified purchase.
     */
    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);
        return response()->json($purchase);
    }

    /**
     * Update the purchase and ProfitLoss record.
     */
    public function update(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'purchase_date' => 'required|date',
            'purchase_number' => 'required|string|max:100|unique:purchases,purchase_number,' . $purchase->id,
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'total_cost' => 'required|numeric',
            'status' => 'required|string|max:50',
            'type_payment' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal!',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $purchase->update([
                'purchase_date' => $request->purchase_date,
                'purchase_number' => $request->purchase_number,
                'supplier_id' => $request->supplier_id,
                'cash_id' => $request->cash_id ?? 1,
                'total_cost' => $request->total_cost,
                'status' => $request->status,
                'type_payment' => $request->type_payment,
                'description' => $request->description,
            ]);

            $profitLoss = ProfitLoss::firstOrCreate(
                ['purchase_id' => $purchase->id],
                [
                    'cash_id' => $purchase->cash_id,
                    'order_id' => null,
                    'transaction_id' => null,
                    'date' => $purchase->purchase_date,
                    'category' => 'Purchase',
                    'amount' => -$purchase->total_cost,
                ]
            );

            $oldData = $purchase->toArray();
            $profitLoss->update([
                'cash_id' => $purchase->cash_id,
                'amount' => -$purchase->total_cost,
                'date' => $purchase->purchase_date,
                'category' => 'Purchase',
            ]);

            LogHistory::create([
                'table_name' => 'purchases',
                'entity_id' => $purchase->id,
                'action' => 'updated',
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => json_encode($purchase->toArray()),
                'timestamp' => now(),
            ]);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Data pembelian berhasil diperbarui!',
                'data' => $purchase
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete purchase and optionally ProfitLoss.
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $purchase = Purchase::findOrFail($id);
            
            ProfitLoss::where('purchase_id', $purchase->id)->delete();

            $oldData = $purchase->toArray();
            $purchase->delete();

            LogHistory::create([
                'table_name' => 'purchases',
                'entity_id' => $purchase->id,
                'action' => 'deleted',
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => null,
                'timestamp' => now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data pembelian berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
