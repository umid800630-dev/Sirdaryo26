<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Xabarlar va Murojaatlar') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Sayt foydalanuvchilaridan kelgan xatlar</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Qidiruv -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
                <form method="GET" action="{{ route('admin.messages.index') }}" class="flex gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ism, email, telefon yoki xabar matnidan qidirish..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="px-5 py-2.5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-700 transition">
                        Qidirish
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.messages.index') }}" class="px-4 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-lg uppercase tracking-wider hover:bg-gray-300 transition flex items-center">
                            Tozalash
                        </a>
                    @endif
                </form>
            </div>

            <!-- Xabarlar ro'yxati -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4">Holat</th>
                                <th scope="col" class="px-6 py-4">Kimdan</th>
                                <th scope="col" class="px-6 py-4">Aloqa</th>
                                <th scope="col" class="px-6 py-4">Xabar</th>
                                <th scope="col" class="px-6 py-4">Fayl</th>
                                <th scope="col" class="px-6 py-4">Sana</th>
                                <th scope="col" class="px-6 py-4 text-right">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($messages as $msg)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition {{ !$msg->read ? 'bg-blue-50/40 dark:bg-blue-950/20 font-medium' : '' }}">
                                <td class="px-6 py-4">
                                    @if(!$msg->read)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/60 dark:text-red-200">
                                            Yangi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                            O‘qilgan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white font-semibold">
                                    {{ $msg->name }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div><a href="mailto:{{ $msg->email }}" class="text-blue-600 hover:underline">{{ $msg->email }}</a></div>
                                    <div class="text-gray-500 mt-0.5">{{ $msg->phone }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 max-w-xs truncate">
                                    {{ Str::limit($msg->message, 80) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($msg->file)
                                        <a href="{{ asset('storage/' . $msg->file) }}" target="_blank" class="inline-flex items-center text-xs text-blue-600 hover:underline">
                                            📎 Fayl
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $msg->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:hover:text-blue-400 font-semibold">
                                        Ko‘rish
                                    </a>
                                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="inline-block" onsubmit="return confirm('Xabarni o‘chirishni xohlaysizmi?')">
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
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Hozircha xabarlar yo‘q.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($messages->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $messages->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
