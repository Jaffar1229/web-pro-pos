@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Kategori', 'url' => route('categories.index')], ['label' => 'Detail']]" />
    <div class="mb-6 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('categories.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
            <a href="{{ route('categories.edit', $category) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Edit
            </a>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Detail Kategori</h2>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-2xl">
        <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-600 dark:text-gray-400">Nama</p>
            <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $category->name }}</p>
        </div>
        <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-600 dark:text-gray-400">Slug</p>
            <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $category->slug }}</p>
        </div>
        <div class="mb-6 pb-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Deskripsi</p>
            <p class="text-base text-gray-900 dark:text-white">{{ $category->description ?? '-' }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('categories.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-medium">
                Kembali
            </a>
            <a href="{{ route('categories.edit', $category) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection
