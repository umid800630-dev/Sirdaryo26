@extends('layouts.frontLayout')

@section('content')
    <section class="news">
      <div class="container">

        <!-- Kategoriya va Teg filtrlari -->
        <div style="margin: 20px 0; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
          <a href="{{ route('news.index') }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ !request('category') && !request('tag') ? '#2563eb' : '#f3f4f6' }}; color: {{ !request('category') && !request('tag') ? '#ffffff' : '#374151' }};">
            Barchasi
          </a>
          @foreach($categories as $cat)
            @php
              $isActiveCat = (isset($currentCategory) && $currentCategory->id === $cat->id) || request('category') == $cat->slug;
            @endphp
            <a href="{{ $cat->slug === 'sport' ? route('sport.index') : route('category.show', $cat->slug) }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ $isActiveCat ? '#2563eb' : '#f3f4f6' }}; color: {{ $isActiveCat ? '#ffffff' : '#374151' }};">
              {{ $cat->name }} ({{ $cat->posts_count }})
            </a>
          @endforeach
        </div>

        <div class="news__wrapper basic-flex">
          <div class="column-news">
            <h2 class="news__title">
              @if(isset($currentCategory))
                {{ $currentCategory->name }} yangiliklari
              @elseif(request('category'))
                Kategoriya bo'yicha yangiliklar
              @elseif(request('tag'))
                #{{ request('tag') }} tegi bo'yicha yangiliklar
              @elseif(request('search'))
                "{{ request('search') }}" qidiruvi natijalari
              @else
                Barcha so'nggi yangiliklar
              @endif
            </h2>

            <ul class="news__list basic-flex">
              @forelse($posts as $post)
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
              <li class="news__item">
                <p style="padding:20px;">
                  @if(request('search'))
                    "<strong>{{ request('search') }}</strong>" bo'yicha hech narsa topilmadi.
                  @else
                    Ushbu bo'limda hali yangiliklar yo'q.
                  @endif
                </p>
              </li>
              @endforelse
            </ul>

            {{-- PAGINATION --}}
            <div style="margin-top:25px;">
              {{ $posts->links() }}
            </div>
          </div>

          {{-- MASHHUR YANGILIKLAR SIDEBAR --}}
          <div class="popular-news">
            <!-- Teglar bloki -->
            @if(isset($tags) && $tags->isNotEmpty())
            <div style="background:#fff; border-radius:10px; padding:18px; margin-bottom:20px; border:1px solid #e5e7eb;">
              <h4 style="font-size:15px; font-weight:700; margin-bottom:12px; color:#111827;">Ommabop teglar</h4>
              <div style="display:flex; flex-wrap:wrap; gap:6px;">
                @foreach($tags as $t)
                  <a href="{{ route('news.index', ['tag' => $t->slug]) }}" style="font-size:12px; padding:4px 10px; background:#f3f4f6; color:#4b5563; border-radius:15px; text-decoration:none;">
                    #{{ $t->name }}
                  </a>
                @endforeach
              </div>
            </div>
            @endif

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
@endsection
