<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200">Reklamalarim</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Reklama yuboring va holatini kuzating.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif

            <div style="display:flex;justify-content:flex-end;">
                <a href="{{ route('advertiser.ads.create') }}" style="display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:9px;background-color:#2563eb;color:#fff;text-decoration:none;font-size:14px;font-weight:700;box-shadow:0 4px 10px rgba(37,99,235,.2);">
                    <span aria-hidden="true" style="font-size:20px;line-height:1;">+</span>
                    Yangi reklama qo‘shish
                </a>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                        <thead class="bg-gray-50 text-xs uppercase dark:bg-gray-700"><tr><th class="px-5 py-3">Reklama</th><th class="px-5 py-3">Joy</th><th class="px-5 py-3">To‘lov holati</th><th class="px-5 py-3">Saytdagi holati</th></tr></thead>
                        <tbody class="divide-y dark:divide-gray-700">
                            @forelse($advertisements as $ad)
                                <tr><td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ $ad->title_uz }}</td><td class="px-5 py-4">{{ $ad->position_label }}</td><td class="px-5 py-4">{{ ['unpaid' => 'To‘lov kutilmoqda', 'paid' => 'To‘langan', 'failed' => 'To‘lov rad etildi', 'not_required' => '—'][$ad->payment_status] ?? $ad->payment_status }}</td><td class="px-5 py-4">{{ $ad->is_active ? 'Faol' : 'Ko‘rib chiqilmoqda' }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-10 text-center">Hali reklama yubormagansiz.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($advertisements->hasPages())<div class="border-t p-4 dark:border-gray-700">{{ $advertisements->links() }}</div>@endif
            </div>
        </div>
    </div>
</x-app-layout>
