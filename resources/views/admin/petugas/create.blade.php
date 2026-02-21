@extends('layouts.app')

@section('content')

<h3>Tambah Petugas</h3>

<form action="{{ route('admin.petugas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
