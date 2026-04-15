@extends('templates.layout')

@section('title', 'Dashboard')

@section('content')

<style>
    .container {
        background: #ddd;
        padding: 30px;
        border-radius: 20px;
    }

    .card-total {
        margin-top: 30px;
        background: #ccc;
        border-radius: 20px;
        overflow: hidden;
    }

    .card-header {
        background: #d6d6d6;
        padding: 15px;
        text-align: center;
        color: #7b0000;
        font-weight: bold;
    }

    .card-body {
        padding: 40px;
        text-align: center;
    }

    .card-body h1 {
        color: #7b0000;
        font-size: 50px;
        margin: 10px 0;
    }

    .card-footer {
        margin-top: 20px;
        background: #cfcfcf;
        padding: 10px;
        text-align: center;
        border-radius: 15px;
        color: #7b0000;
    }
</style>

<h1>Dashboard {{ ucfirst(auth()->user()->role) }}</h1>

<br><br>

<div class="container">

    <h2>
        Selamat Datang, 
        <span style="color: #7b0000;">
            {{ ucfirst(auth()->user()->role) }}
        </span>!
    </h2>

    @if(auth()->user()->role == 'admin')

    <!-- ADMIN -->
    <div class="card-total">
        <div class="card-header">Total Semua Penjualan</div>
        <div class="card-body">
            <h1>Rp {{ number_format($totalSemua, 0, ',', '.') }}</h1>
            <p>Total seluruh transaksi</p>
        </div>
    </div>

    <div class="card-total">
        <div class="card-header">Jumlah Transaksi</div>
        <div class="card-body">
            <h1>{{ $totalTransaksi }}</h1>
            <p>Total transaksi yang terjadi</p>
        </div>
    </div>

    <div class="card-total">
        <div class="card-header">Total Produk</div>
        <div class="card-body">
            <h1>{{ $totalProduk }}</h1>
            <p>Jumlah produk tersedia</p>
        </div>
    </div>

@else

    <!-- KASIR -->
    <div class="card-total">
        <div class="card-header">
            Total Penjualan Hari Ini:
        </div>

        <div class="card-body">
            <h1>Rp {{ number_format($totalHariIni, 0, ',', '.') }}</h1>
            <p>Jumlah Total Penjualan Hari Ini</p>
        </div>
    </div>

@endif

    <div class="card-footer">
        Terakhir di Perbaharui: {{ now()->timezone('Asia/Jakarta')->format('d M Y H.i') }}
    </div>

</div>

@endsection