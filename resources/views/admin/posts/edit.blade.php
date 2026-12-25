<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Yangilikni tahrirlash') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 line-clamp-1">{{ $post->title_uz }}</p>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                ← Yangiliklar ro'yxatiga qaytish
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Kategoriya va Maxsus belgi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategoriya <span class="text-red-500">*</span></label>
                            <select name="category_id" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Kategoriyani tanlang</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name_uz }} ({{ $category->name_ru }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-5">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="special" value="1" {{ old('special', $post->special) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span class="ms-2 text-sm font-medium text-gray-700 dark:text-gray-300">★ Maxsus (Bosh sahifaning yuqori qismiga chiqarish)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sarlavhalar -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sarlavha (O'zbekcha) <span class="text-red-500">*</span></label>
                            <input type="text" name="title_uz" value="{{ old('title_uz', $post->title_uz) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            @error('title_uz') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sarlavha (Ruscha) <span class="text-red-500">*</span></label>
                            <input type="text" name="title_ru" value="{{ old('title_ru', $post->title_ru) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            @error('title_ru') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Matnlar -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Matn (O'zbekcha) <span class="text-red-500">*</span></label>
                            <textarea name="body_uz" rows="8" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('body_uz', $post->body_uz) }}</textarea>
                            @error('body_uz') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Matn (Ruscha) <span class="text-red-500">*</span></label>
                            <textarea name="body_ru" rows="8" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('body_ru', $post->body_ru) }}</textarea>
                            @error('body_ru') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Rasm va Slug -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rasm yangilash</label>
                            @if($post->image_url)
                                <div class="mt-2 mb-3">
                                    <img src="{{ $post->image_url }}" alt="" class="w-32 h-20 object-cover rounded-lg border border-gray-200">
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                            <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm font-mono focus:ring-blue-500 focus:border-blue-500">
                            @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Holat (Status) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Holat</label>
                        <select name="status" class="w-full sm:w-64 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="published" {{ old('status', $post->status ?? 'published') === 'published' ? 'selected' : '' }}>Nashr qilingan (Published)</option>
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Qoralama (Draft)</option>
                        </select>
                    </div>

                    <!-- Teglar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Teglar (Hashtags)</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach($tags as $tag)
                                <label class="inline-flex items-center px-3 py-1.5 bg-gray-50 dark:bg-gray-700/60 rounded-lg text-sm border border-gray-200 dark:border-gray-600 cursor-pointer hover:bg-gray-100">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $postTags)) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <span class="ms-2 text-xs font-medium text-gray-700 dark:text-gray-300">#{{ $tag->name_uz }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-lg border border-dashed border-blue-300 dark:border-blue-700 p-4">
                            <div class="sm:col-span-2">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Yangi teg qo‘shish</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Teg yangilik bilan birga saqlanadi va avtomatik belgilanadi.</p>
                            </div>
                            <div>
                                <label for="new_tag_uz" class="block text-xs font-medium text-gray-700 dark:text-gray-300">Teg nomi (O‘zbekcha)</label>
                                <input id="new_tag_uz" type="text" name="new_tag_uz" value="{{ old('new_tag_uz') }}" placeholder="masalan: Sirdaryo" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                                @error('new_tag_uz') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="new_tag_ru" class="block text-xs font-medium text-gray-700 dark:text-gray-300">Teg nomi (Ruscha, ixtiyoriy)</label>
                                <input id="new_tag_ru" type="text" name="new_tag_ru" value="{{ old('new_tag_ru') }}" placeholder="masalan: Сырдарья" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm">
                                @error('new_tag_ru') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO Ma'lumotlari -->
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">SEO ma'lumotlari (Meta)</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Description</label>
                                <textarea name="meta_description" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $post->meta_description) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $post->meta_keywords) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Tugmalar -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">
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
