@extends('templates.layout')

@section('title', 'Create Product')

@section('content')

<style>
    .form-container {
        background: #ddd;
        padding: 40px;
        border-radius: 20px;
    }

    .form-group {
        width: 45%;
        margin-bottom: 20px;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: none;
        background: #cfcfcf;
    }

    .btn-save {
        background: #7b0000;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        float: right;
        margin-top: 20px;
    }

    .error {
        color: red;
        font-size: 12px;
    }
</style>

<h1>Create Product</h1>

<form action="/product/store" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-container">

        <div class="form-row">

            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Gambar Produk *</label>
                <input type="file" name="image">
                @error('image') <div class="error">{{ $message }}</div> @enderror
            </div>

          <div class="form-group">
                <label>Harga *</label>
                {{-- Ubah ke type="text" dan tambah class format-rupiah --}}
                <input type="text" name="price" class="format-rupiah" value="{{ old('price') }}" id="price_input">
                @error('price') <div class="error">{{ $message }}</div> @enderror
            </div>

            {{-- Hidden input untuk mengirim angka murni ke database (tanpa titik) --}}
            <input type="hidden" name="price_raw" id="price_raw">

            <div class="form-group">
                <label>Stok *</label>
                <input type="number" name="stock" value="{{ old('stock') }}">
                @error('stock') <div class="error">{{ $message }}</div> @enderror
            </div>

        </div>

    </div>

    <button class="btn-save">Simpan</button>

</form>

<script>
    const priceInput = document.getElementById('price_input');
    
    priceInput.addEventListener('input', function(e) {
        // Ambil angka murni (buang selain digit)
        let value = this.value.replace(/\D/g, '');
        
        // Format menjadi ribuan dengan titik
        this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });

    // Opsional: Jika kamu ingin memastikan data yang masuk ke database tetap angka murni
    // Kamu bisa membersihkan titik tepat sebelum form dikirim (submit)
    document.querySelector('form').addEventListener('submit', function() {
        priceInput.value = priceInput.value.replace(/\./g, '');
    });
</script>

@endsection