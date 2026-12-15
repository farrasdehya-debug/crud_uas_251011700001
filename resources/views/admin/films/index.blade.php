@extends('layouts.admin')

@section('title', 'Data Film Bioskop')
@section('page-title', 'Pengelolaan Data Film Bioskop')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 fw-bold">Daftar Film Bioskop</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('films.export-pdf') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('films.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Data Film
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="filmsTable" class="table table-striped table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>ID Film</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun Rilis</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $index => $film)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-secondary">{{ $film->id_film }}</span></td>
                            <td>
                                @if ($film->gambar)
                                    <img src="{{ asset('storage/' . $film->gambar) }}" alt="{{ $film->judul }}" class="rounded" style="width: 50px; height: 68px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $film->judul }}</td>
                            <td><span class="badge bg-info text-dark">{{ $film->genre }}</span></td>
                            <td>{{ $film->sutradara }}</td>
                            <td>{{ $film->tahun_rilis }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('films.show', $film) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('films.edit', $film) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('films.destroy', $film) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus film {{ $film->judul }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#filmsTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang cocok"
            }
        });
    });
</script>
@endpush
