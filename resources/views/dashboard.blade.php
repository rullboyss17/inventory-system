@extends('layouts.inventory')

@section('title', 'Dashboard')
@section('page-subtitle', 'Dashboard')

@section('content')
<!-- Page Title -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
    <p class="text-gray-600 mt-1">Monitor your inventory at a glance</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Products Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Products</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalProduk, 0, ',', '.') }}</p>
                <p class="text-xs text-green-500 mt-1">
                    <i class="fas fa-boxes mr-1"></i> {{ $thisMonthProducts }} added this month
                </p>
            </div>
            <div class="bg-blue-50 rounded-xl p-3">
                <i class="fas fa-boxes text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stock Value Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Stock Value</p>
                <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</p>
                <p class="text-xs text-green-500 mt-1">
                    <i class="fas fa-dollar-sign mr-1"></i> {{ number_format($totalStock, 0, ',', '.') }} total units
                </p>
            </div>
            <div class="bg-green-50 rounded-xl p-3">
                <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Users Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Active Users</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalUser }}</p>
                <p class="text-xs text-green-500 mt-1">
                    <i class="fas fa-users mr-1"></i> System users
                </p>
            </div>
            <div class="bg-purple-50 rounded-xl p-3">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert and Activity Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Low Stock Alert -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i>
                Low Stock Alert
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @forelse($lowStockItems as $product)
                <div class="flex items-center p-3 bg-amber-50 rounded-lg border border-amber-200">
                    <div class="flex-shrink-0 w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-amber-600"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-sm font-medium text-amber-800">{{ $product->name }}</h3>
                        <div class="flex items-center mt-1">
                            <span class="text-xs font-medium text-amber-700">Only {{ number_format($product->stock, 0, ',', '.') }} units left</span>
                            <span class="mx-2 text-amber-500">•</span>
                            <span class="text-xs text-amber-600">Reorder suggested</span>
                        </div>
                    </div>
                    <a href="{{ route('products.show', $product) }}" class="text-amber-700 hover:text-amber-900">
                        <i class="fas fa-ellipsis-v"></i>
                    </a>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                    <p>No low stock items</p>
                </div>
                @endforelse
            </div>

            @if($lowStockProducts > 5)
            <a href="{{ route('products.index') }}?filter=low_stock" class="block w-full mt-6 py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors text-center">
                View All Low Stock Items ({{ $lowStockProducts }})
            </a>
            @endif
        </div>
    </div>

    <!-- Recent Stock Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-exchange-alt text-primary-600 mr-2"></i>
                Recent Stock Activity
            </h2>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('product-movements.index') }}" class="text-sm text-primary-600 font-medium hover:text-primary-700">
                View All
            </a>
            @else
            <a href="{{ route('stock-ins.index') }}" class="text-sm text-primary-600 font-medium hover:text-primary-700">
                View All
            </a>
            @endif
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @php
                    $recentStockIns = \App\Models\StockIn::with(['product', 'user'])
                        ->orderBy('created_at', 'desc')
                        ->limit(3)
                        ->get();
                    $recentStockOuts = \App\Models\StockOut::with(['product', 'user'])
                        ->orderBy('created_at', 'desc')
                        ->limit(2)
                        ->get();
                    $recentActivities = $recentStockIns->map(function($item) {
                        return ['type' => 'in', 'data' => $item];
                    })->merge($recentStockOuts->map(function($item) {
                        return ['type' => 'out', 'data' => $item];
                    }))->sortByDesc(function($item) {
                        return $item['data']->created_at;
                    })->take(5);
                @endphp

                @forelse($recentActivities as $activity)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 {{ $activity['type'] == 'in' ? 'bg-green-100' : 'bg-red-100' }} rounded-lg flex items-center justify-center">
                            <i class="fas fa-arrow-{{ $activity['type'] == 'in' ? 'down' : 'up' }} text-{{ $activity['type'] == 'in' ? 'green' : 'red' }}-600"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">Stock {{ $activity['type'] == 'in' ? 'In' : 'Out' }}</h3>
                            <p class="text-xs text-gray-500">{{ $activity['data']->product->name ?? 'N/A' }} • {{ number_format($activity['data']->quantity, 0, ',', '.') }} units</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">{{ $activity['data']->user->name ?? 'System' }}</p>
                        <p class="text-xs text-gray-500">{{ $activity['data']->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-gray-400 text-3xl mb-2"></i>
                    <p>No recent activity</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @if(Auth::user()->isAdmin())
        <a href="{{ route('products.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-blue-50 rounded-lg p-3 mb-2">
                <i class="fas fa-plus text-blue-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Add Product</span>
        </a>
        <a href="{{ route('product-movements.index') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-purple-50 rounded-lg p-3 mb-2">
                <i class="fas fa-exchange-alt text-purple-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Movements</span>
        </a>
        @else
        <a href="{{ route('products.index') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-blue-50 rounded-lg p-3 mb-2">
                <i class="fas fa-boxes text-blue-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Products</span>
        </a>
        <a href="{{ route('stock-ins.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-green-50 rounded-lg p-3 mb-2">
                <i class="fas fa-arrow-down text-green-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Stock In</span>
        </a>
        <a href="{{ route('stock-outs.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-red-50 rounded-lg p-3 mb-2">
                <i class="fas fa-arrow-up text-red-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Stock Out</span>
        </a>
        @endif
        <a href="{{ route('reports.index') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col items-center justify-center hover:shadow-md transition-all hover:border-primary-300">
            <div class="bg-purple-50 rounded-lg p-3 mb-2">
                <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700">Reports</span>
        </a>
    </div>
</div>
@endsection
