@extends('templates.layout')

@section('title', 'Transaction')

@section('content')

<style>
.container-box {
    background: #ddd;
    padding: 40px;
    border-radius: 20px;
    display: flex;
    justify-content: space-between;
}
.left, .right { width: 48%; }
.title { color: #7b0000; font-weight: bold; font-size: 22px; margin-bottom: 20px; }
.product-item { margin-bottom: 15px; }
.product-name { font-size: 18px; }
.product-price { color: #666; }
.total-row { display: flex; justify-content: space-between; margin-top: 30px; font-size: 22px; }
.input-group { margin-bottom: 20px; }
.input-group label { display: block; margin-bottom: 5px; }
.input-group input, .input-group select { width: 100%; padding: 10px; border-radius: 10px; border: none; background: #ccc; }
.note { color: red; font-size: 13px; margin-left: 5px; }
.warning { color: red; font-size: 13px; margin-top: 5px; display: none; }
.btn-submit { margin-top: 30px; float: right; background: #7b0000; color: white; padding: 12px 40px; border: none; border-radius: 10px; font-size: 16px; cursor: pointer; }
</style>

<h1>Transaction</h1>

<form id="mainForm" method="POST">
    @csrf
    {{-- Hidden data agar produk tidak hilang --}}
    @foreach($products as $index => $item)
        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->id }}">
        <input type="hidden" name="items[{{ $index }}][qty]" value="{{ $item->qty }}">
    @endforeach

    <div class="container-box">
        <div class="left">
            <div class="title">Produk Yang Dipilih</div>
            @foreach($products as $item)
            <div class="product-item">
                <div class="product-name">{{ $item->name }}</div>
                <div class="product-price">Rp. {{ number_format($item->price,0,',','.') }} x {{ $item->qty }}</div>
                <div>Rp. {{ number_format($item->subtotal,0,',','.') }}</div>
            </div>
            @endforeach
            <div class="total-row">
                <div>Total</div>
                <div>Rp. {{ number_format($total,0,',','.') }}</div>
            </div>
        </div>

        <div class="right">
            <div class="input-group">
                <label>Member Status <span class="note">Dapat juga membuat member</span></label>
                <select id="memberStatus" name="is_member">
                    <option value="0">NON MEMBER</option>
                    <option value="1">MEMBER</option>
                </select>
            </div>

            <div class="input-group" id="phoneField" style="display:none;">
                <label>No Telepon <span class="note">(daftar/gunakan member)</span></label>
                <input type="text" id="phoneInput" name="telephone">
            </div>

            <div class="input-group" id="customerField" style="display:none;">
                <label>Nama Pelanggan <span class="note">(daftar/gunakan member)</span></label>
                <input type="text" id="customerInput" name="customer_name">
            </div>

            <div class="input-group">
                <label>Total Bayar</label>
                <input type="number" id="payInput" name="pay_amount">
                <div id="warning" class="warning">Jumlah bayar kurang</div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-submit">Pesan</button>
</form>

<script>
let totalHarga = {{ $total }};
let mainForm = document.getElementById('mainForm');
let memberStatus = document.getElementById('memberStatus');
let phoneField = document.getElementById('phoneField');
let customerField = document.getElementById('customerField');
let payInput = document.getElementById('payInput');
let warning = document.getElementById('warning');

// TOGGLE MEMBER
memberStatus.addEventListener('change', function () {
    if (this.value == "1") {
        phoneField.style.display = "block";
        customerField.style.display = "block";
    } else {
        phoneField.style.display = "none";
        customerField.style.display = "none";
    }
});

// VALIDASI BAYAR
payInput.addEventListener('input', function () {
    let bayar = parseInt(this.value) || 0;
    if (bayar < totalHarga) {
        warning.style.display = "block";
    } else {
        warning.style.display = "none";
    }
});

// PENGATUR REDIRECT
mainForm.addEventListener('submit', function (e) {
    let isMember = memberStatus.value;
    let bayar = parseInt(payInput.value) || 0;

    if (isMember == "1") {
        // PAKSA ACTION KE ROUTE MEMBER
        this.action = "{{ url('/transaction/data') }}"; 
    } else {
        // CEK VALIDASI NON MEMBER
        if (bayar < totalHarga) {
            e.preventDefault();
            alert('Uang kurang!');
        } else {
            this.action = "{{ route('transaction.store') }}";
        }
    }
});
</script>
@endsection