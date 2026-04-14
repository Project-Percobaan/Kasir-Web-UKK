@extends('templates.layout')

@section('title', 'Edit User')

@section('content')

<style>
    .form-container {
        background: #ddd;
        padding: 40px;
        border-radius: 20px;
        width: 80%;
        margin: auto;
    }

    .form-group {
        width: 45%;
        margin-bottom: 25px;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    label {
        display: block;
        margin-bottom: 5px;
        color: #555;
    }

    input, select {
        width: 100%;
        padding: 12px;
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

<h1>Edit User</h1>

<form action="/user/{{ $user->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-container">

        <div class="form-row">

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Role *</label>
                <select name="role">
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('role') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

        </div>

        <button class="btn-save">Simpan</button>

    </div>

</form>

@endsection