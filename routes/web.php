<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlotController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ToolLendingController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PlotLodgerInvoiceController;
use App\Http\Controllers\PlotLodgerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\PublicMarketplaceController;
use App\Http\Controllers\AgriculturalController;
use App\Http\Controllers\VolunteerController;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        $role = $user->role;
        
        if ($role === 'admin') return redirect()->route('admin.invoices.index');
        
        if ($role === 'manager') {
            $specialty = $user->manager->specialty ?? '';
            if ($specialty === 'Marketplace Manager') return redirect()->route('manager.marketplace.index');
            if ($specialty === 'Agricultural Engineer') return redirect()->route('manager.agricultural.index');
            return redirect()->route('manager.tools.lend.index');
        }
        
        if ($role === 'member') {
            $member = $user->member;
            if ($member && $member->volunteer) return redirect()->route('volunteer.index');
            return redirect()->route('plotlodger.invoices.index');
        }
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
use App\Http\Controllers\ShiftController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::post('invoices/{invoice}/manage', [InvoiceController::class, 'manage'])->name('invoices.manage');
    Route::resource('plots', PlotController::class)->except(['create', 'show', 'edit']);
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::post('users/{user}/manage', [UserController::class, 'manage'])->name('users.manage');
    Route::get('requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{id}', [RequestController::class, 'show'])->name('requests.show');
    Route::post('requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
    Route::post('requests/{id}/reject', [RequestController::class, 'reject'])->name('requests.reject');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::post('reports/{report}/manage', [ReportController::class, 'manage'])->name('reports.manage');
    Route::post('shifts/tasks', [ShiftController::class, 'storeTask'])->name('shifts.tasks.store');
    Route::resource('shifts', ShiftController::class)->except(['create', 'show', 'edit']);
});

