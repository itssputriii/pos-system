<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\ProductImage;
use App\Models\ProductUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('products.index', [
            'categories' => Category::all(),
            'units' => Unit::all()
        ]);
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $data = Product::with(['category', 'unit'])
                ->orderBy('base_stock', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category', fn($row) => $row->category?->name ?? '-')
                ->addColumn('unit', fn($row) => $row->unit?->name ?? '-')

                ->addColumn('base_stock', function($row) {
                    if ($row->base_stock <= 5) {
                        return '<span class="badge bg-danger">'.$row->base_stock.'</span>';
                    } elseif ($row->base_stock <= 10) {
                        return '<span class="badge bg-warning text-dark">'.$row->base_stock.'</span>';
                    } else {
                        return '<span class="badge bg-success">'.$row->base_stock.'</span>';
                    }
                })

                ->addColumn('status_active', fn($row) => $row->status_active ? 'Active' : 'Nonaktif')
                ->addColumn('action', function ($row) {
                    return '<button data-id="'.$row->id.'" class="edit btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                        <button data-id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>';
                })

                ->rawColumns(['action', 'base_stock'])
                ->make(true);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'base_unit_id' => 'nullable|exists:units,id',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $productCode = 'PRD-' . strtoupper(Str::random(6));
        $slug = Str::slug($request->name) . '-' . strtolower(Str::random(5));

        $product = Product::create([
            'product_code'   => $productCode,
            'barcode'        => $request->barcode,
            'name'           => $request->name,
            'slug'           => $slug,
            'category_id'    => $request->category_id,
            'description'    => $request->description,
            'image'          => $imagePath,
            'status_active'  => $request->status_active ?? true,
            'status_discount'=> $request->status_discount ?? false,
            'status_display' => $request->status_display ?? true,
            'note'           => $request->note,
            'position'       => $request->position ?? 0,
            'reminder'       => $request->reminder,
            'link'           => $request->link,
            'expire_date'    => $request->expire_date,
            'sold'           => $request->sold ?? 0,
            'base_unit_id'   => $request->base_unit_id,
            'base_stock'     => $request->base_stock ?? 0,
        ]);

        if ($request->unit_ids && is_array($request->unit_ids)) {
            foreach ($request->unit_ids as $unit_id) {
                ProductUnit::create([
                    'product_id' => $product->id,
                    'unit_id' => $unit_id,
                    'conversion_factor' => 1,
                    'is_base' => false
                ]);
            }
        }

        return response()->json(['message' => 'Produk berhasil ditambahkan']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::with(['category', 'unit'])->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'base_unit_id' => 'nullable|exists:units,id',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'barcode'        => $request->barcode,
            'name'           => $request->name,
            'category_id'    => $request->category_id,
            'description'    => $request->description,
            'image'          => $imagePath,
            'status_active'  => $request->status_active ?? true,
            'status_discount'=> $request->status_discount ?? false,
            'status_display' => $request->status_display ?? true,
            'note'           => $request->note,
            'position'       => $request->position ?? 0,
            'reminder'       => $request->reminder,
            'link'           => $request->link,
            'expire_date'    => $request->expire_date,
            'sold'           => $request->sold ?? 0,
            'base_unit_id'   => $request->base_unit_id,
            'base_stock'     => $request->base_stock ?? 0,
        ]);

        return response()->json(['message' => 'Produk berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        ProductImage::where('product_id', $id)->delete();
        ProductUnit::where('product_id', $id)->delete();

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
