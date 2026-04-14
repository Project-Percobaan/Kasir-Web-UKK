@extends('templates.layout')

@section('title', 'Tambah Pembelian')

@section('content')

<style>
    .search-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .search-bar input {
        padding: 10px;
        border-radius: 10px;
        border: none;
        width: 300px;
        background: #ddd;
    }

    .search-bar button {
        background: #7b0000;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 10px;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-next {
        background: #7b0000;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
    }

    .card-container {
        background: #ddd;
        padding: 30px;
        border-radius: 20px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .product-card {
        background: #eee;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    .product-card img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .qty-control {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
    }

    .qty-control button {
        padding: 5px 10px;
        border: none;
        background: #ccc;
        border-radius: 5px;
        cursor: pointer;
    }

    .subtotal {
        margin-top: 10px;
        font-size: 14px;
        color: #555;
    }
</style>

<!-- 🔍 SEARCH -->
<form method="GET" action="/transaction/create" class="search-bar">
    <label>Cari Produk:</label>

    <input 
        type="text" 
        name="search"
        placeholder="Search...."
        value="{{ request('search') }}"
    >

    <button type="submit">Cari</button>
</form>

<!-- 🔥 FORM UTAMA -->
<form action="/transaction/data" method="POST">
@csrf

<div class="top-bar">
    <div></div>
    <button type="submit" class="btn-next">Selanjutnya</button>
</div>

<div class="card-container">

@foreach($products as $product)
<div class="product-card" 
     data-price="{{ $product->price }}" 
     data-stock="{{ $product->stock }}">

    <img src="{{ asset('storage/'.$product->image) }}">
    
    <h4>{{ $product->name }}</h4>
    <p>Stok: <span class="stock">{{ $product->stock }}</span></p>
    <p>Rp.{{ number_format($product->price,0,',','.') }}</p>

    <!-- 🔥 INPUT HIDDEN (WAJIB) -->
    <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}">
    <input type="hidden" name="items[{{ $product->id }}][qty]" class="qty-input" value="0">

    <div class="qty-control">
        <button type="button" class="minus">-</button>
        <span class="qty">0</span>
        <button type="button" class="plus">+</button>
    </div>

    <div class="subtotal">
        Sub Total Rp.<span class="sub">0</span>
    </div>

</div>
@endforeach

</div>

</form>

<script>
document.querySelectorAll('.product-card').forEach(card => {

    let plus = card.querySelector('.plus');
    let minus = card.querySelector('.minus');
    let qtyText = card.querySelector('.qty');
    let subText = card.querySelector('.sub');
    let inputQty = card.querySelector('.qty-input');

    let price = parseInt(card.dataset.price);
    let stock = parseInt(card.dataset.stock);

    let qty = 0;

    plus.addEventListener('click', () => {
        if (qty < stock) {
            qty++;
            update();
        }
    });

    minus.addEventListener('click', () => {
        if (qty > 0) {
            qty--;
            update();
        }
    });

    function update() {
        qtyText.innerText = qty;
        subText.innerText = (qty * price).toLocaleString('id-ID');
        inputQty.value = qty; // 🔥 kirim ke backend
    }

});
</script>

@endsection