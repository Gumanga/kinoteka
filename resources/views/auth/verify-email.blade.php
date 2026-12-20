@extends('layouts.app')
@section('content')
<main class="container section"><form method="post" class="stack" action="/email/verification-notification">@csrf
<h1>Подтверждение почты</h1><p>Откройте ссылку из письма для подтверждения адреса.</p>
<button>Отправить ссылку ещё раз</button></form></main>
@endsection
