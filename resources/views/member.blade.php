@extends('templates.layout')
@section('title', 'Member Confirmation')
@section('content')

<style>
    /* Background Cream Sesuai Gambar Kedua */
    body { background-color: #fdf5e6; font-family: 'Inter', sans-serif; }
    .main-container { padding: 60px; }
    .page-title { font-size: 32px; font-weight: 600; margin-bottom: 40px; margin-left: 20px; }

    /* Card Putih dengan Shadow Halus */
    .white-card {
        background: white;
        border-radius: 25px;
        padding: 50px;
        display: flex;
        gap: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 1100px;
    }

    .table-section { flex: 1.5; }
    .form-section { flex: 1; }

    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; color: #8b4513; padding-bottom: 20px; font-weight: 500; font-size: 18px; }
    td { padding: 15px 0; color: #666; font-size: 17px; }
    .text-dark { color: #333 !important; }

    .total-container { margin-top: 30px; text-align: right; }
    .total-item { display: flex; justify-content: flex-end; gap: 40px; margin-bottom: 15px; align-items: center; }
    .total-label { font-size: 22px; font-weight: bold; color: #8b4513; }
    .total-value { font-size: 22px; font-weight: bold; color: #8b4513; }
    .grand-total { font-size: 30px; color: #8b4513; }

    /* Form Input */
    .input-group { margin-bottom: 25px; }
    .input-group label { display: block; margin-bottom: 10px; font-weight: 500; color: #555; font-size: 16px; }
    .input-box { 
        width: 100%; 
        padding: 15px; 
        background: #f1f1f1; 
        border: none; 
        border-radius: 8px; 
        font-size: 16px;
    }
    
    .input-poin { background: #f1f1f1; border: 1px solid #ddd; }
    .input-poin:focus { outline: none; border-color: #8b4513; }

    .note-red { color: red; font-size: 13px; margin-top: 5px; line-height: 1.4; display: block; }
    .alert-danger-custom { color: #d9534f; font-weight: bold; font-size: 14px; margin-top: 5px; display: none; }

    .btn-next {
        width: 100%;
        background: #6b0a03;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 20px;
    }
</style>

<div class="main-container">
    <h1 class="page-title">Transaction</h1>

    <div class="white-card">
        <div class="table-section">
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th style="text-align: center;">Qty</th>
                        <th>Harga</th>
                        <th style="text-align: right;">Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td style="text-align: center;">{{ $product->qty }}</td>
                        <td>Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="text-align: right;" class="text-dark fw-bold">Rp. {{ number_format($product->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-container">
                <div class="total-item">
                    <div class="total-label">Total Harga:</div>
                    <div class="total-value">Rp. {{ number_format($total, 0, ',', '.') }}</div>
                </div>
                <div class="total-item" style="margin-top: 30px;">
                    <div class="total-label grand-total">Total Bayar:</div>
                    <div class="total-value grand-total" id="displayTotal">Rp. {{ number_format($total, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="input-group">
                <label>Nama Member (Identitas)</label>
                <div class="input-box" style="background: #ececec; color: #333; font-weight: 500;">
                    {{ $member->name ?? 'Guest' }}
                </div>
            </div>

            <div class="input-group">
                <label>Poin Anda Saat Ini</label>
                <div class="input-box" style="background: #ececec; color: #333; font-weight: bold;">
                    {{ number_format($currentPoints ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <form action="{{ route('transaction.store') }}" method="POST">
                @csrf

                {{-- Hidden Inputs tetap di sini --}}
                @foreach($products as $index => $product)
                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                    <input type="hidden" name="items[{{ $index }}][qty]" value="{{ $product->qty }}">
                @endforeach

                <input type="hidden" name="is_member" value="1">
                <input type="hidden" name="member_id" value="{{ $member->id ?? '' }}">
                <input type="hidden" name="customer_name" value="{{ $member->name ?? '' }}">
                <input type="hidden" name="telephone" value="{{ $member->telephone ?? '' }}">
                <input type="hidden" name="pay_amount" value="{{ $payAmount }}">

                <div class="input-group">
                    <label>Gunakan Poin (Manual)</label>
                    <input type="number" name="points_used" id="poinInput" class="input-box input-poin" value="0" 
                        {{ $isFirst ? 'readonly' : '' }}>
                    
                    <div id="errorPoin" style="color:red; display:none; font-size:13px; margin-top:5px;">Poin tidak mencukupi</div>
                    
                    @if($isFirst)
                        <span class="note-red">Poin tidak dapat digunakan dalam pembelanjaan pertama</span>
                    @endif
                </div>

                <button type="submit" class="btn-next" id="btnSelesai">Selesaikan Transaksi</button>
            </form>
        </div>
    </div>
</div>

<script>
    const poinInput = document.getElementById('poinInput');
    const errorPoin = document.getElementById('errorPoin');
    const displayTotal = document.getElementById('displayTotal');
    const btnSelesai = document.getElementById('btnSelesai');
    
    const maxPoin = {{ $currentPoints ?? 0 }}; // Ambil poin member dari controller
    const totalAwal = {{ $total }};
    const isFirst = {{ $isFirst ? 'true' : 'false' }};

    poinInput.addEventListener('input', function() {
        let val = parseInt(this.value) || 0;

        // Cek jika poin melebihi yang dipunya atau transaksi pertama
        if (val > maxPoin || (isFirst && val > 0)) {
            errorPoin.style.display = 'block';
            this.style.border = '2px solid #d9534f';
            btnSelesai.disabled = true;
            btnSelesai.style.opacity = '0.5';
        } else {
            errorPoin.style.display = 'none';
            this.style.border = 'none';
            btnSelesai.disabled = false;
            btnSelesai.style.opacity = '1';
            
            // Update total bayar real-time (1 poin = Rp 1)
            let totalAkhir = totalAwal - val;
            displayTotal.innerText = 'Rp. ' + totalAkhir.toLocaleString('id-ID');
        }
    });
</script>
@endsection