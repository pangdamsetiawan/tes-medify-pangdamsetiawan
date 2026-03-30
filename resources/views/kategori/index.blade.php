@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('kategori.index') }}" class="row">
                        <div class="col-md-4">
                            <input type="text" name="kode" class="form-control" placeholder="Cari Kode Kategori..." value="{{ request('kode') }}">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="nama" class="form-control" placeholder="Cari Nama Kategori..." value="{{ request('nama') }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Daftar Kategori
                    <a href="{{ route('kategori.create') }}" class="btn btn-success btn-sm float-end">Tambah Kategori</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th width="250">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $index => $kat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $kat->kode }}</td>
                                <td>{{ $kat->nama }}</td>
                                <td>
                                    <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST">
                                        <a href="{{ route('kategori.show', $kat->id) }}" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('kategori.edit', $kat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection