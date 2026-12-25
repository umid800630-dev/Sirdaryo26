<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Post::with('category', 'tags');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_uz', 'like', "%{$search}%")
                  ->orWhere('title_ru', 'like', "%{$search}%")
                  ->orWhere('body_uz', 'like', "%{$search}%")
                  ->orWhere('body_ru', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $posts = $query->orderBy('id', 'desc')
                       ->paginate(10)
                       ->withQueryString();

        $categories = Category::all();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title_uz'         => 'required|string|max:255',
            'title_ru'         => 'required|string|max:255',
            'body_uz'          => 'required|string',
            'body_ru'          => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'slug'             => 'nullable|string|max:255|unique:posts,slug',
            'special'          => 'nullable|boolean',
            'status'           => 'required|in:published,draft',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:tags,id',
            'new_tag_uz'       => 'nullable|string|max:255',
            'new_tag_ru'       => 'nullable|string|max:255',
        ], [
            'category_id.required' => 'Kategoriyani tanlash shart.',
            'title_uz.required'    => 'Sarlavha (o‘zbekcha) kiritilishi shart.',
            'title_ru.required'    => 'Sarlavha (ruscha) kiritilishi shart.',
            'body_uz.required'     => 'Matn (o‘zbekcha) kiritilishi shart.',
            'body_ru.required'     => 'Matn (ruscha) kiritilishi shart.',
            'image.image'          => 'Faqat rasm faylini yuklash mumkin.',
            'image.max'            => 'Rasm hajmi 4MB dan oshmasligi kerak.',
            'slug.unique'          => 'Bunday slug mavjud.',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['title_uz']);
            $slug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['special'] = $request->has('special') ? 1 : 0;
        $validated['views'] = 0;
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $tags = $this->selectedTags($validated);

        $post = Post::create($validated);

        if (!empty($tags)) {
            $post->tags()->sync($tags);
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Yangilik muvaffaqiyatli saqlandi!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        $postTags = $post->tags->pluck('id')->toArray();

        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'postTags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title_uz'         => 'required|string|max:255',
            'title_ru'         => 'required|string|max:255',
            'body_uz'          => 'required|string',
            'body_ru'          => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'slug'             => 'nullable|string|max:255|unique:posts,slug,' . $post->id,
            'special'          => 'nullable|boolean',
            'status'           => 'required|in:published,draft',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:tags,id',
            'new_tag_uz'       => 'nullable|string|max:255',
            'new_tag_ru'       => 'nullable|string|max:255',
        ], [
            'category_id.required' => 'Kategoriyani tanlash shart.',
            'title_uz.required'    => 'Sarlavha (o‘zbekcha) kiritilishi shart.',
            'title_ru.required'    => 'Sarlavha (ruscha) kiritilishi shart.',
            'body_uz.required'     => 'Matn (o‘zbekcha) kiritilishi shart.',
            'body_ru.required'     => 'Matn (ruscha) kiritilishi shart.',
            'image.image'          => 'Faqat rasm faylini yuklash mumkin.',
            'image.max'            => 'Rasm hajmi 4MB dan oshmasligi kerak.',
            'slug.unique'          => 'Bunday slug mavjud.',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['title_uz']);
            $slug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['special'] = $request->has('special') ? 1 : 0;
        if ($validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        $tags = $this->selectedTags($validated);

        $post->update($validated);
        $post->tags()->sync($tags);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Yangilik muvaffaqiyatli yangilandi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->tags()->detach();
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Yangilik o‘chirildi!');
    }

    /** Create a tag from the article form and include it in the selected tags. */
    private function selectedTags(array &$validated): array
    {
        $tagIds = $validated['tags'] ?? [];
        $nameUz = trim($validated['new_tag_uz'] ?? '');
        $nameRu = trim($validated['new_tag_ru'] ?? '');
        unset($validated['tags'], $validated['new_tag_uz'], $validated['new_tag_ru']);

        if ($nameUz === '') {
            return array_values(array_unique($tagIds));
        }

        $tag = Tag::where('name_uz', $nameUz)->first();
        if (!$tag) {
            $baseSlug = Str::slug($nameUz) ?: 'teg';
            $slug = $baseSlug;
            $counter = 1;
            while (Tag::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }

            $tag = Tag::create([
                'name_uz' => $nameUz,
                'name_ru' => $nameRu !== '' ? $nameRu : $nameUz,
                'slug' => $slug,
            ]);
        }

        $tagIds[] = $tag->id;

        return array_values(array_unique($tagIds));
    }
}
