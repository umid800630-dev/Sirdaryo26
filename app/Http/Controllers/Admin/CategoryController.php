<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::withCount('posts');

        if ($search = $request->input('search')) {
            $query->where('name_uz', 'like', "%{$search}%")
                  ->orWhere('name_ru', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_uz'          => 'required|string|max:255',
            'name_ru'          => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:categories,slug',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
        ], [
            'name_uz.required' => 'Kategoriya nomi (o‘zbekcha) kiritilishi shart.',
            'name_ru.required' => 'Kategoriya nomi (ruscha) kiritilishi shart.',
            'slug.unique'      => 'Bunday slug mavjud, boshqa kiriting.',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name_uz']);
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategoriya muvaffaqiyatli yaratildi!');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name_uz'          => 'required|string|max:255',
            'name_ru'          => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
        ], [
            'name_uz.required' => 'Kategoriya nomi (o‘zbekcha) kiritilishi shart.',
            'name_ru.required' => 'Kategoriya nomi (ruscha) kiritilishi shart.',
            'slug.unique'      => 'Bunday slug mavjud, boshqa kiriting.',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name_uz']);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategoriya muvaffaqiyatli yangilandi!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategoriya o‘chirildi!');
    }
}
