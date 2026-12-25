<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('E’lonni tahrirlash') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $advertisement->title_uz }}</p>
            </div>
            <a href="{{ route('admin.advertisements.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-gray-300 transition">
                ← Orqaga
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                <form action="{{ route('admin.advertisements.update', $advertisement) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sarlavha (O‘zbekcha) *</label>
                            <input type="text" name="title_uz" value="{{ old('title_uz', $advertisement->title_uz) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                            @error('title_uz') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sarlavha (Ruscha)</label>
                            <input type="text" name="title_ru" value="{{ old('title_ru', $advertisement->title_ru) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                            @error('title_ru') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Matn (O‘zbekcha)</label>
                            <textarea name="body_uz" rows="3" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">{{ old('body_uz', $advertisement->body_uz) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Matn (Ruscha)</label>
                            <textarea name="body_ru" rows="3" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">{{ old('body_ru', $advertisement->body_ru) }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Joylashuv *</label>
                            <select name="position" required class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                                <option value="sidebar" {{ old('position', $advertisement->position) === 'sidebar' ? 'selected' : '' }}>Yon panel (Sidebar)</option>
                                <option value="header" {{ old('position', $advertisement->position) === 'header' ? 'selected' : '' }}>Yuqori qism (Header)</option>
                                <option value="inline" {{ old('position', $advertisement->position) === 'inline' ? 'selected' : '' }}>Yangiliklar orasi (Inline)</option>
                                <option value="footer" {{ old('position', $advertisement->position) === 'footer' ? 'selected' : '' }}>Pastki qism (Footer)</option>
                            </select>
                            @error('position') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Havola (URL)</label>
                            <input type="url" name="url" value="{{ old('url', $advertisement->url) }}" placeholder="https://..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                            @error('url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Boshlanish sanasi</label>
                            <input type="date" name="starts_at" value="{{ old('starts_at', $advertisement->starts_at?->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tugash sanasi</label>
                            <input type="date" name="ends_at" value="{{ old('ends_at', $advertisement->ends_at?->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                            @error('ends_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banner rasmi</label>
                        @if($advertisement->image_url)
                            <div class="mb-2">
                                <img src="{{ $advertisement->image_url }}" alt="" class="h-24 rounded-lg border border-gray-200">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $advertisement->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">E’lon faol (saytda ko‘rinsin)</label>
                    </div>

                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">To‘lov holati</label>
                        <select id="payment_status" name="payment_status" required class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                            <option value="unpaid" {{ old('payment_status', $advertisement->payment_status) === 'unpaid' ? 'selected' : '' }}>To‘lanmagan</option>
                            <option value="paid" {{ old('payment_status', $advertisement->payment_status) === 'paid' ? 'selected' : '' }}>To‘langan</option>
                            <option value="failed" {{ old('payment_status', $advertisement->payment_status) === 'failed' ? 'selected' : '' }}>Rad etilgan</option>
                            <option value="not_required" {{ old('payment_status', $advertisement->payment_status) === 'not_required' ? 'selected' : '' }}>To‘lov talab qilinmaydi</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.advertisements.index') }}" class="px-5 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-semibold uppercase tracking-wider">Bekor qilish</a>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider shadow-sm transition">Yangilash</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
