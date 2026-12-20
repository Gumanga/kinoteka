<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_catalog_is_safe_on_restart(): void
    {
        $this->artisan('kinoteka:catalog')->assertSuccessful();
        $this->assertDatabaseCount('movies', 12);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('maintexts', 3);
        $movie = Movie::first();
        $movie->update(['title' => 'Изменено']);
        $this->artisan('kinoteka:catalog')->assertSuccessful();
        $this->assertSame('Изменено', $movie->fresh()->title);
        $this->assertSame(0, $movie->fresh()->rating_count);
        $this->get('/movies/interstellar')->assertOk();
    }

    public function test_admin_is_created_with_hashed_password(): void
    {
        $this->artisan('kinoteka:admin admin@example.org')
            ->expectsQuestion('Пароль нового администратора (12–72 символа)', 'example-password')
            ->expectsQuestion('Повторите пароль', 'example-password')
            ->assertSuccessful();
        $admin = User::sole();
        $this->assertTrue((bool) $admin->is_admin);
        $this->assertTrue(Hash::check('example-password', $admin->password));
    }
}