// Inventory Manager Routes
Route::middleware(['auth', 'role:manager'])->prefix('manager/inventory')->name('manager.')->group(function () {
    Route::get('stock', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('seeds', [InventoryController::class, 'storeSeed'])->name('seeds.store');
    Route::put('seeds/{id}', [InventoryController::class, 'updateSeed'])->name('seeds.update');
    Route::delete('seeds/{id}', [InventoryController::class, 'destroySeed'])->name('seeds.destroy');
    Route::post('tools', [InventoryController::class, 'storeTool'])->name('tools.store');
    Route::post('payment/check', [PaymentController::class, 'checkStatus'])->name('payment.check');
    Route::get('tools/lend', [ToolLendingController::class, 'pendingRequests'])->name('tools.lend.index');
    Route::post('tools/lend/{borrowRequest}', [ToolLendingController::class, 'lend'])->name('tools.lend.process');
    Route::post('report-low-stock/{itemId}', [InventoryController::class, 'reportLowStock'])->name('inventory.report-low-stock');
    
    // Marketplace Manager Routes
    Route::prefix('marketplace-manager')->name('marketplace.')->group(function () {
        Route::get('/', [MarketplaceController::class, 'index'])->name('index');
        Route::post('/', [MarketplaceController::class, 'storeCrop'])->name('store');
        Route::put('/{crop}', [MarketplaceController::class, 'updateCrop'])->name('update');
        Route::delete('/{crop}', [MarketplaceController::class, 'destroyCrop'])->name('destroy');
    });

    // Agricultural Engineer Routes
    Route::prefix('agricultural')->name('agricultural.')->group(function () {
        Route::get('/', [AgriculturalController::class, 'index'])->name('index');
        Route::get('plots/{plot}/check-health', [AgriculturalController::class, 'checkHealth'])->name('plots.check-health');
        Route::post('plots/{plot}/check-health', [AgriculturalController::class, 'storeHealth'])->name('plots.store-health');
        Route::get('requests/{request}', [AgriculturalController::class, 'show'])->name('requests.show');
        Route::post('requests/{request}/approve', [AgriculturalController::class, 'approve'])->name('requests.approve');
        Route::post('requests/{request}/reject', [AgriculturalController::class, 'reject'])->name('requests.reject');
        Route::get('inspections/{request}', [AgriculturalController::class, 'showInspection'])->name('inspections.show');
        Route::post('inspections/{request}/accept', [AgriculturalController::class, 'acceptInspection'])->name('inspections.accept');
        Route::post('inspections/{request}/reject', [AgriculturalController::class, 'rejectInspection'])->name('inspections.reject');
        Route::post('inspections/{request}/complete', [AgriculturalController::class, 'completeInspection'])->name('inspections.complete');
    });
});

// Member Routes (Plot Lodger & Volunteer)
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::prefix('plot-lodger')->name('plotlodger.')->group(function () {
        Route::get('invoices', [PlotLodgerInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('plots', [PlotLodgerController::class, 'browsePlots'])->name('plots.index');
        Route::get('my-plots', [PlotLodgerController::class, 'myPlots'])->name('my-plots.index');
        Route::get('my-plots/{plot}/manage', [PlotLodgerController::class, 'managePlanting'])->name('my-plots.manage');
        Route::post('my-plots/seeds/buy', [PlotLodgerController::class, 'buySeeds'])->name('my-plots.seeds.buy');
        Route::post('my-plots/start-planting', [PlotLodgerController::class, 'startPlanting'])->name('my-plots.start-planting');
        Route::post('my-plots/finish-planting', [PlotLodgerController::class, 'finishPlanting'])->name('my-plots.finish-planting');
        Route::get('harvests', [PlotLodgerController::class, 'myHarvests'])->name('harvests.index');
        Route::post('harvests/{harvest}/sell', [PlotLodgerController::class, 'sellHarvest'])->name('harvests.sell');
        Route::post('my-plots/request-inspection', [PlotLodgerController::class, 'requestInspection'])->name('my-plots.request-inspection');
        Route::get('tools', [PlotLodgerController::class, 'browseTools'])->name('tools.index');
        Route::post('tools/request', [PlotLodgerController::class, 'requestTool'])->name('tools.request');
        Route::post('plots/request', [PlotLodgerController::class, 'requestRent'])->name('plots.request');
        Route::get('leases', [PlotLodgerController::class, 'myLeases'])->name('leases.index');
        Route::post('leases/{id}/sign', [PlotLodgerController::class, 'signLease'])->name('leases.sign');
        Route::post('leases/{id}/decline', [PlotLodgerController::class, 'declineLease'])->name('leases.decline');
        Route::post('leases/{id}/terminate', [PlotLodgerController::class, 'requestTermination'])->name('leases.terminate');
        Route::post('payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
        Route::post('wallet/topup', [PaymentController::class, 'topup'])->name('wallet.topup');
        
        // Public Marketplace & Cart
        Route::get('marketplace', [PublicMarketplaceController::class, 'index'])->name('marketplace.index');
        Route::get('marketplace/cart', [PublicMarketplaceController::class, 'viewCart'])->name('marketplace.cart');
        Route::post('marketplace/cart/add', [PublicMarketplaceController::class, 'addToCart'])->name('marketplace.cart.add');
        Route::delete('marketplace/cart/remove/{id}', [PublicMarketplaceController::class, 'removeFromCart'])->name('marketplace.cart.remove');
        Route::post('marketplace/checkout', [PublicMarketplaceController::class, 'checkout'])->name('marketplace.checkout');
    });

    Route::prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/', [VolunteerController::class, 'index'])->name('index');
        Route::post('shifts/{shift}/complete', [VolunteerController::class, 'completeShift'])->name('complete_shift');
        Route::get('invoices', [VolunteerController::class, 'invoices'])->name('invoices.index');
        Route::post('wallet/topup', [VolunteerController::class, 'topup'])->name('wallet.topup');
        Route::post('payment/process', [VolunteerController::class, 'processPayment'])->name('payment.process');
    });
});
