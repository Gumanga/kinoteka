@extends('layouts.app')
@section('content')
<main class="container section">
<form class="stack" method="post" action="/profile">@csrf @method('PATCH')
<h2>Профиль</h2>
<label>Имя<input name="name" required value="{{ old('name',$user->name) }}"></label>
<label>Email<input name="email" type="email" required value="{{ old('email',$user->email) }}"></label>
<button>Сохранить</button></form>
<form class="stack" method="post" action="/password">@csrf @method('PUT')
<h2>Смена пароля</h2>
@foreach($errors->updatePassword->all() as $error)<p>{{ $error }}</p>@endforeach
<label>Текущий пароль<input name="current_password" required type="password"></label>
<label>Новый пароль<input name="password" required type="password" minlength="8"></label>
<label>Повторите пароль<input name="password_confirmation" required type="password"></label>
<button>Сменить пароль</button></form></main>
@endsection
