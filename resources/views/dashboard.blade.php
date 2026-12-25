<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Boshqaruv markazi (Dashboard)') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Sirdaryo24 portali boshqaruv paneli</p>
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

            <!-- Welcome banner -->
            <div class="rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden" style="background: linear-gradient(135deg, #1d4ed8 0%, #4338ca 100%); color: #ffffff;">
                <div class="relative z-10">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider" style="background: rgba(255,255,255,0.2); color: #ffffff;">Xush kelibsiz</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-3" style="color: #ffffff;">Salom, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-sm sm:text-base mt-2 max-w-2xl" style="color: #dbeafe;">
                        Sirdaryo24 admin paneli orqali barcha yangiliklar, kategoriyalar, teglar, e’lonlar, sport tadbirlari va foydalanuvchilar xabarlarini tez va oson boshqaring.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition shadow" style="background: #ffffff; color: #1d4ed8;">
                            + Yangilik yaratish
                        </a>
                        <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition" style="background: rgba(30, 58, 138, 0.7); color: #ffffff; border: 1px solid rgba(255,255,255,0.25);">
                            Yangiliklar ro'yxati
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition" style="background: rgba(30, 58, 138, 0.7); color: #ffffff; border: 1px solid rgba(255,255,255,0.25);">
                            Kategoriyalar
                        </a>
                        <a href="{{ route('admin.advertisements.index') }}" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition" style="background: rgba(30, 58, 138, 0.7); color: #ffffff; border: 1px solid rgba(255,255,255,0.25);">
                            E’lonlar
                        </a>
                        <a href="{{ route('admin.sports.index') }}" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition" style="background: rgba(30, 58, 138, 0.7); color: #ffffff; border: 1px solid rgba(255,255,255,0.25);">
                            Sport
                        </a>
                        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center px-4 py-2 font-semibold rounded-lg text-xs uppercase tracking-wider transition" style="background: transparent; color: #ffffff; border: 1px solid rgba(255,255,255,0.4);">
                            Saytga o'tish ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Posts count -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Jami yangiliklar</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $postsCount }}</h4>
                        <a href="{{ route('admin.posts.index') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:underline mt-2 inline-block">Barchasini ko'rish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                </div>

                <!-- Categories count -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Kategoriyalar</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $categoriesCount }}</h4>
                        <a href="{{ route('admin.categories.index') }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline mt-2 inline-block">Barchasini ko'rish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    </div>
                </div>

                <!-- Tags count -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Teglar</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $tagsCount }}</h4>
                        <a href="{{ route('admin.tags.index') }}" class="text-xs text-purple-600 dark:text-purple-400 hover:underline mt-2 inline-block">Barchasini ko'rish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                </div>

                <!-- Messages count -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Yangi xabarlar</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">
                            {{ $unreadMessagesCount }}
                        </h4>
                        <a href="{{ route('admin.messages.index') }}" class="text-xs text-amber-600 dark:text-amber-400 hover:underline mt-2 inline-block">Xabarlarga o'tish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>
            </div>

            <!-- E'lonlar va Sport qisqa statistikasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">E’lonlar va Reklama</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $adsCount ?? 0 }}</h4>
                        <a href="{{ route('admin.advertisements.index') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline mt-2 inline-block">E’lonlarni boshqarish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Sport tadbirlari</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $sportsCount ?? 0 }}</h4>
                        <a href="{{ route('admin.sports.index') }}" class="text-xs text-rose-600 dark:text-rose-400 hover:underline mt-2 inline-block">Sport jadvalini boshqarish →</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- So'nggi yangiliklar jadvali -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-lg text-gray-900 dark:text-white">Oxirgi qo'shilgan yangiliklar</h4>
                    <a href="{{ route('admin.posts.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">Hammasini ko'rish →</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="py-3 px-4">Sarlavha</th>
                                <th class="py-3 px-4">Kategoriya</th>
                                <th class="py-3 px-4">Ko'rishlar</th>
                                <th class="py-3 px-4">Sana</th>
                                <th class="py-3 px-4 text-right">Amal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($recentPosts as $p)
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $p->title_uz }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded text-xs bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                            {{ $p->category?->name_uz ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ number_format($p->views) }}</td>
                                    <td class="py-3 px-4 text-xs text-gray-500">{{ $p->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('admin.posts.edit', $p) }}" class="text-blue-600 hover:underline text-xs font-semibold">Tahrirlash</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-400">Yangiliklar yo'q</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
