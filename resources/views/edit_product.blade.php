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

<h1>Edit Product</h1>

<form action="/product/{{ $product->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-container">

        <div class="form-row">

            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Gambar Produk *</label>
                <input type="file" name="image">
                @error('image') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Harga *</label>
                <input type="text" id="rupiah" name="price_display" value="{{ old('price', number_format($product->price, 0, ',', '.')) }}">
                
                <input type="hidden" name="price" id="price_raw" value="{{ old('price', $product->price) }}">
                
                @error('price') <div class="error">{{ $message }}</div> @enderror
            </div>

            <script>
                const rupiah = document.getElementById('rupiah');
                const priceRaw = document.getElementById('price_raw');

                rupiah.addEventListener('keyup', function(e) {
                    // Tambahkan format rupiah pada text yang terlihat
                    this.value = formatRupiah(this.value);
                    
                    // Simpan angka murni ke hidden input untuk dikirim ke backend
                    priceRaw.value = this.value.replace(/[^0-9]/g, '');
                });

                function formatRupiah(angka) {
                    let number_string = angka.replace(/[^0-9]/g, '').toString(),
                        split = number_string.split(','),
                        sisa  = split[0].length % 3,
                        rupiah = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiah += separator + ribuan.join('.');
                    }

                    return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                }
            </script>

            <div class="form-group">
                <label>Stok (Hanya Lihat)</label>
                <input type="number" name="stock" value="{{ $product->stock }}" readonly style="background: #b5b5b5; cursor: not-allowed;">
                @error('stock') <div class="error">{{ $message }}</div> @enderror
            </div>

        </div>

    </div>

    <button class="btn-save">Simpan</button>

</form>

@endsection