<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans;
            background: #fff;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #8b2318;
        }

        .header p {
            margin: 2px;
            font-size: 12px;
            color: #555;
        }

        .line {
            border-top: 1px dashed #aaa;
            margin: 10px 0;
        }

        .info {
            font-size: 12px;
            margin-bottom: 10px;
        }

        /* Perbaikan display untuk PDF Generator (DOMPDF lebih stabil pakai table atau float) */
        .info-table {
            width: 100%;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        td {
            padding: 5px 0;
        }

        .right {
            text-align: right;
        }

        .total-box {
            margin-top: 10px;
            font-size: 13px;
        }

        .total-row {
            width: 100%;
        }

        .total-row td {
            padding: 2px 0;
        }

        .grand-total {
            font-weight: bold;
            font-size: 16px;
            border-top: 1px solid #000;
        }

        .grand-total td {
            padding-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #666;
        }
        
        .member-info {
            color: #8b2318;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2><span style="color: #000000;">ALFA</span>MEDE</h2>
        <p>Kasir Digital Modern</p>
        <p>Terima kasih telah berbelanja</p>
    </div>

    <div class="line"></div>

    <table class="info-table">
        <tr>
            <td>Invoice : #{{ $transaction->invoice }}</td>
            <td class="right">{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td>Pelanggan : {{ $transaction->customer_name ?? 'Guest' }}</td>
            <td class="right">No HP : {{ $transaction->telephone ?? '-' }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Sub</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">{{ number_format($item->price,0,',','.') }}</td>
                <td class="right">{{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>

    <table class="total-row" style="font-size: 13px;">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp {{ number_format($transaction->subtotal,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Poin Digunakan</td>
            <td class="right">- Rp {{ number_format($transaction->subtotal - $transaction->total,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">Rp {{ number_format($transaction->payment_amount,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="right">Rp {{ number_format($transaction->change_amount,0,',','.') }}</td>
        </tr>
        <tr class="grand-total">
            <td>Total</td>
            <td class="right">Rp {{ number_format($transaction->total,0,',','.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="footer">
        <p>Poin Didapat: +{{ number_format($transaction->point, 0, ',', '.') }}</p>
        
        @if($transaction->is_member)
            <p class="member-info">Sisa Total Poin Member: {{ number_format($lastPoin, 0, ',', '.') }}</p>
        @endif

        <p style="margin-top: 10px;">Kasir: {{ Auth::user()->name ?? 'Petugas' }}</p>
        <p>~ Alfamede ~</p>
    </div>

</div>

</body>
</html>