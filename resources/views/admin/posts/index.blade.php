<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Yangiliklar boshqaruvi') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Barcha yangiliklar va maqolalar ro'yxati</p>
            </div>
            <div>
                <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 transition shadow-sm">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Yangi yangilik qo'shish
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter va Qidiruv -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
                <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Sarlavha yoki matn bo'yicha qidirish..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    
                    <select name="category_id" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Barcha kategoriyalar</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name_uz }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full px-5 py-2.5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-700 transition">
                            Filter
                        </button>
                        @if(request('search') || request('category_id'))
                            <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-300 transition flex items-center">
                                Tozalash
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Yangiliklar jadvali -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4">Rasm</th>
                                <th scope="col" class="px-6 py-4">Sarlavha</th>
                                <th scope="col" class="px-6 py-4">Kategoriya</th>
                                <th scope="col" class="px-6 py-4">Teglar</th>
                                <th scope="col" class="px-6 py-4 text-center">Ko'rishlar</th>
                                <th scope="col" class="px-6 py-4 text-center">Maxsus</th>
                                <th scope="col" class="px-6 py-4">Sana</th>
                                <th scope="col" class="px-6 py-4 text-right">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($posts as $post)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4">
                                        @if($post->image_url)
                                            <img src="{{ $post->image_url }}" alt="" class="w-16 h-12 object-cover rounded-lg border border-gray-200 dark:border-gray-700 shadow-xs">
                                        @else
                                            <div class="w-16 h-12 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                                                Rasm yo'q
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900 dark:text-white line-clamp-1">
                                            {{ $post->title_uz }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1 mt-0.5">
                                            {{ $post->title_ru }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                            {{ $post->category?->name_uz ?? 'Kategoriyasiz' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1 max-w-xs">
                                            @foreach($post->tags as $t)
                                                <span class="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs text-gray-600 dark:text-gray-300">#{{ $t->name_uz }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono text-xs">
                                        {{ number_format($post->views) }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($post->special)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200">
                                                ★ Maxsus
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                        {{ $post->created_at->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('news.show', $post) }}" target="_blank" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 font-medium">
                                            Saytda ↗
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:text-blue-800 dark:hover:text-blue-400 font-medium">
                                            Tahrirlash
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Rostdan ham ushbu yangilikni o\'chirmoqchimisiz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 dark:hover:text-red-400 font-medium">
                                                O'chirish
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Yangiliklar topilmadi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($posts->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
