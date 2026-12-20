<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_web(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        foreach (['register', 'login', 'forgot-password', 'page/contacts', 'admin/login'] as $path) {
            $this->get('/'.$path)->assertOk();
        }
        $this->post('/feedback', ['email' => 'abc@example.org', 'message' => 'Проверка формы'])->assertRedirect();
        $this->assertDatabaseCount('feedback', 1);
        $this->get('/join/interstellar')->assertRedirect('/login');
        $this->post('/login', ['email' => 'user1@kinoteka.test', 'password' => 'ViewerDemo!2026'])->assertRedirect('/movies/interstellar');
        foreach (['dashboard', 'profile', 'movies', 'movies/interstellar', 'dashboard?tab=reviews', 'dashboard?tab=ratings'] as $path) {
            $this->get('/'.$path)->assertOk();
        }
        $this->get('/admin')->assertForbidden();
    }

    public function test_admin(): void
    {
        $this->actingAs(User::whereIsAdmin(true)->first());
        foreach (['', '/movies', '/genres', '/reviews', '/users', '/maintexts', '/feedback'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_api(): void
    {
        $url = '/api/movies/interstellar';
        $this->getJson('/api/profile')->assertUnauthorized();
        $this->getJson('/api/movies')->assertOk()->assertJsonCount(12, 'data')->assertJsonMissingPath('data.0.my');
        $token = $this->postJson('/api/login', ['email' => 'user1@kinoteka.test', 'password' => 'ViewerDemo!2026'])->assertOk()->json('token');
        $this->withToken($token);
        $this->getJson('/api/profile')->assertOk()->assertJsonMissingPath('data.password');
        $this->postJson('/api/pages', [])->assertForbidden();
        $this->putJson($url.'/rating', ['score' => 11])->assertUnprocessable();
        $this->putJson($url.'/rating', ['score' => 8])->assertOk();
        $this->putJson($url.'/rating', ['score' => 10])->assertOk();
        $this->postJson($url.'/favorite')->assertCreated();
        $this->getJson('/api/favorites')->assertJsonPath('data.0.my.score', 10)->assertJsonPath('data.0.my.is_favorite', true)->assertJsonPath('data.0.rating.count', 10);
        $this->deleteJson($url.'/favorite')->assertNoContent();
        $this->deleteJson($url.'/rating')->assertNoContent();
        $this->getJson($url)->assertJsonPath('data.rating.count', 9);
        $body = ['title' => 'Премьера', 'body' => 'Удивительное путешествие в космос.'];
        $id = $this->postJson($url.'/reviews', $body)->assertCreated()->assertJsonPath('data.status', 'pending')->json('data.id');
        $this->postJson($url.'/reviews', $body)->assertConflict();
        $this->getJson($url.'/reviews')->assertJsonCount(1, 'data')->assertJsonMissing(['id' => $id, 'title' => 'Премьера']);
        Review::whereKey($id)->update(['status' => 'approved']);
        $this->getJson($url.'/reviews')->assertJsonCount(2, 'data')->assertJsonFragment(['title' => 'Премьера']);
        $this->putJson('/api/reviews/'.$id, $body)->assertJsonPath('data.status', 'pending');
        $this->deleteJson('/api/reviews/'.$id)->assertNoContent();
        $this->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_ownership_and_block(): void
    {
        $user = User::first();
        $review = Movie::first()->reviews()->create(['title' => 'Test', 'body' => str_repeat('a', 30), 'user_id' => $user->id]);
        $other = User::where('id', '!=', $user->id)->first();
        $this->actingAs($other)->deleteJson('/api/reviews/'.$review->id)->assertForbidden();
        $other->is_blocked = true;
        $other->save();
        $this->getJson('/api/profile')->assertForbidden();
    }

    public function test_admin_api(): void
    {
        $this->actingAs(User::whereIsAdmin(true)->first());
        $movie = ['title' => 'Новый фильм', 'year' => 2020, 'slug' => 'new-film', 'duration_min' => 100, 'country' => 'RU', 'director' => 'Иван', 'description' => 'История', 'genre_ids' => [1]];
        $this->postJson('/api/movies', $movie)->assertCreated();
        $this->putJson('/api/movies/new-film', ['year' => 2021])->assertOk()->assertJsonPath('data.year', 2021);
        $this->deleteJson('/api/movies/new-film')->assertNoContent();
        $this->getJson('/api/movies/new-film')->assertNotFound();
        $id = $this->postJson('/api/pages', ['title' => 'Test', 'url' => 'test', 'body' => 'Content'])->assertCreated()->json('data.id');
        $this->putJson('/api/pages/'.$id, ['title' => 'New'])->assertOk();
        $this->deleteJson('/api/pages/'.$id)->assertNoContent();
    }
}
