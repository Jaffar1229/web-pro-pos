@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pelanggan', 'url' => route('customers.index')], ['label' => 'Detail']]" />
    <div class="mb-6 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="{{ route('customers.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
            <a href="{{ route('customers.edit', $customer) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Edit
            </a>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Detail Pelanggan</h2>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-2xl space-y-4">
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Nama</p>
            <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $customer->name }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Email</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $customer->email ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Nomor Telepon</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $customer->phone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Alamat</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $customer->address ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Tipe Pelanggan</p>
            <p class="text-lg font-medium">
                <span class="inline-block px-2 py-1 rounded text-xs font-medium {{ $customer->type === 'retail' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' }}">
                    {{ $customer->type === 'retail' ? 'Retail' : 'Grosir' }}
                </span>
            </p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Perusahaan</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $customer->company ?? '-' }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600 dark:text-gray-400">Dibuat pada</p>
            <p class="text-lg text-gray-900 dark:text-white">{{ $customer->created_at->format('d M Y H:i') }}</p>
        </div>
    </div>
</div>
@endsection
