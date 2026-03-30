@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card">
                <div class="card-header">{{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ isset($kategori) ? route('kategori.update', $kategori->id) : route('kategori.store') }}">
                        @csrf
                        @if(isset($kategori))
                            @method('PUT')
                        @endif

                        <div class="form-group mb-3">
                            <label>Kode Kategori</label>
                            <input type="text" class="form-control @error('kode') is-invalid @enderror" name="kode" value="{{ old('kode', $kategori->kode ?? '') }}" required>
                            @error('kode') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" required>
                            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection