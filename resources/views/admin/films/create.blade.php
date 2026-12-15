@extends('layouts.admin')

@section('title', 'Tambah Data Film')
@section('page-title', 'Tambah Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Form Tambah Film</h5>
        <a href="{{ route('films.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="id_film" class="form-label fw-semibold">ID Film <span class="text-danger">*</span></label>
                    <input type="text" name="id_film" id="id_film"
                           class="form-control @error('id_film') is-invalid @enderror"
                           value="{{ old('id_film') }}" placeholder="Contoh: FLM006">
                    @error('id_film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="judul" class="form-label fw-semibold">Judul Film <span class="text-danger">*</span></label>
                    <input type="text" name="judul" id="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}" placeholder="Masukkan judul film">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="genre" class="form-label fw-semibold">Genre <span class="text-danger">*</span></label>
                    <input type="text" name="genre" id="genre"
                           class="form-control @error('genre') is-invalid @enderror"
                           value="{{ old('genre') }}" placeholder="Contoh: Action, Drama, Sci-Fi">
                    @error('genre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="sutradara" class="form-label fw-semibold">Sutradara <span class="text-danger">*</span></label>
                    <input type="text" name="sutradara" id="sutradara"
                           class="form-control @error('sutradara') is-invalid @enderror"
                           value="{{ old('sutradara') }}" placeholder="Nama sutradara">
                    @error('sutradara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tahun_rilis" class="form-label fw-semibold">Tahun Rilis <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_rilis" id="tahun_rilis"
                           class="form-control @error('tahun_rilis') is-invalid @enderror"
                           value="{{ old('tahun_rilis') }}" placeholder="Contoh: 2024" min="1900" max="{{ date('Y') + 5 }}">
                    @error('tahun_rilis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label fw-semibold">Gambar Poster <span class="text-danger">*</span></label>
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Preview Poster</label>
                    <div>
                        <img id="previewGambar" src="#" alt="Preview" class="img-thumbnail d-none" style="max-height: 150px;">
                    </div>
                </div>

                <div class="col-12">
                    <label for="sinopsis" class="form-label fw-semibold">Sinopsis (Opsional)</label>
                    <textarea name="sinopsis" id="sinopsis" rows="3"
                              class="form-control @error('sinopsis') is-invalid @enderror"
                              placeholder="Ringkasan cerita film...">{{ old('sinopsis') }}</textarea>
                    @error('sinopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Data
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
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
