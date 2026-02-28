@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pelanggan']]" />
    <div class="mb-6 flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-4">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Pelanggan</h2>
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <form method="GET" class="flex flex-1 sm:flex-initial gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, email, atau nomor telepon..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Cari</button>
            </form>
            @can('create', \App\Models\Customer::class)
                <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Tambah Pelanggan
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg dark:bg-green-900 dark:border-green-700 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, email, atau nomor telepon..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Cari</button>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nomor Telepon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 odd:bg-white even:bg-gray-50 dark:odd:bg-gray-800 dark:even:bg-gray-700">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition-colors" onclick="window.location='{{ route('customers.show', $customer) }}'">
                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $customers->firstItem() + $loop->index }}</td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('customers.show', $customer) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                            {{ $customer->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->email ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $customer->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="inline-block px-2 py-1 rounded text-xs font-medium {{ $customer->type === 'retail' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' }}">
                            {{ $customer->type === 'retail' ? 'Retail' : 'Grosir' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="inline-block px-3 py-1 bg-gray-500 text-white rounded hover:bg-gray-600 text-xs">
                            Edit
                        </a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pelanggan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                        Tidak ada pelanggan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $customers->withQueryString()->links() }}
    </div>
</div>
@endsection
