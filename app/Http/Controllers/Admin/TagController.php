<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tag::withCount('posts');

        if ($search = $request->input('search')) {
            $query->where('name_uz', 'like', "%{$search}%")
                  ->orWhere('name_ru', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
        }

        $tags = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('admin.tags.index', compact('tags'));
    }

    public function create(): View
    {
        return view('admin.tags.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:tags,slug',
        ], [
            'name_uz.required' => 'Teg nomi (o‘zbekcha) kiritilishi shart.',
            'name_ru.required' => 'Teg nomi (ruscha) kiritilishi shart.',
            'slug.unique'      => 'Bunday slug mavjud.',
        ]);

        $validated['name_ru'] = $validated['name_ru'] ?: $validated['name_uz'];
        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name_uz']) ?: 'teg';
            $validated['slug'] = $baseSlug;
            $counter = 1;
            while (Tag::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $baseSlug.'-'.$counter++;
            }
        }

        Tag::create($validated);

        return redirect()->route('admin.tags.index')->with('success', 'Teg muvaffaqiyatli yaratildi!');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:tags,slug,' . $tag->id,
        ], [
            'name_uz.required' => 'Teg nomi (o‘zbekcha) kiritilishi shart.',
            'name_ru.required' => 'Teg nomi (ruscha) kiritilishi shart.',
            'slug.unique'      => 'Bunday slug mavjud.',
        ]);

        $validated['name_ru'] = $validated['name_ru'] ?: $validated['name_uz'];
        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name_uz']) ?: 'teg';
            $validated['slug'] = $baseSlug;
            $counter = 1;
            while (Tag::where('slug', $validated['slug'])->where('id', '!=', $tag->id)->exists()) {
                $validated['slug'] = $baseSlug.'-'.$counter++;
            }
        }

        $tag->update($validated);

        return redirect()->route('admin.tags.index')->with('success', 'Teg muvaffaqiyatli yangilandi!');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('admin.tags.index')->with('success', 'Teg o‘chirildi!');
    }
}
