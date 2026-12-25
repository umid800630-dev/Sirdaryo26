<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Sport tadbirlari va natijalari') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">O‘yinlar jadvali, jonli hisoblar va musobaqa natijalari</p>
            </div>
            <div>
                <a href="{{ route('admin.sports.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 transition shadow-sm">
                    <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Yangi sport tadbiri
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
                <form method="GET" action="{{ route('admin.sports.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Jamoa, liga yoki sport turi..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">

                    <select name="status" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                        <option value="">Barcha holatlar</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Rejalashtirilgan</option>
                        <option value="live" {{ request('status') === 'live' ? 'selected' : '' }}>Jonli (Live)</option>
                        <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Yakunlangan</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full px-5 py-2.5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-700 transition">
                            Filter
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.sports.index') }}" class="px-4 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-300 transition flex items-center">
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
                                <th class="px-6 py-4">Sport turi</th>
                                <th class="px-6 py-4">Musobaqa / Liga</th>
                                <th class="px-6 py-4">Jamoalar va Hisob</th>
                                <th class="px-6 py-4">Sana va Manzil</th>
                                <th class="px-6 py-4 text-center">Holat</th>
                                <th class="px-6 py-4 text-right">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($events as $event)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $event->sport_type }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">{{ $event->league_uz }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900 dark:text-white">
                                            {{ $event->team_home }}
                                            <span class="mx-2 px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 font-mono text-xs">
                                                @if(!is_null($event->score_home) && !is_null($event->score_away))
                                                    {{ $event->score_home }} : {{ $event->score_away }}
                                                @else
                                                    vs
                                                @endif
                                            </span>
                                            {{ $event->team_away }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $event->event_date->format('d.m.Y H:i') }}</div>
                                        @if($event->location)
                                            <div class="text-gray-400 mt-0.5">{{ $event->location }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($event->status === 'live')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700 animate-pulse">● Jonli</span>
                                        @elseif($event->status === 'finished')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Yakunlangan</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Rejalashtirilgan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.sports.edit', $event) }}" class="text-blue-600 hover:text-blue-800 font-medium">Tahrirlash</a>
                                        <form action="{{ route('admin.sports.destroy', $event) }}" method="POST" class="inline-block" onsubmit="return confirm('Ushbu sport tadbirini o‘chirishni xohlaysizmi?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">O‘chirish</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">Hozircha sport tadbirlari yo‘q.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($events->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
