<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIRDARYO 24 - So'nggi yangiliklar</title>
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body data-site-summary-url="{{ route('api.site-summary') }}">
  <div class="menu-mask"></div>
  <main>
    <header class="main-header">
      <div class="container">
        <div class="basic-flex header__top">
          <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('img/SIRDARYOLOGO.svg') }}" alt="SIRDARYO24">
          </a>
          <div class="currencies basic-flex">
            <div class="currency"><span>$</span><span>12850.0 </span></div>
            <div class="currency"><span>P</span><span>135.50</span></div>
            <div class="currency"><span>E</span><span>13920.0 </span></div>
          </div>
          <div class="header__actions basic-flex">
            <form method="GET" action="{{ route('news.index') }}" class="search-form basic-flex">
              <input type="search" name="search" value="{{ request('search') }}" placeholder="Qidirish..." class="search-input">
              <button type="submit" class="btn search-btn"></button>
            </form>
            <div class="telegram-join basic-flex">
              <a href="https://t.me" target="_blank"><img src="{{ asset('img/tg.png') }}" alt="Telegram">Obuna bo‘lish</a>
            </div>
            @auth
              <div class="basic-flex" style="margin-left: 10px;">
                <a href="{{ route('dashboard') }}" class="btn" style="background:#2563eb;color:#fff;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:bold;text-decoration:none;">{{ auth()->user()->isAdmin() ? 'Admin panel' : 'Reklamalarim' }}</a>
              </div>
            @else
              <div class="basic-flex" style="margin-left: 10px;">
                <a href="{{ route('login') }}" class="btn" style="background:#e5e7eb;color:#374151;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:bold;text-decoration:none;">Kirish</a>
              </div>
            @endauth
          </div>
        </div>
        <button type="button" class="btn btn-menu"><span class="hamburger"></span></button>
        <nav class="navbar">
          <div class="currencies-responsive basic-flex">
            <div class="currency"><span>$</span><span>12850.0 </span></div>
            <div class="currency"><span>P</span><span>135.50</span></div>
            <div class="currency"><span>E</span><span>13920.0 </span></div>
          </div>
          <ul class="navbar__menu basic-flex" data-api-navigation>
            <li class="menu__item"><a href="{{ route('home') }}">Bosh sahifa</a></li>
            <li class="menu__item"><a href="{{ route('news.index') }}">Barcha yangiliklar</a></li>
            @foreach(\App\Models\Category::all() as $navCat)
              <li class="menu__item {{ (request()->is($navCat->slug) || request('category') === $navCat->slug) ? 'menu__item--active' : '' }}">
                <a href="{{ $navCat->slug === 'sport' ? route('sport.index') : route('category.show', $navCat->slug) }}">
                  {{ $navCat->name }}
                </a>
              </li>
            @endforeach
            <li class="menu__item {{ request()->routeIs('contact') ? 'menu__item--active' : '' }}"><a href="{{ route('contact') }}">Aloqa</a></li>
          </ul>
        </nav>
        <x-ad-slideshow position="header" />
      </div>
    </header>

    <div class="container">
      <div class="covid-block basic-flex">
      	<div class="covid-block__title basic-flex">
      	  <div class="covid-title__img"></div>
      	  <a href="{{ route('news.index') }}" class="covid-title__text">Sirdaryo yangiliklari va kundalik xabarlar</a>
      	</div>
      	<div class="covid-block__stats basic-flex">
      	  <div class="stats__item basic-flex">
      	    <div class="stats__img"></div>
      	    <div class="stats-text-box">
      	      <h4>Jami yangiliklar</h4>
      	      <p data-api-stat="posts">{{ \App\Models\Post::count() }}</p>
      	    </div>
      	  </div>
      	  <div class="stats__item basic-flex">
      	    <div class="stats__img"></div>
      	    <div class="stats-text-box">
      	      <h4>Kategoriyalar</h4>
      	      <p data-api-stat="categories">{{ \App\Models\Category::count() }}</p>
      	    </div>
      	  </div>
      	  <div class="stats__item basic-flex">
      	    <div class="stats__img"></div>
      	    <div class="stats-text-box">
      	      <h4>Teglar</h4>
      	      <p data-api-stat="tags">{{ \App\Models\Tag::count() }}</p>
      	    </div>
      	  </div>
      	</div>
      </div>
    </div>

@yield('content')

  <footer class="footer">
    <div class="container">
      <div class="footer__top basic-flex">
        <a href="{{ route('home') }}" class="footer_logo"><img src="{{ asset('img/SIRDARYOLOGO.svg') }}" alt="SIRDARYO24" style="height:45px;"></a>
        <div class="join-telegram-wrapper basic-flex">
          <p>Telegram kanalimizga obuna bo‘ling va so‘nggi yangiliklardan birinchi bo‘lib xabardor bo‘ling:</p>
          <a href="https://t.me" target="_blank" class="join-telegram">Obuna bo‘lish</a>
        </div>
      </div>
      <div class="footer__bottom">
        <div class="about-site">
          <h4>Sayt haqida</h4>
          <p>«SIRDARYO24.UZ» veb-saytida eʼlon qilingan materiallardan nusxa ko‘chirish va tarqatish faqat tahririyat ruxsati bilan amalga oshiriladi.</p>
        </div>
        <ul class="footer-menu">
          <li class="footer-menu__item"><a href="{{ route('home') }}" class="footer-menu__link">Bosh sahifa</a></li>
          <li class="footer-menu__item"><a href="{{ route('news.index') }}" class="footer-menu__link">Barcha yangiliklar</a></li>
          <li class="footer-menu__item"><a href="{{ route('contact') }}" class="footer-menu__link">Biz bilan bog‘lanish</a></li>
        </ul>
        <ul class="footer-menu">
          @foreach(\App\Models\Category::take(4)->get() as $fCat)
            <li class="footer-menu__item"><a href="{{ route('news.index', ['category' => $fCat->slug]) }}" class="footer-menu__link">{{ $fCat->name }}</a></li>
          @endforeach
        </ul>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
