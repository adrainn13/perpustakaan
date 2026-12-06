@extends('layouts.master')

@section('content')
    <h1 class="mt-2">Data Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Buku</li>
    </ol>

    @if (Session::has('pesan'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ Session::get('pesan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><i class="fas fa-table me-1"></i> Daftar Buku</div>
            <div class="d-flex gap-2">
                <form action="{{ route('buku.search') }}" method="get">
                    <div class="input-group input-group-sm">
                        <input type="text" name="kata" class="form-control" placeholder="Cari judul atau penulis...">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                @if (Auth::check() && Auth::user()->level == 'admin')
                    <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Buku
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Sampul</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th class>Harga</th>
                            <th>Tanggal Terbit</th>
                            @if (Auth::check() && Auth::user()->level == 'admin')
                                <th class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_buku as $buku)
                            <tr>
                                <td>{{ ++$no }}</td>
                                <td>
                                    @if ($buku->sampul)
                                        <img src="{{ asset('storage/' . $buku->sampul) }}" alt="Sampul {{ $buku->judul }}"
                                             class="rounded border" style="height: 60px; width: 45px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">–</span>
                                    @endif
                                </td>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->penulis }}</td>
                                <td class>{{ "Rp. ".number_format($buku->harga, 2, ',', '.') }}</td>
                                <td>{{ $buku->tgl_terbit->format('d/m/Y') }}</td>
                                @if (Auth::check() && Auth::user()->level == 'admin')
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin mau di hapus?')" type="submit"
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <strong>Jumlah Buku: {{ $jumlah_buku }}</strong>
                {{ $data_buku->links() }}
            </div>
        </div>
    </div>
@endsection
