<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Maintext;
use App\Models\Movie;
use App\Models\User;
use App\Support\StaticMovies;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Demo data is local only');
        }
        $admin = User::firstOrCreate(['email' => 'admin@kinoteka.test'], ['name' => 'Администратор', 'password' => 'CinemaDemo!2026']);
        if ($admin->wasRecentlyCreated) {
            $admin->is_admin = true;
            $admin->save();
        }
        foreach (range(1, 10) as $i) {
            $users[] = User::firstOrCreate(['email' => "user$i@kinoteka.test"], ['name' => "Зритель $i", 'password' => 'ViewerDemo!2026']);
        }
        $names = ['fantastika' => 'фантастика', 'drama' => 'драма', 'komediya' => 'комедия', 'triller' => 'триллер', 'boevik' => 'боевик', 'fentezi' => 'фэнтези', 'anime' => 'аниме', 'kriminal' => 'криминал'];
        foreach ($names as $slug => $name) {
            Genre::firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
        foreach (StaticMovies::all() as $data) {
            $genreNames = $data['genres'];
            unset($data['genres']);
            $data['poster'] = 'images/posters/'.$data['slug'].'.svg';
            $movie = Movie::updateOrCreate(['slug' => $data['slug']], $data);
            $movie->genres()->sync(Genre::whereIn('name', $genreNames)->pluck('id'));
        }
        $needed = max(0, 30 - Movie::count());
        Movie::factory()->count($needed)->create()->each(function (Movie $movie): void {
            $movie->genres()->sync(Genre::inRandomOrder()->limit(2)->pluck('id'));
        });
        foreach (Movie::all() as $film) {
            foreach ($users as $i => $user) {
                $film->ratings()->firstOrCreate(['user_id' => $user->id], ['score' => max(1, min(10, round($film->rating_avg) + ($i % 3) - 1))]);
            }
            $film->refreshRating();
        }
        $movie = Movie::whereSlug('interstellar')->firstOrFail();
        foreach (['approved', 'pending'] as $index => $status) {
            $review = $movie->reviews()->firstOrCreate(['user_id' => $users[8 + $index]->id], ['title' => ['Семья и время', 'Музыка и космос'][$index], 'body' => ['Особенно запомнилась сцена с сообщениями детей. В ней понятнее всего ощущается цена путешествия.', 'Музыка помогает почувствовать масштаб космоса даже в тихих сценах.'][$index]]);
            if ($review->wasRecentlyCreated) {
                $review->status = $status;
                $review->save();
            }
        }
        foreach ([
            'about' => ['О проекте', '<p>КиноТека — учебная веб-библиотека фильмов.</p>'],
            'contacts' => ['Контакты', '<p>Свяжитесь с командой проекта через репозиторий GitHub.</p>'],
            'rules' => ['Правила', '<p>Оставляйте уважительные и содержательные отзывы.</p>'],
        ] as $url => [$title, $body]) {
            Maintext::updateOrCreate(['url' => $url], ['title' => $title, 'body' => $body]);
        }
    }
}
