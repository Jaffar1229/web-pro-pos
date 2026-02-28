<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama <span class="text-red-600">*</span></label>
    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
    @error('name')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('email')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor Telepon</label>
    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('phone')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat</label>
    <textarea name="address" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('address', $customer->address ?? '') }}</textarea>
    @error('address')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Pelanggan <span class="text-red-600">*</span></label>
    <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        <option value="">-- Pilih Tipe --</option>
        <option value="retail" {{ old('type', $customer->type ?? '') === 'retail' ? 'selected' : '' }}>Retail</option>
        <option value="wholesale" {{ old('type', $customer->type ?? '') === 'wholesale' ? 'selected' : '' }}>Grosir</option>
    </select>
    @error('type')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Perusahaan</label>
    <input type="text" name="company" value="{{ old('company', $customer->company ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
    @error('company')<div class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
</div>
