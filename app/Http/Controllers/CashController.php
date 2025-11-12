<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cash;
use Yajra\DataTables\Facades\DataTables;

class CashController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cash.index');
    }

    public function getData()
    {
        try {
            $cash = Cash::query();

            return DataTables::of($cash)
                ->addIndexColumn()
                ->addColumn('amount', function($row) {
                    return $row->amount !== null ? number_format($row->amount, 0, ',', '.') : '0';
                })
                ->addColumn('action', function($row){
                    $editBtn = '<button class="btn btn-sm btn-primary editCash" data-id="'.$row->id.'">
                        <i class="fa fa-edit"></i>
                    </button>';
                    $deleteBtn = '<button class="btn btn-sm btn-danger deleteCash" data-id="'.$row->id.'">
                        <i class="fa fa-trash"></i>
                    </button>';
                    return $editBtn.' '.$deleteBtn;
                })
                ->rawColumns(['action'])
                ->make(true);

        } catch (\Exception $e) {

            return response()->json([
                'data' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cash,name',
            'amount' => 'required|numeric|min:0',
        ]);

        $cash = Cash::create($validated);

        return response()->json(['success' => true, 'message' => 'Cash berhasil dibuat', 'data' => $cash]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cash $cash)
    {
        return response()->json($cash);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cash $cash)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cash,name,' . $cash->id,
            'amount' => 'required|numeric|min:0',
        ]);

        $cash->update($validated);

        return response()->json(['success' => true, 'message' => 'Cash berhasil diupdate', 'data' => $cash]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cash $cash)
    {
        if($cash->orders()->count() || $cash->purchases()->count() || $cash->transactions()->count()) {
            return response()->json(['success' => false, 'message' => 'Cash ini memiliki relasi transaksi dan tidak bisa dihapus']);
        }

        $cash->delete();
        return response()->json(['success' => true, 'message' => 'Cash berhasil dihapus']);
    }
}
