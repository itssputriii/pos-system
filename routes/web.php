<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\PurchasesController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\PurchaseReportController;
use App\Http\Controllers\ProfitLossReportController;
use App\Http\Controllers\LogHistoryReportController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');
});

// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth', 'role:admin']);

// Route::get('/dashboard', function () {
//     return view('dashboard.index');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/users/data', [UserController::class, 'getData'])->name('users.data');
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit'); 
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('/products/data', [ProductController::class, 'getData'])->name('products.data');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/categories/data', [CategoryController::class, 'getData'])->name('categories.data');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

Route::get('/customers/data', [CustomerController::class, 'getData'])->name('customers.data');
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

Route::get('/suppliers/data', [SupplierController::class, 'getData'])->name('suppliers.data');
Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

Route::get('/sales/product/{id}', [SalesController::class, 'getProduct'])->name('sales.product');
Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
Route::get('/sales/{id}', [SalesController::class, 'show'])->name('sales.show');
Route::delete('/sales/{id}', [SalesController::class, 'destroy'])->name('sales.destroy');
Route::get('/sales/print/{id}', [SalesController::class, 'print'])->name('sales.print');

Route::get('/purchases/data', [PurchasesController::class, 'getData'])->name('purchases.data');
Route::get('/purchases', [PurchasesController::class, 'index'])->name('purchases.index');
Route::post('/purchases', [PurchasesController::class, 'store'])->name('purchases.store');
Route::get('/purchases/{purchase}/edit', [PurchasesController::class, 'edit'])->name('purchases.edit');
Route::put('/purchases/{purchase}', [PurchasesController::class, 'update'])->name('purchases.update');
Route::delete('/purchases/{purchase}', [PurchasesController::class, 'destroy'])->name('purchases.destroy');

Route::get('/cash/data', [CashController::class, 'getData'])->name('cash.data');
Route::get('/cash', [CashController::class, 'index'])->name('cash.index');
Route::post('/cash', [CashController::class, 'store'])->name('cash.store');
Route::get('/cash/{cash}/edit', [CashController::class, 'edit'])->name('cash.edit');
Route::put('/cash/{cash}', [CashController::class, 'update'])->name('cash.update');
Route::delete('/cash/{cash}', [CashController::class, 'destroy'])->name('cash.destroy');

Route::get('/transactions', [TransactionsController::class, 'index'])->name('transactions.index');
Route::get('/transactions/data', [TransactionsController::class, 'getData'])->name('transactions.data');
Route::post('/transactions', [TransactionsController::class, 'store'])->name('transactions.store');
Route::get('/transactions/{id}', [TransactionsController::class, 'show'])->name('transactions.show');
Route::get('/transactions/{id}/edit', [TransactionsController::class, 'edit'])->name('transactions.edit');
Route::put('/transactions/{id}', [TransactionsController::class, 'update'])->name('transactions.update');
Route::delete('/transactions/{id}', [TransactionsController::class, 'destroy'])->name('transactions.destroy');

Route::get('/opname/data', [OpnameController::class, 'getData'])->name('opname.data');
Route::get('/opname', [OpnameController::class, 'index'])->name('opname.index');
Route::post('/opname', [OpnameController::class, 'store'])->name('opname.store');
Route::get('/opname/{id}', [OpnameController::class, 'show'])->name('opname.show');
Route::put('/opname/{id}', [OpnameController::class, 'update'])->name('opname.update');
Route::delete('/opname/{id}', [OpnameController::class, 'destroy'])->name('opname.destroy');

Route::get('/adjustments/data', [AdjustmentController::class, 'getData'])->name('adjustments.data');
Route::get('/adjustments', [AdjustmentController::class, 'index'])->name('adjustments.index');
Route::post('/adjustments', [AdjustmentController::class, 'store'])->name('adjustments.store');
Route::get('/adjustments/{id}/edit', [AdjustmentController::class, 'edit'])->name('adjustments.edit');
Route::put('/adjustments/{id}', [AdjustmentController::class, 'update'])->name('adjustments.update');
Route::delete('/adjustments/{id}', [AdjustmentController::class, 'destroy'])->name('adjustments.destroy');

Route::get('/company-profile', [CompanyProfileController::class, 'index'])->name('company.index');
Route::post('/company-profile/{id}', [CompanyProfileController::class, 'update'])->name('company.update');

Route::get('/social-media', [SocialMediaController::class, 'index'])->name('social-media.index');
Route::get('/social-media/{id}', [SocialMediaController::class, 'show'])->name('social-media.show');
Route::post('/social-media', [SocialMediaController::class, 'store'])->name('social-media.store');
Route::post('/social-media/{id}', [SocialMediaController::class, 'update'])->name('social-media.update');
Route::delete('/social-media/{id}', [SocialMediaController::class, 'destroy'])->name('social-media.destroy');

Route::prefix('reports')->group(function () {
    Route::get('/sales', [SalesReportController::class, 'sales'])->name('reports.sales');
    Route::get('/purchase', [PurchaseReportController::class, 'purchase'])->name('reports.purchase');
    Route::get('/profitloss', [ProfitLossReportController::class, 'profitloss'])->name('reports.profitloss');
    Route::get('/loghistory', [LogHistoryReportController::class, 'loghistory'])->name('reports.loghistories');
});
