@extends('layouts.frontLayout')

@section('content')
    <section class="news" style="padding: 30px 0;">
      <div class="container">
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:15px; margin-bottom:24px;">
          <div>
            <h1 class="news__title" style="margin:0;">⚽ Sport tadbirlari va natijalari</h1>
            <p style="color:#6b7280; font-size:14px; margin-top:4px;">Sirdaryo viloyati va respublika miqyosidagi musobaqalar jadvali</p>
          </div>
          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('sport.index') }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ !request('status') ? '#2563eb' : '#f3f4f6' }}; color: {{ !request('status') ? '#fff' : '#374151' }};">Barchasi</a>
            <a href="{{ route('sport.index', ['status' => 'live']) }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ request('status') === 'live' ? '#dc2626' : '#f3f4f6' }}; color: {{ request('status') === 'live' ? '#fff' : '#374151' }};">● Jonli</a>
            <a href="{{ route('sport.index', ['status' => 'scheduled']) }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ request('status') === 'scheduled' ? '#2563eb' : '#f3f4f6' }}; color: {{ request('status') === 'scheduled' ? '#fff' : '#374151' }};">Rejalashtirilgan</a>
            <a href="{{ route('sport.index', ['status' => 'finished']) }}" style="padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none; background: {{ request('status') === 'finished' ? '#059669' : '#f3f4f6' }}; color: {{ request('status') === 'finished' ? '#fff' : '#374151' }};">Yakunlangan</a>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:18px; margin-bottom:35px;">
          @forelse($events as $event)
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12px;">
                <span style="font-weight:700; color:#2563eb;">{{ $event->sport_type }} — {{ $event->league }}</span>
                @if($event->status === 'live')
                  <span style="background:#fee2e2; color:#dc2626; padding:3px 9px; border-radius:999px; font-weight:700;">● Jonli</span>
                @elseif($event->status === 'finished')
                  <span style="background:#d1fae5; color:#059669; padding:3px 9px; border-radius:999px; font-weight:600;">Yakunlandi</span>
                @else
                  <span style="background:#fef3c7; color:#d97706; padding:3px 9px; border-radius:999px; font-weight:600;">Kutilmoqda</span>
                @endif
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; font-size:16px; font-weight:700; color:#111827; margin:14px 0;">
                <span>{{ $event->team_home }}</span>
                <span style="background:#f3f4f6; padding:5px 12px; border-radius:8px; font-family:monospace;">
                  @if(!is_null($event->score_home) && !is_null($event->score_away))
                    {{ $event->score_home }} : {{ $event->score_away }}
                  @else
                    vs
                  @endif
                </span>
                <span>{{ $event->team_away }}</span>
              </div>

              @if($event->description)
                <p style="font-size:13px; color:#4b5563; margin-bottom:12px;">{{ $event->description }}</p>
              @endif

              <div style="font-size:12px; color:#6b7280; display:flex; justify-content:space-between; border-top:1px solid #f3f4f6; padding-top:10px;">
                <span>📅 {{ $event->event_date->format('d.m.Y H:i') }}</span>
                @if($event->location)
                  <span>📍 {{ $event->location }}</span>
                @endif
              </div>
            </div>
          @empty
            <div style="grid-column: 1 / -1; background:#fff; padding:30px; text-align:center; border-radius:12px; border:1px solid #e5e7eb; color:#6b7280;">
              Ushbu bo‘limda sport tadbirlari topilmadi.
            </div>
          @endforelse
        </div>

        <div style="margin-bottom:35px;">
          {{ $events->links() }}
        </div>

        @if($sportPosts->isNotEmpty())
          <h2 class="news__title" style="margin-bottom:16px;">Sport yangiliklari</h2>
          <ul class="news__list basic-flex">
            @foreach($sportPosts as $post)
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
                    <span class="news__date basic-flex">{{ $post->created_at->format('H:i / d.m.Y') }}</span>
                  </div>
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>
@endsection
