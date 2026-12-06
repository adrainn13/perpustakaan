@extends('layouts.master')

@section('content')
    <h1 class="mt-2">Gallery</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Gallery</li>
    </ol>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-images me-1"></i> Daftar Foto</span>
            @if (Auth::user()->level == 'admin')
                <a href="{{ route('gallery.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Foto
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="row g-3">
                @forelse ($galleries as $gallery)
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="{{ asset('storage/posts_image/' . $gallery->picture) }}"
                           data-lightbox="gallery" data-title="{{ $gallery->title }}: {{ $gallery->description }}">
                            <img src="{{ asset('storage/posts_image/' . $gallery->picture) }}" alt="{{ $gallery->title }}"
                                 class="img-fluid rounded border mb-1" style="aspect-ratio: 1; object-fit: cover; width: 100%;">
                        </a>
                        <div class="small fw-semibold text-truncate">{{ $gallery->title }}</div>
                        <div class="small text-muted text-truncate">{{ $gallery->buku->judul }}</div>
                        @if (Auth::user()->level == 'admin')
                            <div class="d-flex gap-1 mt-1">
                                <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus foto ini?')">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <h5 class="text-muted">Tidak ada data.</h5>
                @endforelse
            </div>
            <div class="mt-3">{{ $galleries->links() }}</div>
        </div>
    </div>
@endsection
