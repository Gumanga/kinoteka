<?php

namespace Tests\Feature;

use App\Filament\Resources\MovieResource\Pages\ManageMovies;
use App\Filament\Resources\ReviewResource\Pages\ManageReviews;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_profile_and_logout()
    {
        $this->post('/register', ['name' => 'Киноман', 'email' => 'v@example.org', 'password' => 'NewViewer123', 'password_confirmation' => 'NewViewer123'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->patch('/profile', ['name' => 'Анна', 'email' => 'anna@example.org'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['name' => 'Анна']);
        $this->put('/password', ['current_password' => 'NewViewer123', 'password' => 'NewViewer456', 'password_confirmation' => 'NewViewer456'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NewViewer456', User::first()->password));
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_recovery()
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class, function ($notice) use ($user) {
            $this->get('/reset-password/'.$notice->token)->assertOk();
            $this->post('/reset-password', ['email' => $user->email, 'token' => $notice->token, 'password' => 'Updated123', 'password_confirmation' => 'Updated123'])->assertRedirect('/login');

            return Hash::check('Updated123', $user->fresh()->password);
        });
    }

    public function test_no_privilege_escalation()
    {
        $this->postJson('/api/register', ['name' => 'User', 'email' => 'user@example.com', 'password' => 'password1', 'password_confirmation' => 'password1', 'is_admin' => true])->assertCreated()->assertJsonMissingPath('user.password');
        $this->assertFalse((bool) User::first()->is_admin);
    }

    public function test_rate_limit()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', ['email' => 'user@example.com', 'password' => 'wrong'])->assertUnauthorized();
        }
        $this->postJson('/api/login', [])->assertTooManyRequests();
    }

    public function test_blocked_user_cannot_login()
    {
        $user = User::factory()->create(['is_blocked' => true]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertForbidden();
    }

    public function test_moderation()
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $r = Movie::factory()->create()->reviews()->create(['user_id' => User::factory()->create()->id, 'title' => 'Премьера', 'body' => str_repeat('a', 20)]);
        Livewire::test(ManageReviews::class)->callTableAction('approved', $r);
        $this->assertSame('approved', $r->fresh()->status);
        Livewire::test(ManageReviews::class)->callTableAction('rejected', $r);
        $this->assertSame('rejected', $r->fresh()->status);
    }

    public function test_movie_creation_in_panel()
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $data = Movie::factory()->make()->only('title', 'slug', 'year', 'country', 'director', 'description', 'duration_min');
        Storage::fake('public');
        $data['upload'] = UploadedFile::fake()->image('poster.jpg', 200, 300);
        Livewire::test(ManageMovies::class)->callAction('create', data: $data)->assertHasNoActionErrors();
        $this->assertDatabaseHas('movies', ['slug' => $data['slug']]);
        $this->assertStringStartsWith('storage/posters/', Movie::first()->poster);
        Storage::disk('public')->assertExists(Movie::first()->upload);
    }

    public function test_poster_validation()
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $movie = Movie::factory()->create();
        $this->putJson('/api/movies/'.$movie->slug, ['poster' => 'images/posters/interstellar.svg'])->assertOk();
        $this->putJson('/api/movies/'.$movie->slug, ['poster' => 'images/../../bad.png'])->assertUnprocessable();
    }

    public function test_guest_does_not_see_pending_review()
    {
        $user = User::factory()->create();
        $film = Movie::factory()->create();
        $this->actingAs($user)->post('/movies/'.$film->slug.'/reviews', ['body' => 'Кратко', 'title' => 'Хорошо'])->assertSessionHasErrors('body');
        $this->post('/movies/'.$film->slug.'/reviews', ['body' => 'Достаточно длинный текст отзыва', 'title' => '<script>test()</script>'])->assertRedirect();
        $this->get('/movies/'.$film->slug)->assertSee('На модерации')->assertDontSee('<script>test()</script>', false);
        $this->post('/logout');
        $this->get('/movies/'.$film->slug)->assertDontSee('Достаточно длинный');
    }

    public function test_catalog_with_two_hundred_movies()
    {
        Movie::factory()->count(200)->create();
        $start = microtime(true);
        $this->get('/movies')->assertOk()->assertSee('Найдено фильмов: 200');
        $this->assertLessThan(1.0, microtime(true) - $start);
    }

    public function test_api_validation()
    {
        $this->getJson('/api/movies?sort=bad')->assertUnprocessable()->assertJsonValidationErrors('sort');
        $this->getJson('/api/movies?year=1')->assertUnprocessable();
        $this->postJson('/api/register', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'name', 'password']);
    }
}
