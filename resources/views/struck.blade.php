@extends('templates.layout')
@section('title', 'Struk Pembayaran')
@section('content')

<style>
    /* Layout Dasar */
    body { background-color: #fdf5e6; font-family: 'Inter', sans-serif; }
    .main-container { padding: 60px; }
    .page-title { font-size: 32px; font-weight: 600; margin-bottom: 40px; margin-left: 20px; }

    /* Struk Card */
    .struck-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        max-width: 900px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin: 0 auto;
    }

    /* Tombol Atas */
    .btn-action {
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: bold;
        border: none;
        margin-right: 10px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .btn-unduh { background-color: #8b2318; color: white; }
    .btn-kembali { background-color: #6c757d; color: white; }

    /* Header Struk */
    .struck-header { margin-top: 40px; margin-bottom: 30px; position: relative; }
    .phone-number { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 15px; display: block; }
    .info-row { display: flex; justify-content: space-between; color: #888; font-size: 16px; margin-bottom: 5px; }

    /* Tabel Produk */
    .struck-table { width: 100%; margin-top: 40px; border-collapse: collapse; }
    .struck-table th { text-align: left; color: #888; font-weight: 500; padding-bottom: 15px; border-bottom: 1px solid #eee; }
    .struck-table td { padding: 20px 0; color: #333; font-size: 16px; }

    /* Footer / Summary Area */
    .summary-box {
        background-color: #e0e0e0;
        border-radius: 12px;
        display: flex;
        margin-top: 30px;
        overflow: hidden;
    }
    .summary-item { padding: 25px; flex: 1; text-align: center; border-right: 1px solid #ccc; }
    .summary-label { display: block; color: #777; font-size: 14px; margin-bottom: 10px; }
    .summary-value { font-size: 18px; font-weight: bold; color: #333; }
    
    /* Total Section Merah */
    .total-section {
        background-color: #8b2318;
        color: white;
        padding: 25px;
        min-width: 250px;
        text-align: right;
    }
    .total-section .summary-label { color: rgba(255,255,255,0.7); }
    .total-value-big { font-size: 28px; font-weight: bold; margin-top: 10px; display: block; }

    /* Harga Coret Logic */
    .price-before { text-decoration: line-through; color: rgba(255,255,255,0.6); font-size: 16px; margin-right: 8px; }
    .price-after { display: block; }

    @media print {
        .btn-action, .page-title { display: none; }
        .main-container { padding: 0; }
        .struck-card { box-shadow: none; border: none; }
    }
</style>

<div class="main-container">
    <h1 class="page-title">Pembayaran</h1>

    <div class="struck-card">
        <div class="d-flex">
            <a href="{{ route('transactions.pdf', $transaction->id) }}" class="btn-action btn-unduh">
                Unduh
            </a>
            <a href="{{ route('transactions.index') }}" class="btn-action btn-kembali">Kembali</a>
        </div>

        <div class="struck-header">
            <span class="phone-number">{{ $transaction->telephone ?? 'Guest' }}</span>
            <div class="info-row">
                <div>PEMBELI : {{ $transaction->customer_name }}</div>
                <div>Invoice - #{{ $transaction->invoice }}</div>
            </div>
            <div class="info-row">
                <div>POIN DIDAPAT : +{{ number_format($transaction->point, 0, ',', '.') }}</div>
                <div>{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d F Y H:i') }}</div>
            </div>
            
            {{-- Penambahan Sisa Poin Member --}}
            @if($transaction->is_member)
            <div class="info-row">
                <div style="color: #8b2318; font-weight: bold;">SISA POIN MEMBER : {{ number_format($lastPoin, 0, ',', '.') }}</div>
            </div>
            @endif
        </div>

        <table class="struck-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Produk</th>
                    <th style="width: 20%;">Harga</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="text-align: right;">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $detail)
                <tr>
                    <td>{{ $detail->product->name ?? 'Produk Terhapus' }}</td>
                    <td>Rp. {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td style="text-align: right;">Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-box">
            <div class="summary-item">
                <span class="summary-label">Poin Digunakan</span>
                <span class="summary-value">{{ number_format($transaction->subtotal - $transaction->total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Bayar</span>
                <span class="summary-value">Rp. {{ number_format($transaction->payment_amount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="border-right: none;">
                <span class="summary-label">Kembalian</span>
                <span class="summary-value">Rp. {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
            
            <div class="total-section">
                <span class="summary-label">Total Akhir</span>
                <div class="total-value-big">
                    @if($transaction->is_point)
                        <span class="price-before">Rp. {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        <span class="price-after">Rp. {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    @else
                        <span>Rp. {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div style="margin-top: 20px; text-align: center; color: #888; font-style: italic;">
            Kasir: {{ Auth::user()->name ?? 'Petugas' }}
        </div>
    </div>
</div>

@endsection