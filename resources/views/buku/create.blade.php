@extends('layouts.master')

@section('content')
    <h1 class="mt-2">Tambah Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/buku">Data Buku</a></li>
        <li class="breadcrumb-item active">Tambah Buku</li>
    </ol>

    <div class="card mb-4" style="max-width: 720px;">
        <div class="card-header"><i class="fas fa-plus me-1"></i> Form Tambah Buku</div>
        <div class="card-body">
            @if (count($errors) > 0)
                <ul class="alert alert-danger ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="post" action="{{ route('buku.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tanggal Terbit</label>
                    <input type="text" name="tgl_terbit" class="date form-control" placeholder="yyyy/mm/dd"
                           autocomplete="off" value="{{ old('tgl_terbit') }}">
                </div>
                <div class="mb-4">
                    <label class="form-label">Sampul Buku</label>
                    <input type="file" name="sampul" class="form-control" accept="image/png, image/jpeg">
                    <div class="form-text">JPG atau PNG, maksimal 2 MB.</div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
                <a href="/buku" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
