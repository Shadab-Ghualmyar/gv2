<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\{AuthController, DashboardController, ProductController, PurchaseController, SaleController, CustomerController, SupplierController, BorrowController, ExpenseController, PaymentController, ReportController, UserController, StockAdjustmentController, CapitalController};

Route::post('/language', function (\Illuminate\Http\Request $r) {
    $locale = $r->validate(['locale' => 'required|in:en,dr,ps'])['locale'];
    session(['locale' => $locale]);
    return back();
})->name('language');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/products/units/purchase', [ProductController::class, 'storePurchaseUnit'])->name('products.units.purchase');
    Route::post('/products/units/selling', [ProductController::class, 'storeSellingUnit'])->name('products.units.selling');
    Route::resource('products', ProductController::class);
    Route::get('/stock-adjustments/create', [StockAdjustmentController::class, 'create'])->name('stock-adjustments.create');
    Route::post('/stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::resource('suppliers', SupplierController::class)->except(['show']);
    Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::resource('borrows', BorrowController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/borrows/{borrow}/payments', [BorrowController::class, 'receivePayment'])->name('borrows.payments');
    Route::post('/borrows/{borrow}/details/{detail}/return', [BorrowController::class, 'returnItem'])->name('borrows.returns');
    Route::resource('expenses', ExpenseController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);
    Route::get('/capital', [CapitalController::class, 'index'])->name('capital.index');
    Route::post('/capital', [CapitalController::class, 'store'])->name('capital.store');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::resource('users', UserController::class)->except(['show'])->middleware('can:manage-users');
});


