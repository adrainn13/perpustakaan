@extends('layouts.master')

@section('content')
    <h1 class="mt-2">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Selamat datang, {{ Auth::user()->name }}</li>
    </ol>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="small">Jumlah Buku</div>
                    <div class="fs-3 fw-bold">{{ $jumlah_buku }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="/buku">Lihat data buku</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="small">Total Harga Buku</div>
                    <div class="fs-3 fw-bold">Rp {{ number_format($total_harga, 0, ',', '.') }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="/buku">Lihat detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        @if (Auth::check() && Auth::user()->level == 'admin')
            <div class="col-xl-4 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="small">Tambah Data</div>
                        <div class="fs-3 fw-bold"><i class="fas fa-plus"></i> Buku Baru</div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('buku.create') }}">Buka form</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-bell me-1"></i> Notifikasi
                @if (Auth::user()->unreadNotifications->count())
                    <span class="badge bg-danger">{{ Auth::user()->unreadNotifications->count() }}</span>
                @endif
            </span>
            @if (Auth::user()->unreadNotifications->count())
                <form action="{{ route('notifikasi.baca') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
                </form>
            @endif
        </div>
        <ul class="list-group list-group-flush">
            @forelse ($notifikasi as $n)
                <li class="list-group-item d-flex justify-content-between {{ $n->read_at ? '' : 'fw-semibold' }}">
                    <span>{{ $n->data['pesan'] }}</span>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </li>
            @empty
                <li class="list-group-item text-muted">Belum ada notifikasi.</li>
            @endforelse
        </ul>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> 5 Buku Terbaru</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th class=>Harga</th>
                            <th>Tanggal Terbit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku_terbaru as $buku)
                            <tr>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->penulis }}</td>
                                <td class>{{ "Rp. ".number_format($buku->harga, 2, ',', '.') }}</td>
                                <td>{{ $buku->tgl_terbit->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection