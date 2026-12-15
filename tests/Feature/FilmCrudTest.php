<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FilmCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@bioskop.test',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_public_homepage_loads_without_login(): void
    {
        Film::create([
            'id_film' => 'FLM001',
            'judul' => 'Interstellar',
            'genre' => 'Sci-Fi',
            'sutradara' => 'Christopher Nolan',
            'tahun_rilis' => 2014,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Interstellar');
        $response->assertSee('Christopher Nolan');
    }

    public function test_admin_routes_require_authentication(): void
    {
        $response = $this->get('/admin/films');
        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $this->createAdminUser();

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/films');
        $this->assertAuthenticated();
    }

    public function test_film_store_validation_fails_when_required_fields_empty(): void
    {
        $user = $this->createAdminUser();

        $response = $this->actingAs($user)->post('/admin/films', []);

        $response->assertSessionHasErrors([
            'id_film',
            'gambar',
            'judul',
            'genre',
            'sutradara',
            'tahun_rilis',
        ]);
    }

    public function test_authenticated_user_can_create_read_update_delete_film(): void
    {
        Storage::fake('public');
        $user = $this->createAdminUser();

        // Create
        $file = UploadedFile::fake()->image('poster.jpg');
        $createResponse = $this->actingAs($user)->post('/admin/films', [
            'id_film' => 'FLM099',
            'gambar' => $file,
            'judul' => 'Inception',
            'genre' => 'Sci-Fi',
            'sutradara' => 'Christopher Nolan',
            'tahun_rilis' => 2010,
            'sinopsis' => 'Pencuri mimpi.',
        ]);

        $createResponse->assertRedirect('/admin/films');
        $this->assertDatabaseHas('films', ['id_film' => 'FLM099', 'judul' => 'Inception']);

        $film = Film::where('id_film', 'FLM099')->firstOrFail();

        // Read (show)
        $showResponse = $this->actingAs($user)->get("/admin/films/{$film->id}");
        $showResponse->assertStatus(200)->assertSee('Inception');

        // Update
        $updateResponse = $this->actingAs($user)->put("/admin/films/{$film->id}", [
            'id_film' => 'FLM099',
            'judul' => 'Inception (Updated)',
            'genre' => 'Action',
            'sutradara' => 'Christopher Nolan',
            'tahun_rilis' => 2010,
        ]);

        $updateResponse->assertRedirect('/admin/films');
        $this->assertDatabaseHas('films', ['id' => $film->id, 'judul' => 'Inception (Updated)']);

        // Delete
        $deleteResponse = $this->actingAs($user)->delete("/admin/films/{$film->id}");
        $deleteResponse->assertRedirect('/admin/films');
        $this->assertDatabaseMissing('films', ['id' => $film->id]);
    }

    public function test_authenticated_user_can_export_pdf(): void
    {
        $user = $this->createAdminUser();

        Film::create([
            'id_film' => 'FLM001',
            'judul' => 'Interstellar',
            'genre' => 'Sci-Fi',
            'sutradara' => 'Christopher Nolan',
            'tahun_rilis' => 2014,
        ]);

        $response = $this->actingAs($user)->get('/admin/films/export-pdf');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }
}
