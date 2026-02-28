@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Produk', 'url' => route('products.index')], ['label' => 'Detail']]" />
    <div class="mb-6 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
            <a href="{{ route('products.edit', $product) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Edit
            </a>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Detail Produk</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-2xl space-y-4">
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Nama</p>
            <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $product->name }}</p>
        </div>
        @if($product->image)
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Gambar</p>
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="mt-2 max-h-32 object-contain" />
        </div>
        @endif
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">SKU</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $product->sku }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Slug</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $product->slug }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Kategori</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $product->category->name ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Harga</p>
            <p class="text-lg font-medium text-gray-900 dark:text-white">Rp {{ number_format($product->price,2,',','.') }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Biaya</p>
            <p class="text-lg text-gray-900 dark:text-white">Rp {{ number_format($product->cost ?? 0,2,',','.') }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Stok</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $product->stock }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Deskripsi</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $product->description }}</p>
        </div>
    </div>
</div>
@endsection
