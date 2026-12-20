@extends('layouts.app')
@section('content')
<main class="container section"><form class="stack" method="post" action="/confirm-password">@csrf<h1>Подтвердите пароль</h1>
<label>Пароль<input required type="password" name="password" ></label>
<button>Продолжить</button></form></main>
@endsection
