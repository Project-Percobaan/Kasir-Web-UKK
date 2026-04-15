@extends('templates.layout')

@section('title', 'Data Member')

@section('content')

<style>
    .card-custom {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .table-member {
        width: 100%;
        margin-top: 20px;
    }
    .table-member th {
        background-color: #f8f9fa;
        color: #7b0000;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 15px;
        border-bottom: 2px solid #eee;
    }
    .table-member td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #eee;
    }
    .btn-action {
        padding: 5px 15px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        border: none;
        color: white;
    }
    .btn-edit { background-color: #7b0000; }
    .btn-delete { background-color: #333; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: bold; color: #333;">Data Member</h1>
</div>

<div class="card-custom">
    <table class="table-member text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Member</th>
                <th>No Telephone</th>
                <th>Sisa Points</th>
                <th>Tanggal Terdaftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $member)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><b>{{ $member->name }}</b></td>
                <td><b>{{ $member->telephone }}</b></td>
                <td><b>{{ number_format($member->points, 0, ',', '.') }} Poin</b></td>
                <td>
                    <div style="font-size: 14px; color: #555;">
                        {{ $member->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}
                    </div>
                    <small class="text-muted">
                        {{ $member->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB
                    </small>
                </td>
                <td>
                    <button class="btn-action btn-edit" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEdit"
                            data-id="{{ $member->id }}"
                            data-name="{{ $member->name }}"
                            data-phone="{{ $member->telephone }}"
                            data-points="{{ $member->points }}">
                        Edit
                    </button>

                    <button class="btn-action btn-delete" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalDelete"
                            data-id="{{ $member->id }}">
                        Hapus
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title" style="font-weight: bold; color: #7b0000;">Update Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Member</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required style="background: #f0f0f0; border: none; padding: 10px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telephone</label>
                        <input type="text" name="telephone" id="edit_phone" class="form-control" required style="background: #f0f0f0; border: none; padding: 10px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Points</label>
                        <input type="number" name="points" id="edit_points" class="form-control" required style="background: #f0f0f0; border: none; padding: 10px;">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-action btn-edit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 20px; text-align: center;">
            <form id="formDelete" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <i class="fa-solid fa-triangle-exclamation mb-3" style="font-size: 50px; color: #7b0000;"></i>
                    <h5 style="font-weight: bold;">Hapus Member?</h5>
                    <p class="text-muted">Data yang dihapus tidak dapat dikembalikan.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" style="border-radius: 8px;">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Logic untuk Modal Edit (Mengisi data otomatis)
    const modalEdit = document.getElementById('modalEdit');
    modalEdit.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const phone = button.getAttribute('data-phone');
        const points = button.getAttribute('data-points');

        const form = document.getElementById('formEdit');
        form.action = '/member/' + id; // Sesuaikan URL dengan route update kamu

        document.getElementById('edit_name').value = name;
        document.getElementById('edit_phone').value = phone;
        document.getElementById('edit_points').value = points;
    });

    // Logic untuk Modal Delete (Mengatur URL action)
    const modalDelete = document.getElementById('modalDelete');
    modalDelete.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const form = document.getElementById('formDelete');
        form.action = '/member/' + id; // Sesuaikan URL dengan route destroy kamu
    });
</script>

@endsection