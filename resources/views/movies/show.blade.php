@extends('layouts.app')
@section('title', $movie->title.' — КиноТека')
@section('content')
<main class="section"><div class="container"><a href="{{ route('movies.index') }}" class="back">← Назад в каталог</a>
<article class="movie"><img class="movie__poster" src="{{ asset($movie->poster ?: 'images/logo.svg') }}" alt="Постер: {{ $movie->title }}"><div class="movie__body">
<h1 class="movie__title">{{ $movie->title }}</h1><p class="movie__original">{{ $movie->original_title }}, {{ $movie->year }}</p>
<div class="movie__rating"><span class="movie__score">★ {{ number_format((float) $movie->rating_avg, 1) }}</span><span class="movie__votes">{{ $movie->rating_count }} оценок</span></div>
<dl class="movie__facts"><dt>Год</dt><dd>{{ $movie->year }}</dd><dt>Страна</dt><dd>{{ $movie->country }}</dd><dt>Режиссёр</dt><dd>{{ $movie->director }}</dd><dt>Длительность</dt><dd>{{ $movie->duration_min }} мин</dd><dt>Жанры</dt><dd>@foreach ($movie->genres as $genre)<span class="tag">{{ $genre->name }}</span>@endforeach</dd></dl>
<p class="movie__description">{{ $movie->description }}</p></div></article>
<section class="reviews">
<x-favorite :movie="$movie"/>
@auth
@php($me=auth()->user())
@php($score=$me->ratings()->whereMovieId($movie->id)->value('score'))
<form method="post" action="{{ url('movies/'.$movie->slug.'/rating') }}">@csrf @method('PUT')
<select class="select" aria-label="Оценка" name="score">@foreach(range(1,10) as $n)<option @selected($score==$n)>{{ $n }}</option>@endforeach</select>
<button class="pill">{{ $score?'Изменить оценку':'Оценить' }}</button></form>
@if($score)
<form method="post" action="{{ url('movies/'.$movie->slug.'/rating') }}">@csrf @method('DELETE')<button class="pill">Удалить оценку</button></form>
@endif
@php($mine=$movie->reviews()->whereUserId($me->id)->first())
<h2>Ваш отзыв {{ $mine?->label }}</h2>
<x-review-form :review="$mine" :movie="$movie"/>
@else
<a class="pill" href="{{ url('join/'.$movie->slug) }}">Оценить</a>
@endauth
<h2 class="section__title">Отзывы</h2>
@forelse($movie->reviews()->whereStatus('approved')->with('user')->latest()->get() as $item)
<article class="stack"><strong>{{ $item->title }}</strong><span>{{ $item->user->name }} · {{ $item->created_at->format('d.m.Y') }}</span><p>{{ $item->body }}</p></article>
@empty
<p class="reviews__empty">Отзывов пока нет.</p>
@endforelse
</section>

</div></main>
@endsection
