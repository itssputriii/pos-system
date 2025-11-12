<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OpnameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $products = Product::all();
        $warehouses = \App\Models\Warehouse::all();
        return view('opname.index', compact('products', 'warehouses'));
    }

    public function getData()
    {
        $data = StockOpname::withCount('details')->with('warehouse')->orderBy('created_at', 'desc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('total_items', function ($row) {
                return $row->details_count;
            })
            ->addColumn('warehouse', function ($row) {
        return $row->warehouse ? $row->warehouse->name : '-';
    })
            ->addColumn('action', function ($row) {
                return '
                    <button data-id="'.$row->id.'" class="editOpname btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                    <button data-id="'.$row->id.'" class="deleteOpname btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.system_stock' => 'required|numeric|min:0',
            'details.*.physical_stock' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $opname = StockOpname::create([
            'opname_number' => 'OPN-' . now()->format('YmdHis'),
            'opname_date' => $request->opname_date,
            'description' => $request->description,
            'warehouse_id' => $request->warehouse_id,
            'image' => $request->image ?? null,
        ]);

        foreach ($request->details as $detail) {
            $difference = $detail['physical_stock'] - $detail['system_stock'];

            StockOpnameDetail::create([
                'stock_opname_id' => $opname->id,
                'product_id' => $detail['product_id'],
                'system_stock' => $detail['system_stock'],
                'physical_stock' => $detail['physical_stock'],
                'difference' => $difference,
                'description_detail' => $detail['description_detail'] ?? null,
            ]);

            $product = Product::find($detail['product_id']);
            $product->update(['base_stock' => $detail['physical_stock']]);
        }

        return response()->json(['success' => 'Stock opname berhasil disimpan']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function show($id)
    {
        $opname = StockOpname::with(['details.product'])->findOrFail($id);
        return response()->json($opname);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.system_stock' => 'required|numeric|min:0',
            'details.*.physical_stock' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $opname = StockOpname::findOrFail($id);
        $opname->update([
            'opname_date' => $request->opname_date,
            'description' => $request->description,
            'warehouse_id' => $request->warehouse_id,
            'image' => $request->image ?? null,
        ]);

        $opname->details()->delete();

        foreach ($request->details as $detail) {
            $difference = $detail['physical_stock'] - $detail['system_stock'];

            StockOpnameDetail::create([
                'stock_opname_id' => $opname->id,
                'product_id' => $detail['product_id'],
                'system_stock' => $detail['system_stock'],
                'physical_stock' => $detail['physical_stock'],
                'difference' => $difference,
                'description_detail' => $detail['description_detail'] ?? null,
            ]);

            $product = Product::find($detail['product_id']);
            $product->update(['base_stock' => $detail['physical_stock']]);
        }

        return response()->json(['success' => 'Stock opname berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $opname = StockOpname::findOrFail($id);
        $opname->details()->delete();
        $opname->delete();

        return response()->json(['success' => 'Stock opname berhasil dihapus']);
    }
}
