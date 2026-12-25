@props(['position' => 'sidebar'])

@php
  $ads = \App\Models\Advertisement::active()
    ->where('position', $position)
    ->latest()
    ->take(8)
    ->get();

  $sampleAds = [
    ['type' => 'Savdo va xizmatlar', 'title' => 'Mahalliy biznesingizni taniting', 'body' => 'Sirdaryo aholisi sizning xizmatingizni ko‘rsin. Reklama joyi uchun biz bilan bog‘laning.', 'symbol' => '✦', 'theme' => 'market'],
    ['type' => 'Ta’lim', 'title' => 'Yangi bilim, yangi imkoniyat', 'body' => 'Kurslar va o‘quv markazlari uchun qulay reklama maydoni.', 'symbol' => 'A+', 'theme' => 'learn'],
    ['type' => 'Kafe va restoranlar', 'title' => 'Mazali taklifingizni ulashing', 'body' => 'Kafe, restoran va yetkazib berish xizmatlari uchun e’lon.', 'symbol' => '☕', 'theme' => 'food'],
    ['type' => 'Texnologiya', 'title' => 'Texnikangizni ko‘proq mijozga ko‘rsating', 'body' => 'Gadjetlar, maishiy texnika va raqamli xizmatlar uchun reklama.', 'symbol' => '⌁', 'theme' => 'tech'],
    ['type' => 'Sayohat va turizm', 'title' => 'Yangi manzillar sari', 'body' => 'Sayohat, mehmonxona va dam olish maskanlari uchun e’lon.', 'symbol' => '↗', 'theme' => 'travel'],
  ];
  $sampleAdsToShow = $ads->count() < 2 ? $sampleAds : [];
  $slideCount = $ads->count() + count($sampleAdsToShow);
  $slideIndex = 0;
@endphp

<section class="ad-slideshow ad-slideshow--{{ $position }}" data-ad-slideshow aria-label="Reklama slayd-shousi">
  <div class="ad-slideshow__slides" aria-live="polite">
    @foreach($ads as $ad)
      <article class="ad-slide ad-slide--real {{ $slideIndex === 0 ? 'is-active' : '' }}" data-ad-slide aria-hidden="{{ $slideIndex++ === 0 ? 'false' : 'true' }}">
        @if($ad->url)
          <a class="ad-slide__link" href="{{ route('ad.click', $ad) }}" target="_blank" rel="noopener noreferrer">
        @else
          <div class="ad-slide__link">
        @endif
          @if($ad->image_url)
            <img class="ad-slide__photo" src="{{ $ad->image_url }}" alt="{{ $ad->title }}">
          @else
            <div class="ad-slide__art ad-slide__art--real"><span>📣</span></div>
          @endif
          <div class="ad-slide__copy">
            <span class="ad-slide__eyebrow">E’LON · {{ $ad->title }}</span>
            @if($ad->body)<p>{{ \Illuminate\Support\Str::limit($ad->body, 115) }}</p>@endif
            @if($ad->url)<span class="ad-slide__cta">Batafsil ko‘rish <span aria-hidden="true">→</span></span>@endif
          </div>
        @if($ad->url)</a>@else</div>@endif
      </article>
    @endforeach
    @foreach($sampleAdsToShow as $sample)
        <article class="ad-slide ad-slide--sample ad-slide--{{ $sample['theme'] }} {{ $slideIndex === 0 ? 'is-active' : '' }}" data-ad-slide aria-hidden="{{ $slideIndex++ === 0 ? 'false' : 'true' }}">
          <a class="ad-slide__link" href="{{ route('contact') }}">
            <div class="ad-slide__art"><span>{{ $sample['symbol'] }}</span><small>{{ $sample['type'] }}</small></div>
            <div class="ad-slide__copy">
              <span class="ad-slide__eyebrow">NAMUNAVIY REKLAMA · {{ $sample['type'] }}</span>
              <h3>{{ $sample['title'] }}</h3>
              <p>{{ $sample['body'] }}</p>
              <span class="ad-slide__cta">Reklama joyini band qiling <span aria-hidden="true">→</span></span>
            </div>
          </a>
        </article>
    @endforeach
  </div>

  @if($slideCount > 1)
    <div class="ad-slideshow__controls" aria-label="Reklama slaydlarini boshqarish">
      <button class="ad-slideshow__arrow" type="button" data-ad-prev aria-label="Oldingi reklama">‹</button>
      <div class="ad-slideshow__dots">
        @for($i = 0; $i < $slideCount; $i++)
          <button class="ad-slideshow__dot {{ $i === 0 ? 'is-active' : '' }}" type="button" data-ad-dot="{{ $i }}" aria-label="{{ $i + 1 }}-reklamaga o‘tish" aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
        @endfor
      </div>
      <button class="ad-slideshow__arrow" type="button" data-ad-next aria-label="Keyingi reklama">›</button>
    </div>
  @endif
</section>
