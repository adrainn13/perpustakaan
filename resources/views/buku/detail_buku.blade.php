@extends('layouts.master')

@section('content')
<h1 class="mt-2">Buku: {{ $bukus->judul }}</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('buku.list') }}">Galeri Buku</a></li>
    <li class="breadcrumb-item active">{{ $bukus->judul }}</li>
</ol>

<section id="album" class="py-3 text-center bg-light rounded">
    <div class="container">
        <div class="row g-4">
            @forelse ($galeris as $data)
                <div class="col-md-4">
                    <a href="{{ asset('storage/posts_image/' . $data->picture) }}"
                       data-lightbox="image-1" data-title="{{ $data->description }}">
                        <img src="{{ asset('storage/posts_image/' . $data->picture) }}" alt="{{ $data->title }}"
                             class="rounded shadow-sm" style="width: 100%; height: 200px; object-fit: cover;">
                    </a>
                    <h5 class="mt-2">{{ $data->title }}</h5>
                </div>
            @empty
                <p class="text-muted my-4">Buku ini belum memiliki foto galeri.</p>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $galeris->links() }}</div>
    </div>
</section>
@endsection