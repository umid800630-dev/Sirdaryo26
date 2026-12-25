<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('E’lonlar va Reklama') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Saytdagi bannerlar va e’lonlar boshqaruvi</p>
            </div>
            <div>
                <a href="{{ route('admin.advertisements.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 transition shadow-sm">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Yangi e’lon qo‘shish
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter va Qidiruv -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
                <form method="GET" action="{{ route('admin.advertisements.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Sarlavha yoki matn bo‘yicha qidirish..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">

                    <select name="position" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Barcha joylashuvlar</option>
                        <option value="header" {{ request('position') === 'header' ? 'selected' : '' }}>Yuqori qism (Header)</option>
                        <option value="sidebar" {{ request('position') === 'sidebar' ? 'selected' : '' }}>Yon panel (Sidebar)</option>
                        <option value="inline" {{ request('position') === 'inline' ? 'selected' : '' }}>Yangiliklar orasi (Inline)</option>
                        <option value="footer" {{ request('position') === 'footer' ? 'selected' : '' }}>Pastki qism (Footer)</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full px-5 py-2.5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-700 transition">
                            Filter
                        </button>
                        @if(request('search') || request('position'))
                            <a href="{{ route('admin.advertisements.index') }}" class="px-4 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-300 transition flex items-center">
                                Tozalash
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Jadval -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-4">Rasm</th>
                                <th class="px-6 py-4">Sarlavha</th>
                                <th class="px-6 py-4">Yuboruvchi</th>
                                <th class="px-6 py-4">Joylashuv</th>
                                <th class="px-6 py-4">Muddat</th>
                                <th class="px-6 py-4 text-center">Kliklar</th>
                                <th class="px-6 py-4 text-center">To‘lov</th>
                                <th class="px-6 py-4 text-center">Holat</th>
                                <th class="px-6 py-4 text-right">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($advertisements as $ad)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4">
                                        @if($ad->image_url)
                                            <img src="{{ $ad->image_url }}" alt="" class="w-16 h-12 object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                                        @else
                                            <div class="w-16 h-12 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                                                Matnli
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $ad->title_uz }}</div>
                                        @if($ad->url)
                                            <a href="{{ $ad->url }}" target="_blank" class="text-xs text-blue-500 hover:underline truncate max-w-xs block">{{ $ad->url }}</a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs">{{ $ad->user?->email ?? 'Admin joylagan' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                            {{ $ad->position_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        @if($ad->starts_at || $ad->ends_at)
                                            {{ $ad->starts_at?->format('d.m.Y') ?? '∞' }} — {{ $ad->ends_at?->format('d.m.Y') ?? '∞' }}
                                        @else
                                            <span class="text-gray-400">Cheklanmagan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono text-xs">
                                        {{ number_format($ad->clicks) }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-xs">
                                        {{ ['unpaid' => 'Kutilmoqda', 'paid' => 'To‘langan', 'failed' => 'Rad etilgan', 'not_required' => '—'][$ad->payment_status] ?? $ad->payment_status }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($ad->is_active)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Faol</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Nofaol</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.advertisements.edit', $ad) }}" class="text-blue-600 hover:text-blue-800 font-medium">Tahrirlash</a>
                                        <form action="{{ route('admin.advertisements.destroy', $ad) }}" method="POST" class="inline-block" onsubmit="return confirm('Ushbu e’lonni o‘chirishni xohlaysizmi?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">O‘chirish</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-gray-500">Hozircha e’lonlar mavjud emas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($advertisements->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $advertisements->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
