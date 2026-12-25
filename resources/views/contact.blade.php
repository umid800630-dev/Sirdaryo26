@extends('layouts.frontLayout')

@section('content')
    <section class="contact-details">
      <div class="container">

        @if(session('success'))
          <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:16px 20px; border-radius:10px; margin-bottom:24px; font-weight:600;">
            ✓ {{ session('success') }}
          </div>
        @endif

        <div class="contact-details__wrapper basic-flex">
          <div class="form__wrapper">
            <h3 class="form__wrapper-title">Bizga xabar qoldiring</h3>
            <form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data">
              @csrf

              <div class="form__top">
                <label>
                  <input type="text" name="name" value="{{ old('name') }}" placeholder="Ismingiz" required>
                  @error('name') <span style="color:#ef4444;font-size:12px;">{{ $message }}</span> @enderror
                </label>

                <label>
                  <input type="email" name="email" value="{{ old('email') }}" placeholder="Elektron pochta" required>
                  @error('email') <span style="color:#ef4444;font-size:12px;">{{ $message }}</span> @enderror
                </label>

                <label>
                  <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Telefon raqamingiz" required>
                  @error('phone') <span style="color:#ef4444;font-size:12px;">{{ $message }}</span> @enderror
                </label>

                <textarea name="message" class="contact-tetxarea" placeholder="Xabaringiz matni..." required>{{ old('message') }}</textarea>
                @error('message') <span style="color:#ef4444;font-size:12px;">{{ $message }}</span> @enderror
              </div>

              <div class="form__bottom">
                <input type="file" name="file" id="file" class="inputfile">
                <label for="file" class="basic-flex">Fayl biriktirish (ixtiyoriy)</label>

                <button type="submit" class="btn send-btn">Xabarni yuborish</button>
              </div>
            </form>
          </div>

          <div class="business__card">
            <h3 class="card__title">SIRDARYO24</h3>
            <div class="card__item basic-flex">
              <span class="card__item-title">Elektron pochta</span>
              <a class="email__link" href="mailto:info@sirdaryo24.uz">info@sirdaryo24.uz</a>
            </div>
            <div class="card__item basic-flex">
              <span class="card__item-title">Ijtimoiy tarmoqlar</span>
              <div class="card__social-items basic-flex">
                <a href="#" class="social__item"></a>
                <a href="#" class="social__item"></a>
                <a href="#" class="social__item"></a>
              </div>
            </div>
            <div class="card__item basic-flex">
              <span class="card__item-title">Telegram kanal</span>
              <a class="card-join-telegram basic-flex" href="https://t.me" target="_blank">Obuna bo‘lish</a>
            </div>
            <div class="card__item basic-flex">
              <span class="card__item-title">Mobil ilova</span>
              <div class="card__apps-wrapper basic-flex">
                <a href="#"><img src="{{ asset('img/googleplay-wh.png') }}" alt="GooglePlay"></a>
                <a href="#"><img src="{{ asset('img/appstore-white.png') }}" alt="AppStore"></a>
              </div>
            </div>      
          </div>
        </div>
      </div>
    </section>
@endsection
