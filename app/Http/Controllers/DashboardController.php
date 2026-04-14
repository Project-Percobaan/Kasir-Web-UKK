<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // ✅ untuk kasir (penjualan hari ini)
        $totalHariIni = Transaction::whereDate('created_at', $today)
            ->sum('total');

        // ✅ untuk admin (statistik)
        $totalSemua = Transaction::sum('total');
        $totalTransaksi = Transaction::count();
        $totalProduk = Product::count();

        return view('dashboard', compact(
            'totalHariIni',
            'totalSemua',
            'totalTransaksi',
            'totalProduk'
        ));
    }
}