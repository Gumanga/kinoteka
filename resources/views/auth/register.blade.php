@extends('layouts.app')
@section('content')
<main class="container section"><form class="stack" method="post" action="/register">@csrf<h1>Регистрация</h1>
<label>Имя<input required type="text" name="name" value="{{ old('name',request('name')) }}"></label>
<label>Email<input required type="email" name="email" value="{{ old('email',request('email')) }}"></label>
<label>Пароль<input required type="password" name="password" ></label>
<label>Повторите пароль<input required type="password" name="password_confirmation" ></label>
<button>Продолжить</button></form></main>
@endsection
