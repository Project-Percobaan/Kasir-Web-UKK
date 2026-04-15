@extends('templates.layout')

@section('title', 'User')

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
        background: #7b0000;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
    }

    .card {
        background: #ddd;
        padding: 30px;
        border-radius: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 10px;
        border-bottom: 2px solid #999;
        color: #555;
    }

    td {
        padding: 15px 10px;
        border-bottom: 1px solid #bbb;
    }

    .btn {
        padding: 6px 12px;
        border-radius: 8px;
        border: none;
        color: white;
        cursor: pointer;
    }

    .btn-edit {
        background: #7b0000;
    }

    .btn-delete {
        background: #5a0000;
    }

    .pagination-wrapper {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.pagination {
    display: flex;
    list-style: none;
    gap: 6px;
    padding: 0;
}

.pagination li a,
.pagination li span {
    padding: 8px 14px;
    border-radius: 8px;
    background: #e0e0e0;
    color: #333;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
}

.pagination li a:hover {
    background: #7b0000;
    color: white;
}

.pagination .active span {
    background: #7b0000;
    color: white;
    font-weight: bold;
}

.pagination .disabled span {
    background: #ccc;
    color: #888;
}
</style>

<div class="top-bar">
    <h1>Data User</h1>

    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px;">
        @if(auth()->user()->role == 'admin')
            <a href="/user/create" style="text-decoration: none;">
                <button class="btn-add" style="margin: 0;">Tambah User</button>
            </a>

            <a href="{{ route('user.export') }}" class="btn-export" style="text-decoration: none; background: #1d6f42; color: white; padding: 10px 20px; border-radius: 10px; display: flex; align-items: center;">
                Export Excel
            </a>
        @endif
    </div>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Email</th>
                <th>Nama Pengguna</th>
                <th>Role</th>

                @if(auth()->user()->role == 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($users as $index => $user)
            <tr>
                <td>{{ $users->firstItem() + $index }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->role }}</td>

                @if(auth()->user()->role == 'admin')
                <td>
                    <a href="/user/{{ $user->id }}/edit">
                        <button class="btn btn-edit">Edit</button>
                    </a>

                    <button 
                        class="btn btn-delete"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteModal{{ $user->id }}">
                        Hapus
                    </button>
                </td>
                @endif
            </tr>
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Yakin mau hapus user <b>{{ $user->name }}</b>?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <form action="/user/{{ $user->id }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger">
                            Hapus
                        </button>
                    </form>
                </div>

                </div>
            </div>
            </div>

            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:30px;">
                    Belum ada user
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- {{-- Pagination --}} -->
@if($users->count())
    <div class="pagination-wrapper" style="margin-top:20px; ">
        {{ $users->links() }}
    </div>
@endif

@endsection