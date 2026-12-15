@extends('layouts.admin')

@section('title', 'Detail Film')
@section('page-title', 'Detail Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Detail Film: {{ $film->judul }}</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('films.edit', $film) }}" class="btn btn-warning btn-sm text-white">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                @if ($film->gambar)
                    <img src="{{ asset('storage/' . $film->gambar) }}" alt="{{ $film->judul }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 340px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted" style="height: 280px;">
                        <i class="bi bi-camera-reels fs-1 mb-2"></i>
                        <span>Tidak ada poster</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th class="bg-light" style="width: 180px;">ID Film</th>
                        <td><span class="badge bg-secondary">{{ $film->id_film }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Judul</th>
                        <td class="fw-bold">{{ $film->judul }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Genre</th>
                        <td><span class="badge bg-info text-dark">{{ $film->genre }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Sutradara</th>
                        <td>{{ $film->sutradara }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tahun Rilis</th>
                        <td>{{ $film->tahun_rilis }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Sinopsis</th>
                        <td>{{ $film->sinopsis ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
