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

        .info div {
            display: flex;
            justify-content: space-between;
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

        .total-box div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .grand-total {
            font-weight: bold;
            font-size: 16px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #666;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2><span style="color: #000000;">ALFA</span>MEDE</h2>
        <p>Kasir Digital Modern</p>
        <p>Terima kasih telah berbelanja</p>
    </div>

    <div class="line"></div>

    <!-- INFO -->
    <div class="info">
        <div>
            <span>Invoice : </span>
            <span>#{{ $transaction->invoice }}</span>
        </div>
        <div>
            <span>Pelanggan : </span>
            <span>{{ $transaction->customer_name ?? 'Guest' }}</span>
        </div>
        <div>
            <span>No HP : </span>
            <span>{{ $transaction->telephone ?? '-' }}</span>
        </div>
        <div>
            <span>Tanggal : </span>
            <span>{{ $transaction->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>

    <div class="line"></div>

    <!-- TABLE -->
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

    <!-- TOTAL -->
    <div class="total-box">
        <div>
            <span>Subtotal</span>
            <span>Rp {{ number_format($transaction->subtotal,0,',','.') }}</span>
        </div>

        <div>
            <span>Poin Digunakan</span>
            <span>- Rp {{ number_format($transaction->subtotal - $transaction->total,0,',','.') }}</span>
        </div>

        <div>
            <span>Bayar</span>
            <span>Rp {{ number_format($transaction->payment_amount,0,',','.') }}</span>
        </div>

        <div>
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->change_amount,0,',','.') }}</span>
        </div>

        <div class="grand-total">
            <span>Total</span>
            <span>Rp {{ number_format($transaction->total,0,',','.') }}</span>
        </div>
    </div>

    <div class="line"></div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Poin Didapat: {{ $transaction->point }}</p>
        <p>Kasir: {{ Auth::user()->name ?? 'Petugas' }}</p>
        <p>~ Alfamede ~</p>
    </div>

</div>

</body>
</html>