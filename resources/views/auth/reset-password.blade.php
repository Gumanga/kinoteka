@extends('layouts.app')
@section('content')
<main class="container section"><form class="stack" method="post" action="/reset-password">@csrf<h1>Новый пароль</h1>
<input type="hidden" name="token" value="{{ $request->route("token") }}"><label>Email<input required type="email" name="email" value="{{ old('email',request('email')) }}"></label>
<label>Пароль<input required type="password" name="password" ></label>
<label>Повторите пароль<input required type="password" name="password_confirmation" ></label>
<button>Продолжить</button></form></main>
@endsection
