<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;

class PurchaseReportController extends Controller
{
    public function purchase(Request $request)
    {
        $query = Purchase::with([
            'supplier', 
            'cash', 
            'purchaseItems.product.category' 
        ]);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('purchase_date', [$request->start_date, $request->end_date]);
        }

        $purchases = $query->orderBy('purchase_date', 'desc')->get();

        return view('reports.purchase', compact('purchases'));
    }
}
