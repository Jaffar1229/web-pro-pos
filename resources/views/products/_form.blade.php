<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
    @error('name')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        <option value="">Pilih kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    @error('category_id')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">SKU</label>
    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('sku')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Slug</label>
    <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('slug')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Harga</label>
    <input type="number" name="price" value="{{ old('price', $product->price ?? 0) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" step="0.01" required>
    @error('price')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Biaya (cost)</label>
    <input type="number" name="cost" value="{{ old('cost', $product->cost ?? 0) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" step="0.01">
    @error('cost')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Stok</label>
    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('stock')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reorder Level</label>
    <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level ?? 5) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('reorder_level')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Image (URL)</label>
    <input type="text" name="image" value="{{ old('image', $product->image ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('image')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6 flex items-center">
    <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 border-gray-300 rounded">
    <label for="is_active" class="ms-2 text-sm font-medium text-gray-700 dark:text-gray-300">Aktif</label>
</div>
