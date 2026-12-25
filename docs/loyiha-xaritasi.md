## 1. Muhit
- PHP version: PHP 8.4.28 (cli)
- Laravel version: Laravel Framework 12.70.0
- DB_CONNECTION: mysql
- DB_DATABASE: sirdaryo

## 2. Auth
- Is Laravel Breeze installed?: yes
- Every file and line that uses route('dashboard') or routeIs('dashboard'):
  - app/Http/Controllers/Auth/AuthenticatedSessionController.php:31
  - app/Http/Controllers/Auth/ConfirmablePasswordController.php:38
  - app/Http/Controllers/Auth/EmailVerificationNotificationController.php:17
  - app/Http/Controllers/Auth/EmailVerificationPromptController.php:18
  - app/Http/Controllers/Auth/RegisteredUserController.php:49
  - app/Http/Controllers/Auth/VerifyEmailController.php:18
  - app/Http/Controllers/Auth/VerifyEmailController.php:25
  - resources/views/layouts/navigation.blade.php:8
  - resources/views/layouts/navigation.blade.php:16
  - resources/views/layouts/navigation.blade.php:81

## 3. Frontend (sayt)
- Front layout file path: resources/views/layouts/frontLayout.blade.php
  - @yield names: @yield('content') (108-qator)
- Front controller name: App\Http\Controllers\PostController
  - Methods:
    - index(): View
    - list(Request $request): View
    - show(Post $post): View
- Are asset paths using asset() or relative paths? List bad ones:
  - Barcha asosiy statik fayllar asset() orqali chaqirilgan.
  - Noto'g'ri (bad) yozilgan yo'llar:
    - resources/views/layouts/frontLayout.blade.php:8: `<link rel="preconnect" href="./">` (nisbiy va noto'g'ri href)

## 4. Admin panel
- Admin HTML template folder inside public/: SHABLON TOPILMADI
- Admin layout file path: yo'q (Breeze x-app-layout komponenti ishlatilmoqda)
- Admin sidebar file path: yo'q
- Admin dashboard view path: resources/views/dashboard.blade.php
- Admin route group in routes/web.php:
```php
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', PostController::class);
});
```
- Admin controllers in app/Http/Controllers/Admin:
  - app/Http/Controllers/Admin/PostController.php

## 5. Baza
- Every file in database/migrations with its table name and columns:
  - database/migrations/0001_01_01_000000_create_users_table.php:
    - users: id (bigint unsigned, auto_increment, pk), name (string), email (string, unique), email_verified_at (timestamp, nullable), password (string), remember_token (string, nullable), created_at (timestamp), updated_at (timestamp)
    - password_reset_tokens: email (string, pk), token (string), created_at (timestamp, nullable)
    - sessions: id (string, pk), user_id (bigint unsigned, nullable, index), ip_address (string(45), nullable), user_agent (text, nullable), payload (longtext), last_activity (integer, index)
  - database/migrations/0001_01_01_000001_create_cache_table.php:
    - cache: key (string, pk), value (mediumtext), expiration (integer, index)
    - cache_locks: key (string, pk), owner (string), expiration (integer, index)
  - database/migrations/0001_01_01_000002_create_jobs_table.php:
    - jobs: id (bigint unsigned, auto_increment, pk), queue (string, index), payload (longtext), attempts (tinyint unsigned), reserved_at (integer unsigned, nullable), available_at (integer unsigned), created_at (integer unsigned)
    - job_batches: id (string, pk), name (string), total_jobs (integer), pending_jobs (integer), failed_jobs (integer), failed_job_ids (longtext), options (mediumtext, nullable), cancelled_at (integer, nullable), created_at (integer), finished_at (integer, nullable)
    - failed_jobs: id (bigint unsigned, auto_increment, pk), uuid (string, unique), connection (text), queue (text), payload (longtext), exception (longtext), failed_at (timestamp, current_timestamp)
  - database/migrations/2026_10_30_041952_create_posts_table.php:
    - posts: id (bigint unsigned, auto_increment, pk), title (string), body (text), image (string, nullable), published_at (timestamp, nullable), created_at (timestamp), updated_at (timestamp)
