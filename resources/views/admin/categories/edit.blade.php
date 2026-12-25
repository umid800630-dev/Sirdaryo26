<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Kategoriyani tahrirlash') }}: {{ $category->name_uz }}
                </h2>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                ← Kategoriyalar ro‘yxatiga qaytish
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nomi UZ -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomi (O‘zbekcha) <span class="text-red-500">*</span></label>
                            <input type="text" name="name_uz" value="{{ old('name_uz', $category->name_uz) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            @error('name_uz') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nomi RU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomi (Ruscha) <span class="text-red-500">*</span></label>
                            <input type="text" name="name_ru" value="{{ old('name_ru', $category->name_ru) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            @error('name_ru') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Slug -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm font-mono focus:ring-blue-500 focus:border-blue-500">
                        @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">SEO ma'lumotlari (Meta)</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Description</label>
                                <textarea name="meta_description" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $category->meta_description) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $category->meta_keywords) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">
                            Bekor qilish
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow">
                            Yangilash
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
