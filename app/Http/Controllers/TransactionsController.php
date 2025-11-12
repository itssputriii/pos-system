<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\Cash;
use App\Models\ProfitLoss;
use App\Models\LogHistory;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class TransactionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = TransactionCategory::all();
        $cashList = Cash::all();
        return view('transactions.index', compact('categories', 'cashList'));
    }

    public function getData()
    {
        $transactions = Transaction::with(['category', 'cash'])
            ->orderBy('date', 'desc') 
            ->orderBy('created_at', 'desc'); 

        return DataTables::of($transactions)
            ->addIndexColumn()
            ->addColumn('category', fn($row) => $row->category->name ?? '-')
            ->addColumn('cash', fn($row) => $row->cash->name ?? '-')
            ->addColumn('image', fn($row) =>
                $row->image
                    ? '<img src="' . asset('storage/' . $row->image) . '" width="50" class="rounded"/>'
                    : '-'
            )
            ->addColumn('actions', function ($row) {
                $viewBtn = '<button class="btn btn-info btn-sm viewBtn" data-id="' . $row->id . '">
                    <i class="fa fa-eye"></i>
                </button>';
                $editBtn = '<button class="btn btn-primary btn-sm editBtn" data-id="' . $row->id . '">
                    <i class="fa fa-edit"></i>
                </button>';
                $deleteBtn = '<button class="btn btn-danger btn-sm deleteBtn" data-id="' . $row->id . '">
                    <i class="fa fa-trash"></i>
                </button>';
                return $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['actions', 'image'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cash,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'date',
                'transaction_category_id',
                'cash_id',
                'name',
                'amount',
                'description'
            ]);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('transactions', 'public');
            }

            $transaction = Transaction::create($data);

            LogHistory::create([
                'table_name' => 'transactions',
                'entity_id' => $transaction->id,
                'action' => 'created',
                'user' => auth()->id() ?? 1,
                'old_data' => null,
                'new_data' => json_encode($transaction->toArray()),
                'timestamp' => now(),
            ]);

            ProfitLoss::create([
                'cash_id' => $transaction->cash_id,
                'transaction_id' => $transaction->id,
                'order_id' => null,
                'purchase_id' => null,
                'date' => $transaction->date,
                'category' => $transaction->category->name ?? 'Other',
                'amount' => $transaction->amount,
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan transaksi!',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        $transaction = Transaction::with(['category', 'cash'])->findOrFail($id);

        return response()->json([
            'id' => $transaction->id,
            'date' => $transaction->date,
            'transaction_category_id' => $transaction->transaction_category_id,
            'cash_id' => $transaction->cash_id,
            'name' => $transaction->name,
            'amount' => $transaction->amount,
            'description' => $transaction->description,
            'image' => $transaction->image,
        ]);
    }

    public function show($id)
    {
        $transaction = Transaction::with(['category', 'cash'])->findOrFail($id);

        return response()->json([
            'date' => $transaction->date,
            'category' => $transaction->category->name ?? '-',
            'cash' => $transaction->cash->name ?? '-',
            'name' => $transaction->name,
            'amount' => $transaction->amount,
            'description' => $transaction->description,
            'image' => $transaction->image,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cash,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'date',
                'transaction_category_id',
                'cash_id',
                'name',
                'amount',
                'description'
            ]);

            if ($request->hasFile('image')) {
                if ($transaction->image && file_exists(storage_path('app/public/' . $transaction->image))) {
                    unlink(storage_path('app/public/' . $transaction->image));
                }
                $data['image'] = $request->file('image')->store('transactions', 'public');
            }

            $oldData = $transaction->toArray();
            $transaction->update($data);

            LogHistory::create([
                'table_name' => 'transactions',
                'entity_id' => $transaction->id,
                'action' => 'updated',
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => json_encode($transaction->toArray()),
                'timestamp' => now(),
            ]);

            $profitLoss = ProfitLoss::where('transaction_id', $transaction->id)->first();
            if ($profitLoss) {
                $profitLoss->update([
                    'cash_id' => $transaction->cash_id,
                    'date' => $transaction->date,
                    'amount' => $transaction->amount,
                    'category' => $transaction->category->name ?? 'Other',
                ]);
            } else {
                ProfitLoss::create([
                    'cash_id' => $transaction->cash_id,
                    'transaction_id' => $transaction->id,
                    'order_id' => null,
                    'purchase_id' => null,
                    'date' => $transaction->date,
                    'category' => $transaction->category->name ?? 'Other',
                    'amount' => $transaction->amount,
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diperbarui!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui transaksi!',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        DB::beginTransaction();
        try {
            if ($transaction->image && file_exists(storage_path('app/public/' . $transaction->image))) {
                unlink(storage_path('app/public/' . $transaction->image));
            }

            ProfitLoss::where('transaction_id', $transaction->id)->delete();

            $oldData = $transaction->toArray();
            $transaction->delete();
            DB::commit();

            LogHistory::create([
                'table_name' => 'transactions',
                'entity_id' => $transaction->id,
                'action' => 'deleted',
                'user' => auth()->id() ?? 1,
                'old_data' => json_encode($oldData),
                'new_data' => null,
                'timestamp' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus transaksi!',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }
}
