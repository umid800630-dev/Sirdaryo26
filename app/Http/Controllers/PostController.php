<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Message;
use App\Models\Post;
use App\Models\SportEvent;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Bosh sahifa
     */
    public function index(): View
    {
        // Maxsus (special) yoki eng so'nggi 6 ta post (hero)
        $topPosts = Post::published()
                        ->with('category')
                        ->orderBy('special', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->get();

        // So'nggi yangiliklar (asosiy ro'yxat)
        $latestPosts = Post::published()
                           ->with('category')
                           ->orderBy('created_at', 'desc')
                           ->take(6)
                           ->get();

        // Eng mashhur yangiliklar (sidebar: views bo'yicha)
        $popularPosts = Post::published()
                            ->orderBy('views', 'desc')
                            ->take(5)
                            ->get();

        // Yon panel e'lonlari va so'nggi sport tadbirlari
        $sidebarAds = Advertisement::active()
                                   ->where('position', 'sidebar')
                                   ->latest()
                                   ->take(2)
                                   ->get();

        $sportEvents = SportEvent::orderByRaw("FIELD(status, 'live', 'scheduled', 'finished')")
                                 ->orderBy('event_date', 'desc')
                                 ->take(4)
                                 ->get();

        return view('index', compact('topPosts', 'latestPosts', 'popularPosts', 'sidebarAds', 'sportEvents'));
    }

    /**
     * Yangiliklar ro'yxati (kategoriya, teg va qidiruv bo'yicha)
     */
    public function list(Request $request): View
    {
        $query = Post::published()->with('category', 'tags');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_uz', 'like', "%{$search}%")
                  ->orWhere('title_ru', 'like', "%{$search}%")
                  ->orWhere('body_uz', 'like', "%{$search}%")
                  ->orWhere('body_ru', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($tagSlug = $request->input('tag')) {
            $query->whereHas('tags', function ($q) use ($tagSlug) {
                $q->where('slug', $tagSlug);
            });
        }

        $posts = $query->orderBy('created_at', 'desc')
                       ->paginate(9)
                       ->withQueryString();

        $popularPosts = Post::published()->orderBy('views', 'desc')->take(5)->get();
        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])->get();
        $tags = Tag::all();

        return view('list', compact('posts', 'popularPosts', 'categories', 'tags'));
    }

    /**
     * Yangilik batafsil sahifasi
     */
    public function show(Post $post): View
    {
        abort_if($post->status !== 'published', 404);

        // Ko'rishlar sonini oshirish
        $post->increment('views');
        $post->load('category', 'tags');

        // Shu kategoriyadagi boshqa yangiliklar
        $relatedPosts = Post::published()
                            ->where('category_id', $post->category_id)
                            ->where('id', '!=', $post->id)
                            ->orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();

        $popularPosts = Post::published()->orderBy('views', 'desc')->take(5)->get();
        $sidebarAds = Advertisement::active()->where('position', 'sidebar')->latest()->take(2)->get();

        return view('article', compact('post', 'relatedPosts', 'popularPosts', 'sidebarAds'));
    }

    /**
     * Alohida kategoriya sahifasi (masalan: /jahon, /ozbekiston)
     */
    public function category(Category $category): View|RedirectResponse
    {
        if ($category->slug === 'sport') {
            return redirect()->route('sport.index');
        }

        $posts = Post::published()
                     ->with('category', 'tags')
                     ->where('category_id', $category->id)
                     ->orderBy('created_at', 'desc')
                     ->paginate(9);

        $popularPosts = Post::published()->orderBy('views', 'desc')->take(5)->get();
        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])->get();
        $tags = Tag::all();

        return view('list', [
            'posts' => $posts,
            'popularPosts' => $popularPosts,
            'categories' => $categories,
            'tags' => $tags,
            'currentCategory' => $category,
        ]);
    }

    /**
     * Sport sahifasi
     */
    public function sport(Request $request): View
    {
        $eventsQuery = SportEvent::query();

        if ($status = $request->input('status')) {
            $eventsQuery->where('status', $status);
        }

        $events = $eventsQuery->orderByRaw("FIELD(status, 'live', 'scheduled', 'finished')")
                              ->orderBy('event_date', 'desc')
                              ->paginate(10)
                              ->withQueryString();

        $sportPosts = Post::published()
                          ->whereHas('category', fn ($q) => $q->where('slug', 'sport'))
                          ->orderBy('created_at', 'desc')
                          ->take(6)
                          ->get();

        return view('sport', compact('events', 'sportPosts'));
    }

    /**
     * E'lon klikini hisoblash va yo'naltirish
     */
    public function adClick(Advertisement $advertisement): RedirectResponse
    {
        $advertisement->increment('clicks');

        if ($advertisement->url) {
            return redirect()->away($advertisement->url);
        }

        return redirect()->route('home');
    }

    /**
     * Aloqa sahifasi
     */
    public function contact(): View
    {
        return view('contact');
    }

    /**
     * Aloqa xabarini saqlash
     */
    public function contactStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:50',
            'message' => 'required|string',
            'file'    => 'nullable|file|max:5120',
        ], [
            'name.required'    => 'Ismingizni kiritish shart.',
            'email.required'   => 'Email kiritish shart.',
            'phone.required'   => 'Telefon raqamini kiritish shart.',
            'message.required' => 'Xabar matnini kiritish shart.',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('messages', 'public');
        }

        Message::create($validated);

        return redirect()->route('contact')->with('success', 'Xabaringiz muvaffaqiyatli yuborildi! Tez orada siz bilan bog‘lanamiz.');
    }
}
