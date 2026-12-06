@extends('layouts.master')

@section('content')
<h1 class="mt-2">Galeri Buku</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Galeri Buku</li>
</ol>

<div class="row g-4">
    @foreach ($bukus as $buku)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                @if ($buku->sampul)
                    <img src="{{ asset('storage/' . $buku->sampul) }}" alt="Sampul {{ $buku->judul }}"
                         class="card-img-top" style="height: 220px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 220px;">
                        Tanpa sampul
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-1">{{ $buku->judul }}</h6>
                    <p class="small text-muted mb-0">{{ $buku->penulis }} · {{ $buku->photos_count }} foto</p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="btn btn-primary btn-sm w-100">Lihat Galeri</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $bukus->links() }}</div>
@endsection