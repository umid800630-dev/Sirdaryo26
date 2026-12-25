<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Kategoriyalar') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Yangiliklar bo‘limlari va toifalari</p>
            </div>
            <div>
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 transition shadow-sm">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Yangi kategoriya
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Qidiruv -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
                <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kategoriya nomi yoki slug bo‘yicha qidirish..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="px-5 py-2.5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-700 transition">
                        Qidirish
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-300 transition flex items-center">
                            Tozalash
                        </a>
                    @endif
                </form>
            </div>

            <!-- Jadval -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4">ID</th>
                                <th scope="col" class="px-6 py-4">Nomi (UZ)</th>
                                <th scope="col" class="px-6 py-4">Nomi (RU)</th>
                                <th scope="col" class="px-6 py-4">Slug</th>
                                <th scope="col" class="px-6 py-4">Postlar soni</th>
                                <th scope="col" class="px-6 py-4 text-right">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($categories as $category)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $category->id }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $category->name_uz }}</td>
                                <td class="px-6 py-4">{{ $category->name_ru }}</td>
                                <td class="px-6 py-4"><span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs font-mono">{{ $category->slug }}</span></td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $category->posts_count }} ta
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:hover:text-blue-400 font-medium">
                                        Tahrirlash
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Ushbu kategoriyani o‘chirishni xohlaysizmi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 dark:hover:text-red-400 font-medium">
                                            O‘chirish
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Kategoriyalar topilmadi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $categories->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
