<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div><h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200">Yangi reklama yuborish</h2><p class="mt-1 text-sm text-gray-500">E’lon admin tasdiqlagandan keyin saytda chiqadi.</p></div>
            <a href="{{ route('advertiser.ads.index') }}" class="text-sm text-blue-600 hover:underline">Reklamalarim</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('advertiser.ads.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                @csrf
                <div><label for="title_uz" class="block text-sm font-medium">Reklama sarlavhasi *</label><input id="title_uz" name="title_uz" value="{{ old('title_uz') }}" required maxlength="255" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">@error('title_uz')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="body_uz" class="block text-sm font-medium">Tavsif</label><textarea id="body_uz" name="body_uz" rows="4" maxlength="5000" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">{{ old('body_uz') }}</textarea>@error('body_uz')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="position" class="block text-sm font-medium">Joylashuv *</label><select id="position" name="position" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900"><option value="sidebar">Yon panel</option><option value="header">Yuqori banner</option><option value="inline">Yangiliklar orasida</option><option value="footer">Sahifa pastida</option></select>@error('position')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="url" class="block text-sm font-medium">Sayt manzili</label><input id="url" type="url" name="url" value="{{ old('url') }}" placeholder="https://..." class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">@error('url')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                </div>
                <div><label for="image" class="block text-sm font-medium">Banner rasmi (ixtiyoriy)</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full text-sm">@error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div class="grid gap-5 sm:grid-cols-2"><div><label for="starts_at" class="block text-sm font-medium">Boshlanish kuni</label><input id="starts_at" type="date" name="starts_at" value="{{ old('starts_at') }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900"></div><div><label for="ends_at" class="block text-sm font-medium">Tugash kuni</label><input id="ends_at" type="date" name="ends_at" value="{{ old('ends_at') }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">@error('ends_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div></div>
                <div style="display:flex;justify-content:flex-end;padding-top:8px;">
                    <button type="submit" style="display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 24px;border:0;border-radius:9px;background:#2563eb;color:#fff;font-size:16px;font-weight:700;cursor:pointer;box-shadow:0 4px 10px rgba(37,99,235,.2);">
                        Reklamani yuborish
                    </button>
                </div>
                <div style="margin-top:8px;border:1px solid #fcd34d;border-radius:9px;background:#fffbeb;padding:14px;color:#92400e;font-size:14px;line-height:1.5;">
                    Yuborilgach, ariza admin ko‘rigiga boradi. To‘lov tizimi hali ulanmagan: reklama to‘lov tasdiqlanmaguncha saytda ko‘rinmaydi.
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
