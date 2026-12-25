<?php

use App\Http\Controllers\Admin\AdvertisementController as AdminAdvertisementController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SportEventController as AdminSportEventController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Api\SiteSummaryController;
use App\Http\Controllers\Advertiser\AdvertisementController as AdvertiserAdvertisementController;
use App\Http\Controllers\PostController as FrontPostController;
use App\Http\Controllers\ProfileController;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Message;
use App\Models\Post;
use App\Models\SportEvent;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Frontend sahifalari
Route::get('/api/site-summary', SiteSummaryController::class)->name('api.site-summary');
Route::get('/', [FrontPostController::class, 'index'])->name('home');
Route::get('/yangiliklar', [FrontPostController::class, 'list'])->name('news.index');
Route::get('/yangiliklar/{post:slug}', [FrontPostController::class, 'show'])->name('news.show');
Route::get('/sport', [FrontPostController::class, 'sport'])->name('sport.index');
Route::get('/ad/{advertisement}', [FrontPostController::class, 'adClick'])->name('ad.click');

Route::get('/aloqa', [FrontPostController::class, 'contact'])->name('contact');
Route::post('/aloqa', [FrontPostController::class, 'contactStore'])->name('contact.store');

Route::middleware('auth')->prefix('mening-reklamalarim')->name('advertiser.ads.')->group(function () {
    Route::get('/', [AdvertiserAdvertisementController::class, 'index'])->name('index');
    Route::get('/create', [AdvertiserAdvertisementController::class, 'create'])->name('create');
    Route::post('/', [AdvertiserAdvertisementController::class, 'store'])->name('store');
});

// Breeze dashboard
Route::get('/dashboard', function () {
    if (!auth()->user()->isAdmin()) {
        return redirect()->route('advertiser.ads.index');
    }
    $postsCount = Post::count();
    $categoriesCount = Category::count();
    $tagsCount = Tag::count();
    $unreadMessagesCount = Message::where('read', false)->count();
    $adsCount = Advertisement::count();
    $sportsCount = SportEvent::count();
    $usersCount = User::count();
    $recentPosts = Post::with('category')->orderBy('created_at', 'desc')->take(5)->get();

    return view('dashboard', compact(
        'postsCount',
        'categoriesCount',
        'tagsCount',
        'unreadMessagesCount',
        'adsCount',
        'sportsCount',
        'usersCount',
        'recentPosts'
    ));
})->middleware('auth')->name('dashboard');

// Profil yo'llari
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin panel yo'llari (Section 7 qoidalari bo'yicha)
Route::prefix('admin')->middleware(['auth', 'verified', 'admin'])->name('admin.')->group(function () {
    Route::resource('posts', AdminPostController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('tags', AdminTagController::class);
    Route::resource('advertisements', AdminAdvertisementController::class);
    Route::resource('sports', AdminSportEventController::class);
    Route::resource('messages', AdminMessageController::class)->only(['index', 'show', 'destroy']);
});

require __DIR__.'/auth.php';

// Kategoriya bo'yicha to'g'ridan-to'g'ri URL (masalan: /jahon, /ozbekiston)
Route::get('/{category:slug}', [FrontPostController::class, 'category'])->name('category.show');
