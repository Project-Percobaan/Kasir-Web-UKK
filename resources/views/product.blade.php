@extends('templates.layout')

@section('title', 'Product')

@section('content')

<style>
    a {
        text-decoration: none;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-add {
        background: black;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 20px;
        overflow: hidden;
    }

    th {
        background: #d6d6d6;
        padding: 15px;
        color: #7b0000;
        text-align: center;
    }

    td {
        padding: 15px;
        text-align: center;
    }

    tr:nth-child(odd) {
        background: #e8d8b0;
    }

    tr:nth-child(even) {
        background: #cfcfcf;
    }

    .img-product {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
    }

    .btn {
        padding: 7px 12px;
        border-radius: 10px;
        border: none;
        color: white;
        margin: 2px;
        cursor: pointer;
    }

    .btn-edit { background: #7b0000; }
    .btn-stock { background: #5a0000; }
    .btn-delete { background: #3a0000; }

    .pagination {
        display: flex;
        justify-content: center;
        list-style: none;
        gap: 5px;
        margin-top: 20px;
    }

    .pagination li a,
    .pagination li span {
        padding: 8px 12px;
        background: #ddd;
        border-radius: 8px;
        text-decoration: none;
        color: black;
    }

    .pagination .active span {
        background: #7b0000;
        color: white;
    }
</style>

<div class="top-bar">
    <div>
        <h1>Product</h1>
    </div>

    @if(auth()->user()->role == 'admin')
    <a href="/product/create">
        <button class="btn-add">Tambah Produk</button>
    </a>
    @endif
</div>
<!-- @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif -->
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            @if(auth()->user()->role == 'admin')
                <th>Aksi</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @forelse($products as $index => $product)
        <tr>
            <td>{{ $products->firstItem() + $index }}</td>

            <td>
                <img src="{{ asset('storage/'.$product->image) }}" class="img-product">
            </td>

            <td>{{ $product->name }}</td>

            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

            <td>{{ $product->stock }}</td>

            @if(auth()->user()->role == 'admin')
            <td>
                <a href="/product/{{ $product->id }}/edit">
                    <button class="btn btn-edit">Edit</button>
                </a>

                <!-- Update -->
                <button 
                    class="btn btn-stock"
                    data-bs-toggle="modal" 
                    data-bs-target="#editModal{{ $product->id }}">
                    Update Stok
                </button>

                <!-- Delete -->
                <button 
                    class="btn btn-delete"
                    data-bs-toggle="modal" 
                    data-bs-target="#deleteModal{{ $product->id }}">
                    Delete
                </button>
            </td>
            @endif
        </tr>

        <!-- MODAL UPDATE -->
        <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">

              <form action="/product/{{ $product->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                  <h5 class="modal-title">Update {{ $product->name }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                  <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ $product->name }}" required>
                  </div>

                  <div class="mb-3">
                    <label>Stock</label>
                    <input type="number" name="stock" class="form-control"
                        value="{{ $product->stock }}" required>
                  </div>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                  </button>
                  <button type="submit" class="btn btn-primary" style="background:#7b0000;">
                    Update
                  </button>
                </div>

              </form>

            </div>
          </div>
        </div>
        <!-- End Modal Update -->

        <!-- MODAL DELETE -->
        <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">

              <div class="modal-body">
                <h5>Yakin mau hapus?</h5>
                <p>{{ $product->name }}</p>

                <form action="{{ url('/product/' . $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE') <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-delete">
                        Yakin
                    </button>
                </form>
              </div>

            </div>
          </div>
        </div>
        <!-- End Modal Delete -->

        @empty
        <tr>
            <td colspan="6" style="padding:40px;">
                <p style="color:#7b0000;">Belum ada produk</p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if($products->count())
    <div>
        {{ $products->links() }}
    </div>
@endif

<!--  SUCCESS MODAL (DI LUAR TABLE) -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <div class="modal-body">
        <h1 style="font-size:50px; color:green;">✔</h1>
        <h5>Berhasil!</h5>
        <p>Produk berhasil dihapus</p>
      </div>
    </div>
  </div>
</div>
<!-- end modal success -->

@if(session('success_delete'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    var successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
});
</script>
@endif

@endsection