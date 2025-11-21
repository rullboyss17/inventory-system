@extends('layouts.inventory')

@section('title', 'Stock Masuk')
@section('page-subtitle', 'Stock Masuk')

@section('content')
<!-- Page Title -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Stock Masuk</h1>
    <p class="text-gray-600 mt-1">Riwayat barang yang masuk ke gudang</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Transaksi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Transaksi</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalStockIns }}</p>
            </div>
            <div class="bg-green-50 rounded-xl p-3">
                <i class="fas fa-file-invoice text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Quantity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Quantity</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalQuantity, 0, ',', '.') }}</p>
            </div>
            <div class="bg-emerald-50 rounded-xl p-3">
                <i class="fas fa-arrow-down text-emerald-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- This Month -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Bulan Ini</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($thisMonthQuantity, 0, ',', '.') }}</p>
            </div>
            <div class="bg-teal-50 rounded-xl p-3">
                <i class="fas fa-calendar text-teal-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Card -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6">
        <!-- Header with Search and Add Button -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <h3 class="text-xl font-bold text-gray-900">Daftar Stock Masuk</h3>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <!-- Search Form -->
                <form method="GET" action="{{ route('stock-ins.index') }}" class="flex-1 sm:flex-initial">
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari produk..." 
                               class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        @if(request('search'))
                        <a href="{{ route('stock-ins.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                        </a>
                        @endif
                    </div>
                </form>

                <a href="{{ route('stock-ins.create') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow-sm hover:shadow transition-all">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Stock Masuk
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <form method="GET" action="{{ route('stock-ins.index') }}" class="mb-6 flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" 
                       name="date_from" 
                       value="{{ request('date_from') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" 
                       name="date_to" 
                       value="{{ request('date_to') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" 
                        class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow-sm hover:shadow transition-all">
                    Filter
                </button>
                @if(request('date_from') || request('date_to') || request('search'))
                <a href="{{ route('stock-ins.index') }}" 
                   class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-all">
                    Reset
                </a>
                @endif
            </div>
        </form>

        <!-- Stock Ins Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Pemasok</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Catatan</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($stockIns as $index => $stockIn)
                    <tr class="hover:bg-green-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            {{ $stockIns->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $stockIn->date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">
                                {{ $stockIn->product->name ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                +{{ number_format($stockIn->quantity, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $stockIn->supplier ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                            {{ $stockIn->notes ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <form action="{{ route('stock-ins.destroy', $stockIn) }}" 
                                  method="POST" 
                                  class="inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus stock masuk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-100 rounded-lg transition-all" 
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                                <p class="text-xl font-bold text-gray-900 mb-2">Tidak ada data stock masuk</p>
                                <p class="text-sm text-gray-600">Mulai dengan menambahkan stock masuk baru</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($stockIns->hasPages())
        <div class="mt-6 border-t border-gray-200 pt-4">
            {{ $stockIns->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
