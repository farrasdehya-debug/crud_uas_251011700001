<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CineData Bioskop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 55%, #312e81 100%);
            color: #fff;
            padding: 4.5rem 0 3.5rem;
        }
        .film-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #fff;
        }
        .film-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        }
        .film-poster {
            aspect-ratio: 2 / 3;
            width: 100%;
            height: auto;
            object-fit: contain;
            background-color: #0f172a;
        }
        .film-poster-placeholder {
            aspect-ratio: 2 / 3;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #94a3b8;
        }
        .badge-genre {
            background-color: #eef2ff;
            color: #4338ca;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="bg-warning text-dark rounded-3 px-2 py-1 d-inline-flex align-items-center">
                    <i class="bi bi-film"></i>
                </span>
                <span>CineData <span class="text-warning">Bioskop</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-warning' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog') && !request('genre') ? 'active fw-semibold text-warning' : '' }}" href="{{ route('katalog') }}">
                            <i class="bi bi-collection-play me-1"></i> Katalog Film
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request('genre') ? 'active fw-semibold text-warning' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-tags me-1"></i> Genre
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow">
                            <li>
                                <a class="dropdown-item {{ !request('genre') ? 'active' : '' }}" href="{{ route('katalog') }}">
                                    Semua Genre
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach ($genres as $g)
                                <li>
                                    <a class="dropdown-item {{ request('genre') === $g ? 'active' : '' }}" href="{{ route('katalog', ['genre' => $g]) }}">
                                        {{ $g }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a class="btn btn-warning btn-sm fw-semibold px-3" href="{{ route('films.index') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Modal Detail Film -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="modalJudul">Detail Film</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <img id="modalGambar" src="" alt="Poster Film" class="img-fluid rounded-3 shadow-sm d-none" style="max-height: 280px; object-fit: cover;">
                            <div id="modalNoGambar" class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 240px;">
                                <span><i class="bi bi-camera-reels fs-1 d-block mb-1"></i>Tanpa Poster</span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless table-sm mb-3">
                                <tr>
                                    <th class="text-muted" style="width: 130px;">ID Film</th>
                                    <td class="fw-semibold" id="modalIdFilm"></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Genre</th>
                                    <td><span class="badge badge-genre" id="modalGenre"></span></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Sutradara</th>
                                    <td id="modalSutradara"></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Tahun Rilis</th>
                                    <td id="modalTahun"></td>
                                </tr>
                            </table>
                            <h6 class="fw-bold text-muted small text-uppercase">Sinopsis</h6>
                            <p class="mb-0 text-secondary" id="modalSinopsis"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-4 mt-5">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} CineData Bioskop &mdash; Temukan Informasi Film Bioskop Terlengkap &amp; Terbaru!
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.btn-detail').on('click', function () {
                const btn = $(this);
                $('#modalJudul').text(btn.data('judul'));
                $('#modalIdFilm').text(btn.data('id'));
                $('#modalGenre').text(btn.data('genre'));
                $('#modalSutradara').text(btn.data('sutradara'));
                $('#modalTahun').text(btn.data('tahun'));
                $('#modalSinopsis').text(btn.data('sinopsis'));

                const gambar = btn.data('gambar');
                if (gambar) {
                    $('#modalGambar').attr('src', gambar).removeClass('d-none');
                    $('#modalNoGambar').addClass('d-none');
                } else {
                    $('#modalGambar').addClass('d-none');
                    $('#modalNoGambar').removeClass('d-none');
                }
            });
        });
    </script>
</body>
</html>
