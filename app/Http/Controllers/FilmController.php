<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FilmController extends Controller
{
    /**
     * Halaman depan (Beranda publik) tanpa login.
     */
    public function publicIndex(): View
    {
        $films = Film::latest()->take(4)->get();
        $totalFilms = Film::count();
        $genres = Film::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        return view('public.index', compact('films', 'totalFilms', 'genres'));
    }

    /**
     * Halaman Katalog Film khusus (publik) dengan pencarian & filter genre.
     */
    public function katalog(Request $request): View
    {
        $query = Film::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('sutradara', 'like', "%{$search}%")
                    ->orWhere('id_film', 'like', "%{$search}%");
            });
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->string('genre'));
        }

        $films = $query->latest()->get();
        $genres = Film::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        return view('public.katalog', compact('films', 'genres'));
    }

    /**
     * Halaman daftar data film (Admin Backend dengan DataTables).
     */
    public function index(): View
    {
        $films = Film::latest()->get();

        return view('admin.films.index', compact('films'));
    }

    /**
     * Tampilkan form tambah data film.
     */
    public function create(): View
    {
        return view('admin.films.create');
    }

    /**
     * Simpan data film baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_film' => ['required', 'string', 'max:20', 'unique:films,id_film'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'sutradara' => ['required', 'string', 'max:255'],
            'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 5)],
            'sinopsis' => ['nullable', 'string'],
        ], [
            'id_film.required' => 'ID Film wajib diisi.',
            'id_film.unique' => 'ID Film sudah terdaftar.',
            'gambar.required' => 'Gambar poster film wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            'judul.required' => 'Judul film wajib diisi.',
            'genre.required' => 'Genre film wajib diisi.',
            'sutradara.required' => 'Nama sutradara wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer' => 'Tahun rilis harus berupa angka.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = $file->hashName();
            $file->move(public_path('images/films'), $filename);
            $validated['gambar'] = 'films/' . $filename;
        }

        Film::create($validated);

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail data film.
     */
    public function show(Film $film): View
    {
        return view('admin.films.show', compact('film'));
    }

    /**
     * Tampilkan form edit data film.
     */
    public function edit(Film $film): View
    {
        return view('admin.films.edit', compact('film'));
    }

    /**
     * Perbarui data film di database.
     */
    public function update(Request $request, Film $film): RedirectResponse
    {
        $validated = $request->validate([
            'id_film' => ['required', 'string', 'max:20', Rule::unique('films', 'id_film')->ignore($film->id)],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'sutradara' => ['required', 'string', 'max:255'],
            'tahun_rilis' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 5)],
            'sinopsis' => ['nullable', 'string'],
        ], [
            'id_film.required' => 'ID Film wajib diisi.',
            'id_film.unique' => 'ID Film sudah digunakan oleh film lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            'judul.required' => 'Judul film wajib diisi.',
            'genre.required' => 'Genre film wajib diisi.',
            'sutradara.required' => 'Nama sutradara wajib diisi.',
            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer' => 'Tahun rilis harus berupa angka.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($film->gambar && file_exists(public_path('images/' . $film->gambar))) {
                @unlink(public_path('images/' . $film->gambar));
            }
            $file = $request->file('gambar');
            $filename = $file->hashName();
            $file->move(public_path('images/films'), $filename);
            $validated['gambar'] = 'films/' . $filename;
        } else {
            unset($validated['gambar']);
        }

        $film->update($validated);

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil diperbarui.');
    }

    /**
     * Hapus data film dari database.
     */
    public function destroy(Film $film): RedirectResponse
    {
        if ($film->gambar && file_exists(public_path('images/' . $film->gambar))) {
            @unlink(public_path('images/' . $film->gambar));
        }

        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil dihapus.');
    }

    /**
     * Export laporan data film ke PDF.
     */
    public function exportPdf(): Response
    {
        $films = Film::orderBy('id_film')->get();
        $pdf = Pdf::loadView('admin.films.pdf', compact('films'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-film-bioskop.pdf');
    }
}
