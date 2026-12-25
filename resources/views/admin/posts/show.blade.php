<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">
                        Post #{{ $post->id }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ $post->created_at->format('H:i / d.m.Y') }}
                    </span>
                    @if($post->special)
                        <span class="px-2 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-800">
                            ★ Maxsus
                        </span>
                    @endif
                </div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight mt-1">
                    {{ $post->title_uz }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Tahrirlash
                </a>
                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Haqiqatan ham ushbu yangilikni o\'chirmoqchimisiz?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        O'chirish
                    </button>
                </form>
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Ortga
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-6">

                <!-- Meta bar -->
                <div class="flex flex-wrap items-center justify-between text-xs text-gray-500 dark:text-gray-400 pb-4 border-b border-gray-100 dark:border-gray-700 gap-2">
                    <div class="flex items-center gap-4">
                        <span><strong>Kategoriya:</strong> {{ $post->category?->name_uz ?? '—' }}</span>
                        <span><strong>Ko'rishlar:</strong> {{ number_format($post->views) }}</span>
                        <span><strong>Slug:</strong> <code>{{ $post->slug }}</code></span>
                    </div>
                    <div>
                        <span><strong>Yaratilgan:</strong> {{ $post->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                </div>

                <!-- Featured Image -->
                @if ($post->image_url)
                    <div class="rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 max-h-96 flex items-center justify-center bg-gray-50 dark:bg-gray-900">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title_uz }}" class="w-full h-auto max-h-96 object-cover">
                    </div>
                @endif

                <!-- Post Title UZ and RU -->
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white leading-snug">
                        {{ $post->title_uz }}
                    </h1>
                    <h3 class="text-lg text-gray-500 dark:text-gray-400 mt-2 font-medium">
                        {{ $post->title_ru }}
                    </h3>
                </div>

                <!-- Post Body Content -->
                <div class="space-y-4 border-t border-gray-100 dark:border-gray-700 pt-6">
                    <div>
                        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Matn (O'zbekcha):</h4>
                        <div class="text-gray-800 dark:text-gray-200 text-base leading-relaxed whitespace-pre-line">
                            {!! nl2br(e($post->body_uz)) !!}
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50 dark:border-gray-700">
                        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Matn (Ruscha):</h4>
                        <div class="text-gray-800 dark:text-gray-200 text-base leading-relaxed whitespace-pre-line">
                            {!! nl2br(e($post->body_ru)) !!}
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                @if($post->tags->isNotEmpty())
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Teglar:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $t)
                                <span class="px-2.5 py-1 bg-gray-100 dark:bg-gray-700 rounded-md text-xs font-medium text-gray-700 dark:text-gray-300">#{{ $t->name_uz }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- SEO Meta -->
                <div class="pt-4 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 space-y-1">
                    <p><strong>Meta Title:</strong> {{ $post->meta_title ?? '—' }}</p>
                    <p><strong>Meta Description:</strong> {{ $post->meta_description ?? '—' }}</p>
                    <p><strong>Meta Keywords:</strong> {{ $post->meta_keywords ?? '—' }}</p>
                </div>

                <!-- Bottom Back Button -->
                <div class="pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400">
                        ← Yangiliklar ro'yxatiga qaytish
                    </a>

                    <div class="flex gap-2">
                        <a href="{{ route('news.show', $post) }}" target="_blank" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition">
                            Saytda ko'rish ↗
                        </a>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg text-xs font-semibold hover:bg-amber-700 transition">
                            Tahrirlash
                        </a>
                    </div>
                </div>

            </article>
        </div>
    </div>
</x-app-layout>
