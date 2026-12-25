@extends('layouts.frontLayout')

@section('content')

    {{-- ===== TOP / HERO YANGILIKLAR ===== --}}
    <section class="posts">
      <div class="container">
        <ul class="posts__list basic-flex">
          @forelse($topPosts as $post)
          <li class="posts__item">
            <a href="{{ route('news.show', $post) }}">
              @if($post->image_url)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="posts__img">
              @else
                <img src="{{ asset('img/top' . (($loop->index % 6) + 1) . '.png') }}" alt="{{ $post->title }}" class="posts__img">
              @endif
              <h2 class="posts__title">{{ $post->title }}</h2>
              <span class="posts__date">{{ $post->created_at->format('H:i / d.m.Y') }}</span>
            </a>
          </li>
          @empty
          <li class="posts__item">
            <p>Yangiliklar topilmadi.</p>
          </li>
          @endforelse
        </ul>
      </div>
    </section>

    <div class="container">
      <div class="notification basic-flex">
        <div class="notification__text basic-flex">
          <h3>Yangiliklarni birinchi bo'lib bilmoqchimisiz? Bildirishnomalarni yoqing!</h3>
        </div>
        <button type="button" class="notification__button btn">
          Bildirishnomani yoqish!
        </button>
      </div>
    </div>

    {{-- ===== SO'NGGI & MASHHUR YANGILIKLAR ===== --}}
    <section class="news">
      <div class="container">
        <div class="news__wrapper basic-flex">
          <div class="column-news">
            <h2 class="news__title">So'nggi yangiliklar</h2>
            <ul class="news__list basic-flex">
              @forelse($latestPosts as $post)
              <li class="news__item">
                <a href="{{ route('news.show', $post) }}" class="basic-flex news__link">
                  <div class="news-image-wrapper">
                    @if($post->image_url)
                      <img src="{{ $post->image_url }}" alt="{{ $post->title }}">
                    @else
                      <img src="{{ asset('img/bottom' . (($loop->index % 3) + 1) . '.png') }}" alt="{{ $post->title }}">
                    @endif
                  </div>
                  <div class="news-box basic-flex">
                    <h4 class="news__title">{{ $post->title }}</h4>
                    <p class="news__description">{{ Str::limit(strip_tags($post->body), 130) }}</p>
                    <div style="display:flex; justify-content:space-between; width:100%; align-items:center; margin-top:8px;">
                      <span class="news__date basic-flex">{{ $post->created_at->format('H:i / d.m.Y') }}</span>
                      @if($post->category)
                        <span style="font-size:12px; background:#eff6ff; color:#2563eb; padding:2px 8px; border-radius:4px; font-weight:600;">
                          {{ $post->category->name }}
                        </span>
                      @endif
                    </div>
                  </div>
                </a>
              </li>
              @empty
              <li class="news__item"><p>Yangiliklar mavjud emas.</p></li>
              @endforelse
            </ul>
            <a href="{{ route('news.index') }}" class="btn load-more-btn">Barcha yangiliklar</a>
          </div>

          {{-- MASHHUR YANGILIKLAR SIDEBAR --}}
          <div class="popular-news">
            <div class="popular-news-wrapper">
              <h4 class="popular-news__title">Eng ko'p o'qilgan</h4>
              <ul class="popular-news__list">
                @foreach($popularPosts as $pop)
                <li class="popular-news__item">
                  <a href="{{ route('news.show', $pop) }}">
                    <p class="popular-news__description">{{ Str::limit($pop->title, 80) }}</p>
                    <span class="popular-news__date">👁 {{ number_format($pop->views) }} • {{ $pop->created_at->format('H:i / d.m.Y') }}</span>
                  </a>
                </li>
                @endforeach
              </ul>
            </div>
            <x-ad-slideshow position="sidebar" />
          </div>
        </div>
      </div>
    </section>

    {{-- ===== SPORT NATIJALARI VA JADVALI ===== --}}
    @if(isset($sportEvents) && $sportEvents->isNotEmpty())
    <section style="padding: 25px 0 40px;">
      <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
          <h2 class="news__title" style="margin:0;">⚽ Sport tadbirlari va natijalari</h2>
          <a href="{{ route('sport.index') }}" style="font-size:14px; color:#2563eb; font-weight:600; text-decoration:none;">Barchasini ko‘rish →</a>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:16px;">
          @foreach($sportEvents as $event)
            <div style="background:#ffffff; border:1px solid #e5e7eb; border-radius:10px; padding:16px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12px;">
                <span style="font-weight:700; color:#2563eb;">{{ $event->sport_type }} • {{ $event->league }}</span>
                @if($event->status === 'live')
                  <span style="background:#fee2e2; color:#dc2626; padding:2px 8px; border-radius:999px; font-weight:700;">● Jonli</span>
                @elseif($event->status === 'finished')
                  <span style="background:#d1fae5; color:#059669; padding:2px 8px; border-radius:999px; font-weight:600;">Yakunlandi</span>
                @else
                  <span style="background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:999px; font-weight:600;">Kutilmoqda</span>
                @endif
              </div>
              <div style="display:flex; justify-content:space-between; align-items:center; font-size:15px; font-weight:700; color:#111827; margin:12px 0;">
                <span>{{ $event->team_home }}</span>
                <span style="background:#f3f4f6; padding:4px 10px; border-radius:6px; font-family:monospace;">
                  @if(!is_null($event->score_home) && !is_null($event->score_away))
                    {{ $event->score_home }} : {{ $event->score_away }}
                  @else
                    vs
                  @endif
                </span>
                <span>{{ $event->team_away }}</span>
              </div>
              <div style="font-size:12px; color:#6b7280; display:flex; justify-content:space-between;">
                <span>📅 {{ $event->event_date->format('d.m.Y H:i') }}</span>
                @if($event->location)
                  <span>📍 {{ Str::limit($event->location, 22) }}</span>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    <div class="apps-block container basic-flex">
      <div class="apps-block__image"></div>
      <div class="apps-block__content">
        <h4>Har doim so'nggi yangiliklardan xabardor bo'ling!</h4>
        <p>SIRDARYO24 mobil ilovasini o'rnating va barcha yangiliklar qo'lingizda bo‘lsin!</p>
      </div>
      <div class="apps-block__links basic-flex">
        <div class="links__item">
          <a href="#"><img src="{{ asset('img/googleplay.png') }}" alt="googleplay"></a>
        </div>
        <div class="links__item">
          <a href="#"><img src="{{ asset('img/appstore.png') }}" alt="appstore"></a>
        </div>
      </div>
    </div>

@endsection
