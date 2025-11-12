<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class SalesReportController extends Controller
{
     public function sales(Request $request)
    {
        $query = Order::with(['customer', 'orderItems.product']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('order_date', [$request->start_date, $request->end_date]);
        }

        $orders = $query->orderBy('order_date', 'desc')->get();

        return view('reports.sales', compact('orders'));
    }
}
