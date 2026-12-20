<?php

use App\Models\Genre;
use App\Models\Maintext;
use App\Models\Movie;
use App\Models\User;
use App\Support\StaticMovies;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('kinoteka:catalog', function () {
    DB::transaction(function () {
        if (Movie::withTrashed()->exists() || Maintext::exists() || Genre::exists()) {
            return;
        }

        foreach (StaticMovies::all() as $film) {
            $ids = [];
            foreach ($film['genres'] as $name) {
                $ids[] = Genre::firstOrCreate(['name' => $name], ['slug' => Str::slug($name, '-', 'ru')])->id;
            }
            unset($film['genres'], $film['rating_avg'], $film['rating_count']);
            $film['poster'] = 'images/posters/'.$film['slug'].'.svg';
            Movie::create($film)->genres()->sync($ids);
        }
        foreach ([
            'about' => ['О проекте', 'КиноТека помогает найти фильмы, собрать избранное и поделиться впечатлениями.'],
            'contacts' => ['Контакты', 'Напишите редакции через форму ниже. Укажите адрес для ответа.'],
            'rules' => ['Правила', 'Обсуждайте фильмы уважительно. Предупреждайте о спойлерах. Отзывы проходят модерацию.'],
        ] as $url => [$title, $body]) {
            Maintext::create(compact('url', 'title', 'body'));
        }
    });
})->purpose('Initialize an empty catalog without demo accounts');

Artisan::command('kinoteka:admin {email}', function () {
    $email = Str::lower($this->argument('email'));
    $password = $this->secret('Пароль нового администратора (12–72 символа)');
    $validator = Validator::make(compact('email', 'password'), [
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|string|min:12|max:72',
    ]);
    if ($validator->fails() || $password !== $this->secret('Повторите пароль')) {
        $this->error('Проверьте адрес, его уникальность и пароли.');

        return 1;
    }
    $admin = new User(['name' => 'Администратор', 'email' => $email, 'password' => $password]);
    $admin->is_admin = true;
    $admin->save();
    $this->info('Администратор создан.');
})->purpose('Create a new administrator without exposing the password in shell history');

Artisan::command('kinoteka:bootstrap-admin', function () {
    if (User::exists()) {
        return;
    }
    $email = getenv('INITIAL_ADMIN_EMAIL');
    $hash = getenv('INITIAL_ADMIN_HASH');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || password_get_info($hash ?: '')['algoName'] !== 'bcrypt') {
        $this->error('Invalid bootstrap settings.');

        return 1;
    }
    $admin = new User(['name' => 'Администратор', 'email' => $email, 'password' => $hash]);
    $admin->is_admin = true;
    $admin->save();
})->purpose('Initialize the first account only on a new installation');
