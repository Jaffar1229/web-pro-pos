<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
    @error('name')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Slug</label>
    <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('slug')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
    <textarea name="description" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>
