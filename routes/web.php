<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES (Tanpa Login) ---
Route::get('/', function () {
    return view('landing');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// --- PROTECTED ROUTES (Wajib Login) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard bisa diakses semua yang login
    Route::get('/dashboard', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | KHUSUS ADMIN
    |--------------------------------------------------------------------------
    | Hanya user dengan role 'admin' yang bisa akses rute di dalam grup ini.
    */
    Route::middleware('role:admin')->group(function () {
        // Management User
        Route::get('/user', [UserController::class, 'index']);
        Route::get('/user/create', [UserController::class, 'create']);
        Route::post('/user/store', [UserController::class, 'store']);
        Route::get('/user/{id}/edit', [UserController::class, 'edit']);
        Route::put('/user/{id}', [UserController::class, 'update']);
        Route::delete('/user/{id}', [UserController::class, 'destroy']);

        Route::get('/user/export/excel', [UserController::class, 'export'])->name('user.export');
        
        // Management Produk (Tambah, Edit, Hapus)
        Route::get('/product/create', [ProductController::class, 'create']);
        Route::post('/product/store', [ProductController::class, 'store']);
        Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
        Route::put('/product/{id}', [ProductController::class, 'update']);
        Route::delete('/product/{id}', [ProductController::class, 'destroy']);
        Route::get('/member', [MemberController::class, 'index'])->name('member.index');
        Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
        Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | KHUSUS KASIR
    |--------------------------------------------------------------------------
    | Khusus untuk proses input transaksi baru.
    */
    Route::middleware('role:kasir')->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::match(['get', 'post'], '/transaction/data', [TransactionController::class, 'transactionData'])->name('transaction.data');
        Route::post('/transaction/store', [TransactionController::class, 'store'])->name('transaction.store');
        Route::get('/get-member-by-phone', [TransactionController::class, 'getMemberByPhone']);

    });

    /*
    |--------------------------------------------------------------------------
    | AKSES BERSAMA (Admin & Kasir)
    |--------------------------------------------------------------------------
    | Fitur yang boleh digunakan oleh kedua role.
    */
    // Melihat daftar produk (untuk cek stok/harga)
    Route::get('/product', [ProductController::class, 'index']);

    // Melihat riwayat transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Fitur Cetak PDF
    Route::get('/transactions/{id}/pdf', [TransactionController::class, 'downloadPdf'])->name('transactions.pdf');
    
    // FITUR EXPORT (Sekarang bisa diakses Admin & Kasir)
    Route::get('/transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
});