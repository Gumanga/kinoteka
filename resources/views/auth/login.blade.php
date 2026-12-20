@extends('layouts.app')
@section('content')
<main class="container section"><form class="stack" method="post" action="/login">@csrf<h1>Вход</h1>
<label>Email<input required type="email" name="email" value="{{ old('email',request('email')) }}"></label>
<label>Пароль<input required type="password" name="password" ></label>
<button>Продолжить</button><a href="/forgot-password">Забыли пароль?</a></form></main>
@endsection
