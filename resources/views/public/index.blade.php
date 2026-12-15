@extends('layouts.public')

@section('title', 'Beranda — CineData Bioskop')

@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-semibold">
                        <i class="bi bi-camera-reels me-1"></i> Portal Informasi Film Bioskop
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Jelajahi Koleksi Data Film Bioskop</h1>
                    <p class="lead text-light opacity-75 mb-4">
                        Temukan informasi lengkap film mulai dari ID Film, Judul, Genre, Sutradara, hingga Tahun Rilis secara cepat dan informatif.
                    </p>
                    <a href="{{ route('katalog') }}" class="btn btn-warning fw-semibold px-4 py-2">
                        <i class="bi bi-collection-play me-1"></i> Buka Katalog Lengkap
                    </a>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="bg-white bg-opacity-10 rounded-4 p-4 d-inline-block text-start">
                        <div class="small text-warning fw-semibold">Total Film Terdaftar</div>
                        <div class="display-6 fw-bold">{{ $totalFilms }}</div>
                        <div class="small text-light opacity-75">{{ $genres->count() }} Genre Tersedia</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Film Terbaru</h3>
                    <p class="text-muted small mb-0">Pilihan film terbaru yang baru saja ditambahkan</p>
                </div>
                <a href="{{ route('katalog') }}" class="btn btn-outline-primary btn-sm">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach ($films as $film)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card film-card h-100 shadow-sm">
                            @if ($film->gambar)
                                <img src="{{ asset('storage/' . $film->gambar) }}" alt="{{ $film->judul }}" class="film-poster">
                            @else
                                <div class="film-poster-placeholder">
                                    <i class="bi bi-camera-reels display-4 mb-2"></i>
                                    <span class="small">Tidak Ada Poster</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-dark-subtle text-dark">{{ $film->id_film }}</span>
                                    <span class="badge badge-genre">{{ $film->genre }}</span>
                                </div>
                                <h5 class="card-title fw-bold mb-2">{{ $film->judul }}</h5>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-person-video3 me-1"></i> {{ $film->sutradara }}
                                </p>
                                <p class="card-text small text-muted mb-3">
                                    <i class="bi bi-calendar-event me-1"></i> Tahun Rilis: {{ $film->tahun_rilis }}
                                </p>
                                <button type="button"
                                        class="btn btn-outline-primary btn-sm mt-auto w-100 btn-detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-id="{{ $film->id_film }}"
                                        data-judul="{{ $film->judul }}"
                                        data-genre="{{ $film->genre }}"
                                        data-sutradara="{{ $film->sutradara }}"
                                        data-tahun="{{ $film->tahun_rilis }}"
                                        data-sinopsis="{{ $film->sinopsis ?? 'Tidak ada sinopsis.' }}"
                                        data-gambar="{{ $film->gambar ? asset('storage/' . $film->gambar) : '' }}">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
