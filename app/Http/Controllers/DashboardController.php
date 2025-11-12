<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User as UserModel;
use App\Models\Product as ProductModel;
use App\Models\Category as CategoryModel;
use App\Models\Supplier as SupplierModel;
use App\Models\Customer as CustomerModel;
use App\Models\Purchase as PurchaseModel;
use App\Models\Transaction as TransactionModel;
use App\Models\ProfitLoss as ProfitLossModel;
use App\Models\Cash as CashModel;
use App\Models\Adjustment as AdjustmentModel;
use App\Models\StockOpname as StockOpnameModel;
use Spatie\Permission\Models\Role;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->roles->pluck('name')->first();

        $profileMap = [
            'admin' => [
                'display_name' => 'Jeon Wonwoo',
                'position' => 'Administrator',
                'avatar' => '../assets/images/avatars/01.png',
            ],
            'kasir' => [
                'display_name' => 'Kim Mingyu',
                'position' => 'Kasir',
                'avatar' => '../assets/images/avatars/avtar_1.png',
            ],
            'gudang' => [
                'display_name' => 'Gudang Utama',
                'position' => 'Gudang',
                'avatar' => '../assets/images/avatars/avtar_2.png',
            ],
        ];

        $userProfile = $profileMap[$role] ?? [
            'display_name' => $user->name,
            'position' => 'User',
            'avatar' => '../assets/images/avatars/default.png',
        ];


        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        $products = ProductModel::count();
        $suppliers = SupplierModel::count();
        $customers = CustomerModel::count();
        $purchases = PurchaseModel::count();
        $transactions = TransactionModel::count();
        $cash = CashModel::sum('amount');
        $profitLoss = ProfitLossModel::sum('amount');

        $summary = [
            'profit' => $profitLoss,
            'cash' => $cash,
            'lowStock' => ProductModel::where('base_stock', '<', 10)->count(),
        ];

        // ROLE ADMIN
        if ($role === 'admin') {
            $summary['todayProfit'] = ProfitLossModel::whereDate('date', $today)->sum('amount');
            $summary['thisMonthProfit'] = ProfitLossModel::whereBetween('date', [$thisMonth, Carbon::now()])->sum('amount');
            $summary['lastMonthProfit'] = ProfitLossModel::whereBetween('date', [$lastMonth, Carbon::now()->subMonth()->endOfMonth()])->sum('amount');
            $summary['users'] = UserModel::count();
            $summary['adminCount'] = UserModel::role('admin')->count();
            $summary['kasirCount'] = UserModel::role('kasir')->count();
            $summary['gudangCount'] = UserModel::role('gudang')->count();
            $summary['categories'] = CategoryModel::count();
            $summary['recentTransactions'] = TransactionModel::latest()->take(5)->get();
            $summary['recentPurchases'] = PurchaseModel::latest()->take(5)->get();
            $summary['recentUsers'] = UserModel::latest()->take(5)->get();

            $summary['todayTransactions'] = TransactionModel::whereDate('date', $today)->count();
            $summary['thisMonthTransactions'] = TransactionModel::whereBetween('date', [$thisMonth, Carbon::now()])->count();
        }

        // ROLE KASIR
        elseif ($role === 'kasir') {
            $transactionColumns = DB::getSchemaBuilder()->getColumnListing('transactions');
    
                $amountColumn = in_array('total', $transactionColumns) ? 'total' : 
                   (in_array('amount', $transactionColumns) ? 'amount' : 
                   (in_array('grand_total', $transactionColumns) ? 'grand_total' : 'total'));
    
            $summary['todaySales'] = TransactionModel::whereDate('date', $today)->sum($amountColumn);
            $summary['thisMonthSales'] = TransactionModel::whereBetween('date', [$thisMonth, Carbon::now()])->sum($amountColumn);
            $summary['todayTransactions'] = TransactionModel::whereDate('date', $today)->count();
            $summary['recentTransactions'] = TransactionModel::with('customer')->latest()->take(10)->get();
    
            if (in_array('category_id', $transactionColumns)) {

            $fashionCategory = CategoryModel::where('name', 'Fashion')->first();
            $fashionCategoryId = $fashionCategory ? $fashionCategory->id : null;

            $electronicsCategory = CategoryModel::where('name', 'Electronics')->first();
            $electronicsCategoryId = $electronicsCategory ? $electronicsCategory->id : null;

            if ($fashionCategoryId) {
                $summary['fashionSales'] = TransactionModel::where('category_id', $fashionCategoryId)
                    ->whereDate('date', $today)
                    ->sum($amountColumn);
            } else {
                $summary['fashionSales'] = 0;
            }

            if ($electronicsCategoryId) {
                $summary['electronicsSales'] = TransactionModel::where('category_id', $electronicsCategoryId)
                    ->whereDate('date', $today)
                    ->sum($amountColumn);
            } else {
                $summary['electronicsSales'] = 0;
            }

            } else {
                $summary['fashionSales'] = 0;
                $summary['electronicsSales'] = 0;
            }
        }

        // ROLE GUDANG
        elseif ($role === 'gudang') {
            $summary['categories'] = CategoryModel::count();
            $summary['stockOpname'] = StockOpnameModel::count();
            $summary['adjustments'] = AdjustmentModel::count();
            $summary['recentPurchases'] = PurchaseModel::with('supplier')->latest()->take(5)->get();
            $summary['lowStockProducts'] = ProductModel::with('category')->where('base_stock', '<', 10)->get();
    
            $fashionCategory = CategoryModel::where('name', 'Fashion')->first();
            $electronicsCategory = CategoryModel::where('name', 'Electronics')->first();
    
            $summary['fashionStock'] = $fashionCategory ? ProductModel::where('category_id', $fashionCategory->id)->sum('base_stock') : 0;
            $summary['electronicsStock'] = $electronicsCategory ? ProductModel::where('category_id', $electronicsCategory->id)->sum('base_stock') : 0;
    
            $summary['todayStockTotal'] = AdjustmentModel::whereDate('adjustment_date', $today)
                ->sum('total');
    
            $summary['todayPurchases'] = PurchaseModel::whereDate('purchase_date', $today)->count();
        }

        // ROLE TIDAK DIKENALI
        else {
            abort(403, 'Unauthorized Access');
        }

        return view('dashboard.index', compact(
            'purchases',
            'customers',
            'suppliers',
            'products',
            'transactions',
            'summary',
            'user',
            'role',
            'userProfile'
        ));
    }
}