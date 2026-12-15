@extends('layouts.admin')

@section('title', 'Edit Data Film')
@section('page-title', 'Edit Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Form Edit Film: {{ $film->judul }}</h5>
        <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="id_film" class="form-label fw-semibold">ID Film <span class="text-danger">*</span></label>
                    <input type="text" name="id_film" id="id_film"
                           class="form-control @error('id_film') is-invalid @enderror"
                           value="{{ old('id_film', $film->id_film) }}">
                    @error('id_film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="judul" class="form-label fw-semibold">Judul Film <span class="text-danger">*</span></label>
                    <input type="text" name="judul" id="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $film->judul) }}">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="genre" class="form-label fw-semibold">Genre <span class="text-danger">*</span></label>
                    <input type="text" name="genre" id="genre"
                           class="form-control @error('genre') is-invalid @enderror"
                           value="{{ old('genre', $film->genre) }}">
                    @error('genre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="sutradara" class="form-label fw-semibold">Sutradara <span class="text-danger">*</span></label>
                    <input type="text" name="sutradara" id="sutradara"
                           class="form-control @error('sutradara') is-invalid @enderror"
                           value="{{ old('sutradara', $film->sutradara) }}">
                    @error('sutradara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tahun_rilis" class="form-label fw-semibold">Tahun Rilis <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_rilis" id="tahun_rilis"
                           class="form-control @error('tahun_rilis') is-invalid @enderror"
                           value="{{ old('tahun_rilis', $film->tahun_rilis) }}" min="1900" max="{{ date('Y') + 5 }}">
                    @error('tahun_rilis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label fw-semibold">Gambar Poster (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Poster Saat Ini</label>
                    <div>
                        @if ($film->gambar)
                            <img id="previewGambar" src="{{ asset('storage/' . $film->gambar) }}" alt="{{ $film->judul }}" class="img-thumbnail" style="max-height: 150px;">
                        @else
                            <img id="previewGambar" src="#" alt="Preview" class="img-thumbnail d-none" style="max-height: 150px;">
                            <span id="noPosterText" class="text-muted small">Belum ada poster</span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <label for="sinopsis" class="form-label fw-semibold">Sinopsis (Opsional)</label>
                    <textarea name="sinopsis" id="sinopsis" rows="3"
                              class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis', $film->sinopsis) }}</textarea>
                    @error('sinopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning text-white fw-semibold">
                    <i class="bi bi-save me-1"></i> Perbarui Data
                </button>
                <a href="{{ route('films.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#gambar').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#previewGambar').attr('src', ev.target.result).removeClass('d-none');
                $('#noPosterText').addClass('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
