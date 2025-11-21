@extends('layouts.inventory')

@section('title', 'Laporan Inventori')
@section('page-subtitle', 'Laporan')

@section('content')
<!-- Page Title -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Laporan Inventori</h1>
    <p class="text-gray-600 mt-1">Analisis dan statistik inventori Anda</p>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
            <input type="date" 
                   name="date_from" 
                   value="{{ $dateFrom }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
            <input type="date" 
                   name="date_to" 
                   value="{{ $dateTo }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" 
                    class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg shadow-sm hover:shadow transition-all">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            <a href="{{ route('reports.index') }}" 
               class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-all">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Overview Statistics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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

    <!-- Total Stok -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Stok</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalStock, 0, ',', '.') }}</p>
            </div>
            <div class="bg-green-50 rounded-xl p-3">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Nilai Inventori -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Nilai Inventori</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-yellow-50 rounded-xl p-3">
                <i class="fas fa-dollar-sign text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stok Rendah -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Stok Rendah</p>
                <p class="text-3xl font-bold text-gray-900">{{ $lowStockProducts }}</p>
            </div>
            <div class="bg-red-50 rounded-xl p-3">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stock Movement Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-arrow-down text-green-600 mr-2"></i> Stock Masuk
        </h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Transaksi:</span>
                <span class="font-bold text-gray-900">{{ $totalStockIns }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Total Quantity:</span>
                <span class="font-bold text-gray-900">{{ number_format($totalStockInQuantity, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between border-t pt-2">
                <span class="text-gray-600">Periode Terpilih:</span>
                <span class="font-bold text-green-600">{{ $stockInsInPeriod }} transaksi</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Quantity Periode:</span>
                <span class="font-bold text-green-600">{{ number_format($stockInQuantityInPeriod, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-arrow-up text-red-600 mr-2"></i> Stock Keluar
        </h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Transaksi:</span>
                <span class="font-bold text-gray-900">{{ $totalStockOuts }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Total Quantity:</span>
                <span class="font-bold text-gray-900">{{ number_format($totalStockOutQuantity, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between border-t pt-2">
                <span class="text-gray-600">Periode Terpilih:</span>
                <span class="font-bold text-red-600">{{ $stockOutsInPeriod }} transaksi</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Quantity Periode:</span>
                <span class="font-bold text-red-600">{{ number_format($stockOutQuantityInPeriod, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-chart-line text-primary-600 mr-2"></i> Net Pergerakan
        </h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Net:</span>
                <span class="font-bold {{ $netMovement >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $netMovement >= 0 ? '+' : '' }}{{ number_format($netMovement, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between border-t pt-2">
                <span class="text-gray-600">Periode Terpilih:</span>
                <span class="font-bold {{ $netMovementInPeriod >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $netMovementInPeriod >= 0 ? '+' : '' }}{{ number_format($netMovementInPeriod, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Low Stock Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-amber-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i> Produk Stok Rendah
            </h3>
            <p class="text-sm text-gray-600 mt-1">Produk dengan stok kurang dari 10 unit</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Stok</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($lowStockItems as $product)
                        <tr class="hover:bg-yellow-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $product->name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ number_format($product->stock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                                <p>Tidak ada produk dengan stok rendah</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Out of Stock Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-red-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-times-circle text-red-500 mr-2"></i> Produk Habis
            </h3>
            <p class="text-sm text-gray-600 mt-1">Produk dengan stok 0 unit</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Stok</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($outOfStockItems as $product)
                        <tr class="hover:bg-red-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $product->name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">
                                    0
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">
                                <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                                <p>Tidak ada produk yang habis</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Top Products by Value -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    <div class="border-b border-gray-200 px-6 py-4 bg-primary-50">
        <h3 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-trophy text-primary-600 mr-2"></i> Top 10 Produk Berdasarkan Nilai
        </h3>
        <p class="text-sm text-gray-600 mt-1">Produk dengan nilai inventori tertinggi</p>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Stok</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Harga</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nilai Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($topProductsByValue as $index => $product)
                    <tr class="hover:bg-primary-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($product->stock, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-primary-600">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Monthly Statistics Chart -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    <div class="border-b border-gray-200 px-6 py-4 bg-blue-50">
        <h3 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fas fa-chart-bar text-blue-600 mr-2"></i> Statistik Bulanan (6 Bulan Terakhir)
        </h3>
        <p class="text-sm text-gray-600 mt-1">Grafik pergerakan stok masuk dan keluar</p>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Bulan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Stock Masuk</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Stock Keluar</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Net</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($monthlyStats as $stat)
                    <tr class="hover:bg-blue-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $stat['month'] }}</td>
                        <td class="px-6 py-4 text-sm text-green-600 font-medium">{{ number_format($stat['stock_in'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-medium">{{ number_format($stat['stock_out'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold {{ ($stat['stock_in'] - $stat['stock_out']) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ ($stat['stock_in'] - $stat['stock_out']) >= 0 ? '+' : '' }}{{ number_format($stat['stock_in'] - $stat['stock_out'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Top Suppliers and Destinations -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top Suppliers -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-green-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-truck text-green-600 mr-2"></i> Top 10 Pemasok
            </h3>
            <p class="text-sm text-gray-600 mt-1">Berdasarkan periode terpilih</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Pemasok</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Total Quantity</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($topSuppliers as $index => $supplier)
                        <tr class="hover:bg-green-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ $supplier->supplier }}</td>
                            <td class="px-4 py-3 text-sm text-green-600 font-medium">{{ number_format($supplier->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">
                                <i class="fas fa-inbox text-gray-400 text-2xl mb-2"></i>
                                <p>Tidak ada data pemasok</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Destinations -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-red-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i> Top 10 Tujuan
            </h3>
            <p class="text-sm text-gray-600 mt-1">Berdasarkan periode terpilih</p>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tujuan</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Total Quantity</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($topDestinations as $index => $destination)
                        <tr class="hover:bg-red-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ $destination->destination }}</td>
                            <td class="px-4 py-3 text-sm text-red-600 font-medium">{{ number_format($destination->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">
                                <i class="fas fa-inbox text-gray-400 text-2xl mb-2"></i>
                                <p>Tidak ada data tujuan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
