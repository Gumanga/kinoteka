@extends('layouts.app')
@section('content')
<main class="container section">
<h1>{{ auth()->user()->name }}</h1>
<nav class="tabs">@foreach(['favorites'=>'Избранное','ratings'=>'Мои оценки','reviews'=>'Мои отзывы'] as $key=>$name)
<a class="pill" href="?tab={{ $key }}">{{ $name }}</a>
@endforeach
<a class="pill" href="/profile">Профиль</a>
@if(auth()->user()->is_admin)<a class="pill" href="/admin">Админка</a>@endif
<form method="post" action="/logout">@csrf<button class="pill">Выйти</button></form></nav>
@php($tab=request('tab','favorites'))
@if($tab==='favorites')
<div class="grid">
@forelse(auth()->user()->favorites()->with('genres')->get() as $movie)
<x-movie-card :movie="$movie"/>
@empty <p>Пока нет избранных фильмов.</p> @endforelse
</div>
@else
@forelse(($tab==='reviews'?auth()->user()->reviews():auth()->user()->ratings())->whereHas('movie')->with('movie')->latest('updated_at')->get() as $row)
<article class="stack"><a href="{{ route('movies.show',$row->movie->slug) }}">{{ $row->movie->title }} ↗</a>
@if($tab==='reviews')<strong>{{ $row->title }} · {{ $row->label }}</strong><p>{{ $row->body }}</p>
@else ★ {{ $row->score }} / 10 @endif</article>
@empty <p>Здесь пока пусто. Выберите фильм в каталоге.</p> @endforelse
@endif
</main>
@endsection
