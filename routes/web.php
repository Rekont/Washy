<?php

use App\Http\Controllers\ProfileController;

// --- IMPORT CONTROLLER ADMIN (Dengan Alias) ---
use App\Http\Controllers\Admin\TransactionController as AdminTransaction;
use App\Http\Controllers\Admin\ServiceController as AdminService;
use App\Http\Controllers\Admin\PointShopController as AdminShop; // Alias untuk Admin
use App\Http\Controllers\Admin\ReportController;

// --- IMPORT CONTROLLER CUSTOMER (Dengan Alias) ---
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\PointShopController as CustomerShop; // Alias untuk Customer

// --- IMPORT LAINNYA ---
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect halaman awal ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// GROUP UTAMA (LOGIN REQUIRED)
Route::middleware(['auth'])->group(function () {

    // --- 1. PROFILE (Bawaan Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- 2. DASHBOARD (Logic Redirect Role) ---
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // Jika ADMIN, lempar ke halaman Transaksi Admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.transactions');
        }

        // Jika CUSTOMER, tampilkan dashboard customer
        $transactions = Transaction::where('user_id', $user->id)
                        ->with('service')
                        ->orderBy('created_at', 'desc')
                        ->get();
                        
        return view('customer.dashboard', compact('transactions'));
    })->name('dashboard');


    // --- 3. FITUR CUSTOMER ---

    // A. Booking Laundry
    Route::get('/booking/new', [BookingController::class, 'create'])->name('booking.create'); // Halaman Form
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');     // Proses Simpan
    
    // B. Membership
    Route::post('/join-member', [BookingController::class, 'joinMember'])->name('join.member');

    // C. Point Shop (Etalase Customer)
    // URL: /point-shop
    Route::get('/point-shop', [CustomerShop::class, 'index'])->name('point.shop');
    // URL: /point-shop/{id}/redeem
    Route::post('/point-shop/{id}/redeem', [CustomerShop::class, 'redeem'])->name('point.redeem');
    Route::get('/my-vouchers', [App\Http\Controllers\Customer\PointShopController::class, 'myVouchers'])->name('customer.vouchers');


    // --- 4. GROUP KHUSUS ADMIN ---
    Route::middleware([RoleMiddleware::class . ':admin'])
        ->prefix('admin')
        ->name('admin.') // Prefix nama route jadi 'admin.xxx'
        ->group(function () {
            
            // CRUD Services (Layanan Laundry)
            // Route: admin.services.index, admin.services.create, dll.
            Route::resource('services', AdminService::class);

            // CRUD Point Shop (Kelola Barang Hadiah)
            // Route: admin.point-shop.index, admin.point-shop.create, dll.
            // Kita pakai Alias 'AdminShop' yang sudah didefinisikan di atas
            Route::resource('point-shop', AdminShop::class);

            // Transaksi Laundry (Kelola Status)
            Route::get('/transactions', [AdminTransaction::class, 'index'])->name('transactions');
            Route::put('/transactions/{id}', [AdminTransaction::class, 'updateStatus'])->name('transactions.update');

            Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
            Route::post('/users/{id}/toggle-member', [App\Http\Controllers\Admin\UserController::class, 'toggleMember'])->name('users.toggle');
            Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

            Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });

});

require __DIR__.'/auth.php';