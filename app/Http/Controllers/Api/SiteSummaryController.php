<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class SiteSummaryController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $navigation = [
            ['label' => 'Bosh sahifa', 'url' => route('home'), 'type' => 'link'],
            ['label' => 'Barcha yangiliklar', 'url' => route('news.index'), 'type' => 'link'],
        ];

        foreach (Category::orderBy('id')->get() as $category) {
            $navigation[] = [
                'label' => $category->name,
                'url' => $category->slug === 'sport' ? route('sport.index') : route('category.show', $category->slug),
                'type' => 'category',
                'slug' => $category->slug,
            ];
        }

        $navigation[] = ['label' => 'Aloqa', 'url' => route('contact'), 'type' => 'link'];

        return response()->json([
            'navigation' => $navigation,
            'statistics' => [
                'posts' => Post::count(),
                'categories' => Category::count(),
                'tags' => Tag::count(),
            ],
        ]);
    }
}
