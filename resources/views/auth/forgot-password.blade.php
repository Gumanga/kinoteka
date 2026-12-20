@extends('layouts.app')
@section('content')
<main class="container section"><form class="stack" method="post" action="/forgot-password">@csrf<h1>Восстановление пароля</h1>
<label>Email<input required type="email" name="email" value="{{ old('email',request('email')) }}"></label>
<button>Получить ссылку</button></form></main>
@endsection
