@extends('templates.layout')

@section('title', 'Data Pembelian')

@section('content')

<style>
    .header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-red {
        background: #7b0000;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
    }

    .card {
        background: #ddd;
        padding: 30px;
        border-radius: 20px;
    }

    .top-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .top-controls input {
        padding: 8px;
        border-radius: 8px;
        border: none;
        background: #cfcfcf;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 10px;
        border-bottom: 2px solid #999;
        color: #444;
    }

    td {
        padding: 15px 10px;
        border-bottom: 1px solid #bbb;
    }

    .btn-lihat {
        background: #7b0000;
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        cursor: pointer;
    }

    .pagination {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin-top: 20px;
}

.page-item {
    list-style: none;
}

.page-link {
    padding: 8px 12px;
    background: #ccc;
    border-radius: 8px;
    text-decoration: none;
    color: black;
}

.page-item.active .page-link {
    background: #7b0000;
    color: white;
}
</style>

<!-- HEADER -->
<div class="header-bar">
    <h1>Data Pembelian</h1>
    @if(auth()->user()->role === 'kasir')
    <a href="/transactions/create">
        <button class="btn-red">Tambah Pembelian</button>
    </a>
    @endif
</div>

<div class="card">

    <!-- TOP CONTROL -->
    <div class="top-controls">
        <div style="display:flex; gap:10px;">

            <a href="{{ route('transactions.export') }}">
                <button class="btn-red">Export Pembelian (.xlsx)</button>
            </a>
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'asc']) }}">
            <button class="btn-red"
                style="{{ request('sort')=='asc' ? 'background:#500000;' : '' }}">
                <i class="fa-solid fa-arrow-up-wide-short"></i>
            </button>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['sort' => 'desc']) }}">
            <button class="btn-red"
                style="{{ request('sort')=='desc' ? 'background:#500000;' : '' }}">
                <i class="fa-solid fa-arrow-down-wide-short"></i>
            </button>
        </a>
    </div>

        <div>
            <form method="GET" action="/transactions">
                Cari:
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search..." 
                    value="{{ request('search') }}"
                >
                <button class="btn-red" type="submit">Cari</button>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Pembelian</th>
                <th>Total Harga</th>
                <th>Dibuat Oleh</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @forelse($transactions as $index => $trx)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    {{ $trx->customer_name ?? 'NON-MEMBER' }}
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($trx->created_at)->format('d, F Y') }}
                </td>

                <td>
                    Rp. {{ number_format($trx->total, 0, ',', '.') }}
                </td>

                <td>
                    {{ $trx->user->name ?? 'Petugas' }}
                </td>

                <td>
                    <button 
                        class="btn-lihat btn-detail"
                        data-id="{{ $trx->id }}"
                        data-bs-toggle="modal"
                        data-bs-target="#detailModal"
                    >
                        Lihat
                    </button>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:30px;">
                    Belum ada transaksi
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px;">
    {{ $transactions->links() }}
</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:15px;">

      <div class="modal-header">
        <h5 class="modal-title">Detail Pembelian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div style="display:flex; justify-content:space-between;">
            <div>
                <div id="memberStatus"></div>
                <div id="phone"></div>
                <div id="points"></div>
            </div>
            <div>
                <div id="joinDate"></div>
            </div>
        </div>

        <br>

        <table style="width:100%; text-align:center;">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody id="detailBody"></tbody>
        </table>

        <div style="text-align:right; margin-top:10px;">
            <b>Total Rp. <span id="total"></span></b>
        </div>

        <br>

        <div style="text-align:center;">
            <div id="createdAt"></div>
            <div id="createdBy"></div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btn-detail').forEach(btn => {
    btn.addEventListener('click', function () {

        let id = this.dataset.id;

        fetch(`/transactions/${id}`)
        .then(res => res.json())
        .then(data => {

            document.getElementById('memberStatus').innerText =
                "Member Status : " + (data.is_member ? "Member" : "Non Member");

            document.getElementById('phone').innerText =
                "No HP : " + (data.telephone ?? '-');

            document.getElementById('points').innerText =
                "Poin Member : " + (data.member?.points ?? 0);

            let join = data.member?.created_at;

if (join) {
    let date = new Date(join);
    join = date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
} else {
    join = '-';
}

document.getElementById('joinDate').innerText =
    "Bergabung Sejak : " + join;

            let html = '';
            data.details.forEach(item => {
                html += `
                <tr>
                    <td>${item.product.name}</td>
                    <td>${item.quantity}</td>
                    <td>Rp ${Number(item.price).toLocaleString('id-ID')}</td>
                    <td>Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                </tr>`;
            });

            document.getElementById('detailBody').innerHTML = html;

            document.getElementById('total').innerText =
                Number(data.total).toLocaleString('id-ID');

            document.getElementById('createdAt').innerText =
                "Dibuat pada : " + new Date(data.created_at).toLocaleString('id-ID');

            document.getElementById('createdBy').innerText =
                "Oleh : " + (data.user?.name ?? 'Petugas');

        });
    });
});
</script>

@endsection