<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use App\Models\Product;
use App\Models\Warehouse;
use Yajra\DataTables\Facades\DataTables;

class AdjustmentController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('adjustments.index', compact('products'));
    }

    public function getData()
    {
        $adjustments = Adjustment::with(['details', 'warehouse'])->orderBy('id', 'desc');
        return DataTables::of($adjustments)
            ->addIndexColumn()
            ->addColumn('warehouse', fn($row) => $row->warehouse->name ?? '-')
            ->addColumn('action', function ($row) {
                return '<button data-id="'.$row->id.'" class="edit btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                        <button data-id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>';
            })
            ->editColumn('adjustment_date', fn($row) => date('d-m-Y', strtotime($row->adjustment_date)))
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'adjustment_number' => 'required|unique:adjustments,adjustment_number',
            'adjustment_date'   => 'required|date',
            'total'             => 'required|numeric',
            'warehouse_id'      => 'required|exists:warehouses,id',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|numeric',
        ]);

        $adjustment = Adjustment::create([
            'adjustment_number' => $request->adjustment_number,
            'adjustment_date'   => $request->adjustment_date,
            'description'       => $request->description,
            'total'             => $request->total,
            'warehouse_id'      => $request->warehouse_id,
        ]);

        foreach ($request->products ?? [] as $p) {
            $product = Product::find($p['product_id']);
            if ($product && isset($p['quantity'])) {
                $product->base_stock += (int)$p['quantity'];
                $product->save();

                AdjustmentDetail::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id'    => $product->id,
                    'name'          => $product->name,
                    'product_code'  => $product->product_code,
                    'quantity'      => (int)$p['quantity'],
                ]);
            }
        }

        return response()->json(['message' => 'Adjustment berhasil disimpan dan stok diperbarui', 'data' => $adjustment]);
    }

    public function edit($id)
    {
        $adjustment = Adjustment::with('details')->findOrFail($id);
        return response()->json($adjustment);
    }

    public function update(Request $request, $id)
    {
        $adjustment = Adjustment::findOrFail($id);

        $request->validate([
            'adjustment_number' => 'required|unique:adjustments,adjustment_number,'.$id,
            'adjustment_date'   => 'required|date',
            'total'             => 'required|numeric',
            'warehouse_id'      => 'required|exists:warehouses,id',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|numeric',
        ]);

        foreach ($adjustment->details as $oldDetail) {
            $product = Product::find($oldDetail->product_id);
            if ($product) {
                $product->base_stock -= $oldDetail->quantity;
                $product->save();
            }
        }

        $adjustment->update([
            'adjustment_number' => $request->adjustment_number,
            'adjustment_date'   => $request->adjustment_date,
            'description'       => $request->description,
            'total'             => $request->total,
            'warehouse_id'      => $request->warehouse_id,
        ]);

        $adjustment->details()->delete();

        foreach ($request->products ?? [] as $p) {
            $product = Product::find($p['product_id']);
            if ($product && isset($p['quantity'])) {
                $product->base_stock += (int)$p['quantity'];
                $product->save();

                AdjustmentDetail::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id'    => $product->id,
                    'name'          => $product->name,
                    'product_code'  => $product->product_code,
                    'quantity'      => (int)$p['quantity'],
                ]);
            }
        }

        return response()->json(['message' => 'Adjustment berhasil diperbarui dan stok disesuaikan', 'data' => $adjustment]);
    }

    public function destroy($id)
    {
        $adjustment = Adjustment::findOrFail($id);
        $adjustment->details()->delete();
        $adjustment->delete();

        return response()->json(['message' => 'Adjustment berhasil dihapus']);
    }
}
