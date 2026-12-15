<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@bioskop.test',
                'password' => Hash::make('admin123'),
            ]
        );

        $films = [
            [
                'id_film' => 'FLM001',
                'judul' => 'Interstellar',
                'genre' => 'Sci-Fi',
                'sutradara' => 'Christopher Nolan',
                'tahun_rilis' => 2014,
                'sinopsis' => 'Tim penjelajah luar angkasa melakukan perjalanan melalui lubang cacing untuk mencari planet baru bagi kelangsungan hidup umat manusia.',
                'gambar' => 'films/flm001.jpg',
            ],
            [
                'id_film' => 'FLM003',
                'judul' => 'Laskar Pelangi',
                'genre' => 'Drama',
                'sutradara' => 'Riri Riza',
                'tahun_rilis' => 2008,
                'sinopsis' => 'Kisah inspiratif sepuluh anak di Belitung yang berjuang mengejar mimpi di tengah keterbatasan ekonomi dan fasilitas sekolah.',
                'gambar' => 'films/flm003.jpg',
            ],
            [
                'id_film' => 'FLM004',
                'judul' => 'Spider-Man: Brand New Day',
                'genre' => 'Action',
                'sutradara' => 'Destin Daniel Cretton',
                'tahun_rilis' => 2026,
                'sinopsis' => 'Peter Parker memulai babak baru kehidupannya sebagai Spider-Man di New York setelah identitasnya terlupakan.',
                'gambar' => 'films/flm004.jpg',
            ],
            [
                'id_film' => 'FLM006',
                'judul' => 'Dune: Part Two',
                'genre' => 'Sci-Fi',
                'sutradara' => 'Denis Villeneuve',
                'tahun_rilis' => 2024,
                'sinopsis' => 'Paul Atreides bersatu dengan suku Fremen untuk membalas dendam dan menentukan masa depan galaksi.',
                'gambar' => 'films/flm006.jpg',
            ],
            [
                'id_film' => 'FLM007',
                'judul' => 'Pengabdi Setan 2: Communion',
                'genre' => 'Horor',
                'sutradara' => 'Joko Anwar',
                'tahun_rilis' => 2022,
                'sinopsis' => 'Keluarga Suwono pindah ke rumah susun demi keamanan, namun teror masa lalu kembali menghantui.',
                'gambar' => 'films/flm007.jpg',
            ],
            [
                'id_film' => 'FLM008',
                'judul' => 'Agak Laen',
                'genre' => 'Komedi',
                'sutradara' => 'Muhadkly Acho',
                'tahun_rilis' => 2024,
                'sinopsis' => 'Empat sekawan pengelola rumah hantu pasar malam harus menghadapi kekacauan tak terduga.',
                'gambar' => 'films/flm008.jpg',
            ],
            [
                'id_film' => 'FLM009',
                'judul' => 'Jumbo',
                'genre' => 'Animasi',
                'sutradara' => 'Ryan Adriandhy',
                'tahun_rilis' => 2025,
                'sinopsis' => 'Petualangan hangat Don dan sahabatnya dalam menghadapi perundungan serta mengejar impian.',
                'gambar' => 'films/flm009.jpg',
            ],
            [
                'id_film' => 'FLM012',
                'judul' => 'KKN di Desa Penari',
                'genre' => 'Horor',
                'sutradara' => 'Awi Suryadi',
                'tahun_rilis' => 2022,
                'sinopsis' => 'Enam mahasiswa KKN mengalami teror mistis di sebuah desa terpencil di Jawa Timur.',
                'gambar' => 'films/flm012.jpg',
            ],
            [
                'id_film' => 'FLM014',
                'judul' => 'Inside Out 2',
                'genre' => 'Animasi',
                'sutradara' => 'Kelsey Mann',
                'tahun_rilis' => 2024,
                'sinopsis' => 'Riley memasuki masa remaja dan markas emosinya kedatangan emosi baru seperti Anxiety.',
                'gambar' => 'films/flm014.jpg',
            ],
            [
                'id_film' => 'FLM015',
                'judul' => 'John Wick: Chapter 4',
                'genre' => 'Action',
                'sutradara' => 'Chad Stahelski',
                'tahun_rilis' => 2023,
                'sinopsis' => 'John Wick menemukan jalan untuk mengalahkan High Table demi kebebasannya.',
                'gambar' => 'films/flm015.jpg',
            ],
            [
                'id_film' => 'FLM016',
                'judul' => 'Oppenheimer',
                'genre' => 'Drama',
                'sutradara' => 'Christopher Nolan',
                'tahun_rilis' => 2023,
                'sinopsis' => 'Kisah J. Robert Oppenheimer dalam memimpin proyek Manhattan.',
                'gambar' => 'films/flm016.jpg',
            ],
            [
                'id_film' => 'FLM019',
                'judul' => 'Kung Fu Panda 4',
                'genre' => 'Animasi',
                'sutradara' => 'Mike Mitchell',
                'tahun_rilis' => 2024,
                'sinopsis' => 'Po harus mencari penerus Dragon Warrior sambil menghadapi penjahat baru The Chameleon.',
                'gambar' => 'films/flm019.jpg',
            ],
            [
                'id_film' => 'FLM020',
                'judul' => 'The Batman',
                'genre' => 'Action',
                'sutradara' => 'Matt Reeves',
                'tahun_rilis' => 2022,
                'sinopsis' => 'Bruce Wayne menyelidiki serangkaian pembunuhan misterius yang dilakukan oleh Riddler di Gotham.',
                'gambar' => 'films/flm020.jpg',
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(['id_film' => $film['id_film']], $film);
        }
    }
}
