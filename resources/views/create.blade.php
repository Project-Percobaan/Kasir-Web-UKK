@extends('templates.layout')

@section('title', 'Create User')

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

    input, select {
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

<h1>Create User</h1>

<form action="/user/store" method="POST">
    @csrf

    <div class="form-container">
        <div class="form-row">

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama *</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Role *</label>
                <select name="role">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
                @error('role') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>

    <button class="btn-save">Simpan</button>

</form>

@endsection