@extends('layouts.frontLayout')

@section('content')
    <section class="article">
      <div class="container">
        <div class="news__wrapper basic-flex">

          {{-- MAQOLA MATNI --}}
          <div class="article__wrapper">
            @if($post->category)
              <div style="margin-bottom:12px;">
                <a href="{{ route('news.index', ['category' => $post->category->slug]) }}" style="font-size:12px; background:#eff6ff; color:#2563eb; padding:4px 10px; border-radius:6px; font-weight:700; text-decoration:none;">
                  {{ $post->category->name }}
                </a>
              </div>
            @endif

            <h2 class="article__title">{{ $post->title }}</h2>
            <div style="display:flex; gap:16px; align-items:center; margin-bottom:18px; font-size:13px; color:#6b7280;">
              <span>🗓 {{ $post->created_at->format('H:i / d.m.Y') }}</span>
              <span>👁 {{ number_format($post->views) }} marta o'qildi</span>
            </div>

            @if($post->image_url)
              <img src="{{ $post->image_url }}" alt="{{ $post->title }}" style="max-height:480px; width:100%; object-fit:cover; border-radius:12px; margin-bottom:20px;">
            @endif

            <div class="article-body" style="font-size:16px; line-height:1.75; color:#374151;">
              {!! nl2br(e($post->body)) !!}
            </div>

            {{-- HASHTAGS --}}
            @if($post->tags->isNotEmpty())
            <div class="hashtags basic-flex" style="margin-top:24px;">
              @foreach($post->tags as $t)
                <a href="{{ route('news.index', ['tag' => $t->slug]) }}">#{{ $t->name }}</a>
              @endforeach
            </div>
            @endif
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

          {{-- BOG'LIQ YANGILIKLAR --}}
          @if($relatedPosts->isNotEmpty())
          <div class="related-news">
            <h3 class="related-news__title">Mavzu bo'yicha yangiliklar</h3>
            <div class="related-posts basic-flex">
              @foreach($relatedPosts as $related)
              <div class="posts__item">
                <a href="{{ route('news.show', $related) }}">
                  @if($related->image_url)
                    <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="posts__img">
                  @else
                    <img src="{{ asset('img/top' . (($loop->index % 3) + 1) . '.png') }}" alt="{{ $related->title }}" class="posts__img">
                  @endif
                  <h2 class="posts__title">{{ Str::limit($related->title, 70) }}</h2>
                  <span class="posts__date">{{ $related->created_at->format('H:i / d.m.Y') }}</span>
                </a>
              </div>
              @endforeach
            </div>
          </div>
          @endif

        </div>
      </div>
    </section>
@endsection
