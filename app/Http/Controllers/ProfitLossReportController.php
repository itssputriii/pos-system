<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfitLoss;
use Carbon\Carbon;

class ProfitLossReportController extends Controller
{
    public function profitLoss(Request $request)
    {
        $startDate = $request->input('start_date') 
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->input('end_date') 
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfMonth();

        $profitLossRecords = ProfitLoss::with(['cash', 'order', 'purchase', 'transaction'])
            ->whereDate('date', '>=', $startDate->toDateString())
            ->whereDate('date', '<=', $endDate->toDateString())
            ->orderBy('date', 'asc')
            ->get();

        $sales = $profitLossRecords->filter(fn($r) => in_array(strtolower($r->category), ['sales', 'penjualan']));
        $purchases = $profitLossRecords->filter(fn($r) => in_array(strtolower($r->category), ['purchase', 'pembelian']));
        $transactions = $profitLossRecords->filter(fn($r) => in_array(strtolower($r->category), ['transaction', 'transaksi']));
        $adjustments = $profitLossRecords->filter(fn($r) => in_array(strtolower($r->category), ['adjustment', 'penyesuaian']));
        $stockOpnames = $profitLossRecords->filter(fn($r) => in_array(strtolower($r->category), ['stock opname', 'stok opname']));

        $totalIncome = $sales->sum('amount') 
            + $transactions->where('amount', '>', 0)->sum('amount');

        $totalExpense = abs($purchases->sum('amount')) 
            + abs($adjustments->where('amount', '<', 0)->sum('amount'));

        $profitLoss = $totalIncome - $totalExpense;

        return view('reports.profitloss', compact(
            'profitLossRecords',
            'sales',
            'purchases',
            'transactions',
            'adjustments',
            'stockOpnames',
            'totalIncome',
            'totalExpense',
            'profitLoss',
            'startDate',
            'endDate'
        ));

    }
}
