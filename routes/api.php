<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockLedgerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityLogController;
    
// Authentication
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->get('/user', [UserController::class, 'me']);

// Activity Logs
Route::apiResource('activity-logs', ActivityLogController::class);

// Users CRUD
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);


// Dashboard Stats
Route::get('/sales/total', [SaleController::class, 'totalSales']);
Route::get('/sales/weekly', [SaleController::class, 'weeklySales']);
Route::get('/products/total', [ProductController::class, 'totalCount']);


// Products
Route::apiResource('products', ProductController::class);


// Purchases
Route::apiResource('purchases', PurchaseController::class);
Route::post('/purchases/upload-excel', [PurchaseController::class, 'uploadExcel']);


// Sales
Route::apiResource('sales', SaleController::class);
Route::post('/sales/upload-excel', [SaleController::class, 'uploadExcel']);


// Customers
Route::apiResource('customers', CustomerController::class);


// Suppliers
Route::apiResource('suppliers', SupplierController::class);


// Stock Ledger
Route::apiResource('stock-ledgers', StockLedgerController::class);

Route::apiResource('expenses', ExpenseController::class);

Route::apiResource('services', ServiceController::class);

Route::get('/outstanding-debts', [CustomerController::class, 'outstandingDebts']);
// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API works!']);
});

Route::get('/dashboard/sales-chart', [DashboardController::class, 'salesChart']);
Route::get('/dashboard/top-products', [DashboardController::class, 'topProducts']);
Route::get('/dashboard/recent-activities', [DashboardController::class, 'recentActivities']);

