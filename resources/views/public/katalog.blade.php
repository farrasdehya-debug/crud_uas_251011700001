@extends('layouts.public')

@section('title', 'Katalog Film — CineData Bioskop')

@section('content')
    <section class="bg-dark text-white py-4 border-bottom border-secondary">
        <div class="container">
            <h2 class="fw-bold mb-1"><i class="bi bi-collection-play text-warning me-2"></i>Katalog Film Bioskop</h2>
            <p class="text-light opacity-75 mb-0 small">Telusuri seluruh koleksi film, cari berdasarkan judul/sutradara, atau filter berdasarkan genre.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('katalog') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="search" class="form-label fw-semibold small text-muted">Cari Film</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" id="search" class="form-control"
                                       placeholder="Cari judul, sutradara, atau ID film..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="genre" class="form-label fw-semibold small text-muted">Filter Genre</label>
                            <select name="genre" id="genre" class="form-select">
                                <option value="">Semua Genre</option>
                                @foreach ($genres as $g)
                                    <option value="{{ $g }}" {{ request('genre') === $g ? 'selected' : '' }}>
                                        {{ $g }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                            @if (request('search') || request('genre'))
                                <a href="{{ route('katalog') }}" class="btn btn-outline-secondary" title="Reset">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if ($films->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-film display-1 text-muted"></i>
                    <h4 class="mt-3 fw-bold">Data Film Tidak Ditemukan</h4>
                    <p class="text-muted">Belum ada data film yang sesuai dengan pencarian Anda.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($films as $film)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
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
            @endif
        </div>
    </section>
@endsection
