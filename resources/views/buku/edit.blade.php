@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-warning">
            <h5>Edit Buku</h5>
        </div>
        <div class="card-body">

            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control">
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ $buku->kategori_id == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}">
                </div>

                <div class="mb-3">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}">
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="{{ $buku->tahun_terbit }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control">{{ $buku->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Cover (opsional)</label>
                    <input type="file" name="cover" class="form-control">
                    @if($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}" width="80" class="mt-2">
                    @endif
                </div>

                <div class="mb-3">
    <label class="form-label fw-bold">File eBook (PDF)</label>

    @if($buku->file_ebook)
        <div class="mb-2">
            📄 <strong>eBook saat ini:</strong><br>
            <a href="{{ asset('storage/'.$buku->file_ebook) }}"
               target="_blank"
               class="btn btn-sm btn-outline-primary mt-1">
                Lihat / Download eBook
            </a>
        </div>
    @else
        <p class="text-muted">Belum ada eBook</p>
    @endif

    <input type="file"
           name="file_ebook"
           class="form-control"
           accept="application/pdf">

    <small class="text-muted">
        Kosongkan jika tidak ingin mengganti eBook
    </small>
</div>

                <button class="btn btn-warning">Update</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection
