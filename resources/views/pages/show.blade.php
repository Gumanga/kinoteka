@extends('layouts.app')
@section('title', $page->title.' — КиноТека')
@section('content')
<main class="section"><div class="container"><h1 class="page-title">{{ $page->title }}</h1><article class="page-body">{!! Str::sanitizeHtml($page->body) !!}</article>
@if($page->url==='contacts')
<form class="stack" method="post" action="/feedback">@csrf<h2>Обратная связь</h2>
<label>Email<input name="email" type="email" required></label><label>Сообщение<textarea name="message" minlength="5" maxlength="3000" required></textarea></label><button>Отправить</button></form>
@endif</div></main>
@endsection