- Every model in app/Models:
  - app/Models/User.php
  - app/Models/Post.php

## 6. Muammolar
- Noto'g'ri HTML teglar:
  - resources/views/layouts/frontLayout.blade.php:70 da `<h4>PLACEHOLDER FOR ADVERTISEMENT</h1>` (`<h4>` ochilib, `</h1>` bilan yopilgan).
  - resources/views/contact.blade.php: 32, 36, 44, 48-qatorlarda `<span card__item-title>` yozilgan (`class="card__item-title"` o'rniga bare atribut).
- Imlodagi va matndagi xatolar (typos):
  - resources/views/layouts/frontLayout.blade.php:26 da `alt="SIRTDARYOLIKLAR24"` (ortiqcha 'T' harfi bor).
  - resources/views/layouts/frontLayout.blade.php:113 da `alt="SIRDARYOLIKLAR@$"` (noto'g'ri '@$' belgisi).
  - resources/views/layouts/frontLayout.blade.php:16, 45, 116 da "Подписатся" (yumshatish belgisiz, to'g'risi: "Подписаться").
  - resources/views/layouts/frontLayout.blade.php:64 da "Включит  уведомления!" ("Включить" o'rniga "Включит").
  - resources/views/contact.blade.php:33 da email havolasi `href="mailto:info@namanganliklar24.uz"`, matni esa `info@sirdaryoliklar24.uz` (Namangan shablonidan qolib ketgan).
  - resources/views/index.blade.php:192 da "Установите мобильное приложение NAMANGANLIKLAR24 и все новости в вашем кармане!" (Namangan shablonidan qolib ketgan).
- Fayl nomlaridagi bo'shliq va maxsus belgilar:
  - public/img/3 sirdaryo.qayta.svg (fayl nomida bo'shliq va ikkita nuqta mavjud).
  - public/img/yangi sirdaryo3.svg (fayl nomida bo'shliq mavjud).
- Ishlamaydigan yo'llar va funksiyalar:
  - resources/views/layouts/frontLayout.blade.php:8 da `<link rel="preconnect" href="./">` noto'g'ri nisbiy preconnect yo'li.
  - resources/views/layouts/frontLayout.blade.php menyusidagi "Узбекистана", "Мир", "Экономика", "Политика", "Общество", "Технологии", "Спорт" bo'limlari `href="#"` qilib qoldirilgan, marshrutlar mavjud emas.
  - resources/views/contact.blade.php aloqa shakli (form) `method="GET"`, action yo'q, xabar yuborish yoki fayl yuklash uchun backend controller/route belgilanmagan, captcha matni esa statik ("4 k 7 Z a").
- Bo'sh fayllar:
  - resources/views/welcome.blade.php fayli bo'sh (0 bayt).
- Loyiha kod uslubiga (7-qism) nomutanosibliklar:
  - Admin sahifalari (resources/views/admin/posts/*.blade.php va resources/views/dashboard.blade.php) loyiha qoidalaridagi `@extends('<admin layout>')`, `@section('title')`, `<div class="main-content"><section class="section">` tuzilishida emas, balki Breeze komponenti `<x-app-layout>` asosida yaratilgan.
  - public/ papkasi ichida alohida Admin HTML shabloni mavjud emas (SHABLON TOPILMADI).
  - Admin posts resursida show sahifasi (resources/views/admin/posts/show.blade.php) mavjud, holbuki qoidalarda faqat index|create|edit ko'rsatilgan.

## 7. Kod uslubi (do not change, these are the project rules)
- Admin views: @extends('<admin layout>'), @section('title'), @section('content'), content wrapped in <div class="main-content"><section class="section">
- Admin routes: inside Route::prefix('admin')->middleware(['auth'])->name('admin.')->group()
- Admin controllers: in App\Http\Controllers\Admin, resource controllers (-r), validation with $request->validate() inside the controller, no FormRequest, no Service classes
- Views for admin pages: resources/views/admin/<entity>/index|create|edit.blade.php
- All file paths in Blade use asset() and route()
