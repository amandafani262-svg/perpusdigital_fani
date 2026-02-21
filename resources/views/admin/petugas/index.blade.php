@extends('layouts.app')

@section('content')

<h3>Data Petugas</h3>

<a href="{{ route('admin.petugas.create') }}" class="btn btn-primary mb-3">
    + Tambah Petugas
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($petugas as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama}}</td>
            <td>{{ $p->email }}</td>
            <td>
                <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus petugas ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">
                Belum ada data petugas
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
