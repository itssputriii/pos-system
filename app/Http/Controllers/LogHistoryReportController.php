<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LogHistoryReportController extends Controller
{
    public function loghistory(Request $request)
    {
        
        $query = LogHistory::with('userData')->orderBy('timestamp', 'desc');

        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user', $request->user_id);
        }

        if ($request->has('table_name') && $request->table_name != '') {
            $query->where('table_name', $request->table_name);
        }

        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('timestamp', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('timestamp', '<=', $request->to_date);
        }

        $logs = $query->paginate(10);

        $users = User::orderBy('name')->get();
        $tables = DB::table('log_histories')->select('table_name')->distinct()->pluck('table_name');

        return view('reports.loghistory', compact('logs', 'users', 'tables'));
    }
}