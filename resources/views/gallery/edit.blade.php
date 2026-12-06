@extends('layouts.master')

@section('content')
    <h1 class="mt-2">Edit Foto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}">Gallery</a></li>
        <li class="breadcrumb-item active">Edit Foto</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-edit me-1"></i> Form Edit Foto</div>
        <div class="card-body">
            <form action="{{ route('gallery.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="buku_id" class="form-label">Buku</label>
                    <select name="buku_id" id="buku_id" class="form-select">
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($bukus as $buku)
                            <option value="{{ $buku->id }}" @selected(old('buku_id', $post->buku_id) == $buku->id)>{{ $buku->judul }}</option>
                        @endforeach
                    </select>
                    @error('buku_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}">
                    @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" rows="4" name="description">{{ old('description', $post->description) }}</textarea>
                    @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label for="picture" class="form-label">Gambar</label>
                    @if ($post->picture)
                        <img src="{{ asset('storage/posts_image/' . $post->picture) }}" alt="{{ $post->title }}"
                             class="d-block mb-2 rounded border" style="height: 120px;">
                    @endif
                    <input type="file" class="form-control" id="picture" name="picture" accept="image/png, image/jpeg">
                    <div class="form-text">Kosongkan jika gambar tidak diganti.</div>
                    @error('picture') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
