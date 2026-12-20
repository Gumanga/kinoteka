<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'КиноТека')</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="header"><div class="container header__inner">
    <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.svg') }}" alt="" class="logo__icon"><span>Кино<b>Тека</b></span></a>
    <nav class="nav"><a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'nav__link--active' : '' }}">Главная</a><a href="{{ route('movies.index') }}" class="nav__link {{ request()->routeIs('movies.*') ? 'nav__link--active' : '' }}">Каталог</a>@auth <a class="nav__link" href="/dashboard">{{ auth()->user()->name }}</a> @else <a class="nav__link" href="/login">Войти</a><a class="nav__link" href="/register">Регистрация</a> @endauth
<button class="pill" id="theme" aria-label="Сменить тему">◐ Тема</button></nav>
</div></header>
<script>const applyTheme=()=>document.documentElement.classList.toggle('light',localStorage.theme==='light');applyTheme();document.querySelector('#theme').onclick=()=>{localStorage.theme=localStorage.theme==='light'?'dark':'light';applyTheme()}</script>
@if(session('notice')||session('status'))<p class="container">{{ session('notice')??session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="container" role="alert">{{ $error }}</p>@endforeach
@yield('content')
<footer class="footer"><div class="container footer__inner">
    <span>© {{ date('Y') }} КиноТека · учебный проект курса «Серверные технологии»</span>
    <nav class="footer__nav"><a href="/client">API-клиент</a><a href="/api/documentation">Swagger</a><a href="{{ route('pages.show', 'about') }}">О проекте</a><a href="{{ route('pages.show', 'contacts') }}">Контакты</a><a href="{{ route('pages.show', 'rules') }}">Правила</a></nav>
</div></footer>
</body></html>
