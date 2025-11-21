@extends('layouts.inventory')

@section('title', 'Pergerakan Produk')
@section('page-subtitle', 'Pergerakan Produk')

@section('content')
<!-- Page Title -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Pergerakan Produk</h1>
    <p class="text-gray-600 mt-1">Monitor semua pergerakan stok masuk dan keluar</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Produk -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Produk</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalProducts }}</p>
            </div>
            <div class="bg-blue-50 rounded-xl p-3">
                <i class="fas fa-boxes text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Stock Masuk -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Stock Masuk</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalStockInQuantity, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $totalStockIns }} transaksi</p>
            </div>
            <div class="bg-green-50 rounded-xl p-3">
                <i class="fas fa-arrow-down text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Stock Keluar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Stock Keluar</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalStockOutQuantity, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $totalStockOuts }} transaksi</p>
            </div>
            <div class="bg-red-50 rounded-xl p-3">
                <i class="fas fa-arrow-up text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Net Movement -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Net Pergerakan</p>
                <p class="text-3xl font-bold {{ $netMovement >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $netMovement >= 0 ? '+' : '' }}{{ number_format($netMovement, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-purple-50 rounded-xl p-3">
                <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <form method="GET" action="{{ route('product-movements.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
            <input type="date" 
                   name="date_from" 
                   value="{{ request('date_from') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
            <input type="date" 
                   name="date_to" 
                   value="{{ request('date_to') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" 
                    class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg shadow-sm hover:shadow transition-all">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            @if(request('date_from') || request('date_to'))
            <a href="{{ route('product-movements.index') }}" 
               class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-all">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Stock In and Stock Out Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Stock In Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-green-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fas fa-arrow-down text-green-600 mr-2"></i> Stock Masuk
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">Riwayat barang yang masuk ke gudang</p>
                </div>
                <a href="{{ route('stock-ins.create') }}" 
                   class="inline-flex items-center px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow-sm hover:shadow transition-all">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Pemasok</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($stockIns as $stockIn)
                        <tr class="hover:bg-green-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                {{ $stockIn->date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">
                                {{ $stockIn->product->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">
                                    +{{ number_format($stockIn->quantity, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $stockIn->supplier ?? '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-inbox text-gray-400 text-3xl mb-2"></i>
                                    <p>Tidak ada data stock masuk</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($stockIns->hasPages())
            <div class="mt-4 border-t border-gray-200 pt-4">
                {{ $stockIns->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Stock Out Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-red-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fas fa-arrow-up text-red-600 mr-2"></i> Stock Keluar
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">Riwayat barang yang keluar dari gudang</p>
                </div>
                <a href="{{ route('stock-outs.create') }}" 
                   class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg shadow-sm hover:shadow transition-all">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tujuan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($stockOuts as $stockOut)
                        <tr class="hover:bg-red-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                {{ $stockOut->date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">
                                {{ $stockOut->product->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">
                                    -{{ number_format($stockOut->quantity, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $stockOut->destination ?? '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-inbox text-gray-400 text-3xl mb-2"></i>
                                    <p>Tidak ada data stock keluar</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($stockOuts->hasPages())
            <div class="mt-4 border-t border-gray-200 pt-4">
                {{ $stockOuts->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
