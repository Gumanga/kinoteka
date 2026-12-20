@extends('layouts.app')
@section('title','API-клиент · КиноТека')
@section('content')
@vite(['resources/css/app.css','resources/js/app.js'])
<main class="container section mx-auto" id="client">
<h1>Каталог через API</h1>
<form class="stack" id="credentials">
<label>Email<input name="email" type="email" autocomplete="username" required></label>
<label>Пароль<input name="password" type="password" autocomplete="current-password" required></label>
<button>Войти через API</button>
</form>
<div class="tabs"><button class="pill" id="catalog">Все фильмы</button><button class="pill" id="saved">Избранное</button><button class="pill" id="exit">Выйти из API</button></div>
<p role="status" id="message"></p>
<div class="grid" id="films"></div>
<div class="tabs"><button class="pill" id="prev">← Назад</button><button class="pill" id="next">Далее →</button></div>
</main>
@endsection
