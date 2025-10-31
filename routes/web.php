<?php

use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\DasterController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportStockController;
use App\Http\Controllers\ReportSalesController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CurrentStockController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\PackageDealController;
use App\Http\Controllers\PackageBusinessController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\MasterHistoryStockController;
use Whoops\Run;

Route::middleware(['auth'])->group(function () {

    // Dashboard Owner
    Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/', function () {
        return view('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // CRUD Master Product
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');

    // CRUD Master Variant
    Route::get('/variant', [VariantController::class, 'index'])->name('variant.index');
    Route::get('/variant/create', [VariantController::class, 'create'])->name('variant.create');
    Route::post('/variant', [VariantController::class, 'store'])->name('variant.store');
    Route::delete('/variant/{id}', [VariantController::class, 'destroy'])->name('variant.destroy');
    Route::get('/variant/{id}/edit', [VariantController::class, 'edit'])->name('variant.edit');
    Route::put('/variant/{id}', [VariantController::class, 'update'])->name('variant.update');

    // CRUD Master Size
    Route::get('/size', [SizeController::class, 'index'])->name('size.index');
    Route::get('/size/create', [SizeController::class, 'create'])->name('size.create');
    Route::post('/size', [SizeController::class, 'store'])->name('size.store');
    Route::delete('/size/{id}', [SizeController::class, 'destroy'])->name('size.destroy');
    Route::get('/size/{id}/edit', [SizeController::class, 'edit'])->name('size.edit');
    Route::put('/size/{id}', [SizeController::class, 'update'])->name('size.update');

    // CRUD Produk
    Route::get('/daster', [DasterController::class, 'index'])->name('daster.index');
    Route::get('/daster/create', [DasterController::class, 'create'])->name('daster.create');
    Route::post('/daster', [DasterController::class, 'store'])->name('daster.store');
    Route::delete('/daster/{id}', [DasterController::class, 'destroy'])->name('daster.destroy');
    Route::get('/daster/{id}/edit', [DasterController::class, 'edit'])->name('daster.edit');
    Route::put('/daster/{id}', [DasterController::class, 'update'])->name('daster.update');
    Route::get('/daster/{id}/edit-massal', [DasterController::class, 'editMassal'])->name('daster.editMassal');
    Route::put('/daster/{id}/update-massal', [DasterController::class, 'updateMassal'])->name('daster.updateMassal');

    // CRUD Master Expense Categories
    Route::get('/expense-category', [ExpenseCategoryController::class, 'index'])->name('expense-category.index');
    Route::get('/expense-category/create', [ExpenseCategoryController::class, 'create'])->name('expense-category.create');
    Route::post('/expense-category', [ExpenseCategoryController::class, 'store'])->name('expense-category.store');
    Route::get('/expense-category/{id}/edit', [ExpenseCategoryController::class, 'edit'])->name('expense-category.edit');
    Route::put('/expense-category/{id}', [ExpenseCategoryController::class, 'update'])->name('expense-category.update');
    Route::delete('/expense-category/{id}', [ExpenseCategoryController::class, 'destroy'])->name('expense-category.destroy');

    // CRUD Master Expenses
    Route::get('/expense', [ExpenseController::class, 'index'])->name('expense.index');
    Route::get('/expense/create', [ExpenseController::class, 'create'])->name('expense.create');
    Route::post('/expense', [ExpenseController::class, 'store'])->name('expense.store');
    Route::get('/expense/{expense}/edit', [ExpenseController::class, 'edit'])->name('expense.edit');
    Route::put('/expense/{expense}', [ExpenseController::class, 'update'])->name('expense.update');
    Route::delete('/expense/{expense}', [ExpenseController::class, 'destroy'])->name('expense.destroy');
    Route::patch('/expense/{id}/pay', [ExpenseController::class, 'pay'])->name('expense.pay');

    // CRUD Master Asset
    Route::get('/asset', [AssetController::class, 'index'])->name('asset.index');
    Route::get('/asset/create', [AssetController::class, 'create'])->name('asset.create');
    Route::post('/asset', [AssetController::class, 'store'])->name('asset.store');
    Route::delete('/asset/{id}', [AssetController::class, 'destroy'])->name('asset.destroy');
    Route::get('/asset/{id}/edit', [AssetController::class, 'edit'])->name('asset.edit');
    Route::put('/asset/{id}', [AssetController::class, 'update'])->name('asset.update');
    // Route::patch('/asset/{id}/use', [AssetController::class, 'useAsset'])->name('asset.use');
    // Pakai Asset
    Route::patch('/assets/{id}/use', [AssetController::class, 'use'])->name('asset.use');
    Route::get('/assets/{id}/detail', [AssetController::class, 'detail'])->name('asset.detail');
    // Show
    Route::get('/assets/{id}/show', [AssetController::class, 'show'])->name('asset.show');

    // Stok Masuk
    Route::get('/stock-in', [StockInController::class, 'index'])->name('stock-in.index');
    Route::post('/stock-in', [StockInController::class, 'store'])->name('stock-in.store');

    // Stok Keluar
    Route::get('/stock-out', [StockOutController::class, 'index'])->name('stock-out.index');
    Route::post('/stock-out', [StockOutController::class, 'store'])->name('stock-out.store');

    // Current Stock
    Route::get('/current-stock', [CurrentStockController::class, 'index'])->name('current.stock.index');

    // Laporan Stok
    Route::get('/report/stock', [ReportStockController::class, 'index'])->name('report.stock.index');
    Route::get('/report/stock/summary', [ReportStockController::class, 'summary'])->name('report.stock.summary');
    Route::get('/report/stock/running-low', [ReportStockController::class, 'runningLow'])->name('report.stock.running-low');
    Route::get('/report/stock/summary/pdf', [ReportStockController::class, 'exportStockSummaryPdf'])->name('report.stock.summary.pdf');
    Route::get('/report/stock/pdf', [ReportStockController::class, 'exportStockIndexPdf'])->name('report.stock.index.pdf');
    Route::get('/report/stock/running-low/pdf', [ReportStockController::class, 'exportRunningLowPdf'])->name('report.stock.running-low.pdf');

    // Master Edit History Stock
    Route::get('/master/history/stock', [MasterHistoryStockController::class, 'index'])->name('master.history.stock.index');
    Route::put('/master/history/stock/update', [MasterHistoryStockController::class, 'update'])->name('master.history.stock.update');
    Route::delete('/master/history/stock/{id}', [MasterHistoryStockController::class, 'destroy'])->name('master.history.stock.destroy');


    // Laporan Penjualan Sales
    Route::get('/report/sales/summary', [ReportSalesController::class, 'summary'])->name('report.sales.summary');
    Route::get('/report/sales/summary/pdf', [ReportSalesController::class, 'exportSummaryPdf'])->name('report.sales.summary.pdf');

    // Calculator
    Route::get('/calculator', [CalculatorController::class, 'index'])->name('calculator.index');

    Route::prefix('barcode')
        ->name('barcode.')
        ->group(function () {
            // Terjual Harga Normal/Diskon
            Route::get('keluar', [BarcodeController::class, 'keluar'])->name('keluar');
            Route::post('keluar-process', [BarcodeController::class, 'processKeluar'])->name('keluar-process');

            // Terjual Harga Paket Hemat
            Route::get('package-deal', [PackageDealController::class, 'index'])->name('package-deal');
            Route::post('package-deal-process', [PackageDealController::class, 'store'])->name('package-deal-process');

            // Terjual Harga Paket Usaha
            Route::get('package-business', [PackageBusinessController::class, 'index'])->name('package-business');
            Route::post('package-business-process', [PackageBusinessController::class, 'store'])->name('package-business-process');

            // Pre Order
            Route::get('pre-order', [PreOrderController::class, 'index'])->name('pre-order');
            Route::post('pre-order-process', [PreOrderController::class, 'store'])->name('pre-order-process');

            Route::get('product/{id}', [BarcodeController::class, 'product'])->name('product')->whereNumber('id');
            Route::get('single-product/{id}', [BarcodeController::class, 'singleProduct'])->name('single-product')->whereNumber('id');

            Route::get('masuk', [BarcodeController::class, 'masuk'])->name('masuk');
            Route::post('masuk-process', [BarcodeController::class, 'processMasuk'])->name('masuk-process');
        });

    Route::prefix('api')
        ->name('api.')
        ->group(function () {
            Route::prefix('products')
                ->name('products.')
                ->group(function () {
                    Route::post('/', [\App\Http\Controllers\Api\ProductController::class, 'index'])->name('index');
                });
        });

    Route::prefix('stockOpname')
        ->name('stockOpname.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\StockOpnameController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\StockOpnameController::class, 'store'])->name('store');
            Route::get('edit/{id}', [\App\Http\Controllers\StockOpnameController::class, 'edit'])->name('edit')->whereNumber('id');
            Route::post('update-stock/{id}', [\App\Http\Controllers\StockOpnameController::class, 'updateStock'])->name('updateStock')->whereNumber('id');
            Route::post('finish/{id}', [\App\Http\Controllers\StockOpnameController::class, 'finish'])->name('finish')->whereNumber('id');
            Route::get('/{id}', [\App\Http\Controllers\StockOpnameController::class, 'show'])->name('show')->whereNumber('id');
        });
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
