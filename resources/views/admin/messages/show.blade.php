<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Xabarni ko‘rish') }}
                </h2>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                ← Xabarlar ro‘yxatiga qaytish
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 space-y-6">

                <div class="border-b border-gray-100 dark:border-gray-700 pb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $message->name }}</h3>
                        <p class="text-sm text-gray-500 mt-0.5">{{ $message->created_at->format('d.m.Y H:i') }}</p>
                    </div>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Ushbu xabarni o‘chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700 transition">
                            O‘chirish
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 dark:bg-gray-700/40 p-4 rounded-lg text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400 block text-xs">Email:</span>
                        <a href="mailto:{{ $message->email }}" class="font-semibold text-blue-600 hover:underline">{{ $message->email }}</a>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400 block text-xs">Telefon:</span>
                        <a href="tel:{{ $message->phone }}" class="font-semibold text-gray-900 dark:text-white">{{ $message->phone }}</a>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs uppercase font-semibold text-gray-400 tracking-wider mb-2">Xabar matni:</h4>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg text-gray-800 dark:text-gray-200 text-sm whitespace-pre-wrap leading-relaxed">
                        {{ $message->message }}
                    </div>
                </div>

                @if($message->file)
                <div class="border-t border-gray-100 dark:border-gray-700 pt-4">
                    <h4 class="text-xs uppercase font-semibold text-gray-400 tracking-wider mb-2">Biriktirilgan fayl:</h4>
                    <a href="{{ asset('storage/' . $message->file) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg text-sm text-blue-600 dark:text-blue-400 hover:bg-gray-200 transition font-medium">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Faylni ko‘rish / Yuklab olish
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
