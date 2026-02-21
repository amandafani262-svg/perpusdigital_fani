@extends('layouts.app')

@section('title','Data Buku')

@section('content')
<h4 class="mb-4">Data Buku</h4>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
    + Tambah Buku
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Cover</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($bukus as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->penulis }}</td>
            <td>{{ $item->penerbit }}</td>
            <td>{{ $item->tahun_terbit }}</td>
            <td>{{ $item->stok }}</td>

            {{-- KATEGORI (INI FIX UTAMANYA) --}}
            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>

            {{-- DESKRIPSI --}}
            <td>
                {{ \Illuminate\Support\Str::limit($item->deskripsi, 40) }}
            </td>

            {{-- COVER --}}
            <td>
                @if($item->cover)
                    <img src="{{ asset('storage/'.$item->cover) }}" width="60">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            {{-- AKSI --}}
        <td>
    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('buku.destroy', $item->id) }}"
          method="POST"
          style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm"
            onclick="return confirm('Hapus data?')">
            Hapus
        </button>
    </form>
</td>

        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center text-muted">
                Data buku masih kosong
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
