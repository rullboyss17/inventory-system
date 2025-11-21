@extends('layouts.inventory')

@section('title', 'Detail Produk')
@section('page-subtitle', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('products.index') }}" 
           class="inline-flex items-center text-sm text-gray-600 hover:text-primary-700 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Produk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-200">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">ID Produk: #{{ $product->id }} | QR Code: {{ $product->qr_code }}</p>
                </div>
                <div>
                    @if($product->stock == 0)
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Stok Habis
                        </span>
                    @elseif($product->stock < 10)
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Stok Rendah
                        </span>
                    @else
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Tersedia
                        </span>
                    @endif
                </div>
            </div>

            <!-- Product Information Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Stok Card -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Stok Tersedia</p>
                            <p class="text-3xl font-bold text-gray-900">{{ number_format($product->stock, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">unit</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-4">
                            <i class="fas fa-boxes text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Harga Card -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Harga per Unit</p>
                            <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">per unit</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-4">
                            <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Nilai Stok -->
            <div class="bg-primary-50 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary-600 mb-1">Total Nilai Stok</p>
                        <p class="text-3xl font-bold text-primary-900">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</p>
                        <p class="text-xs text-primary-600 mt-1">Stok × Harga</p>
                    </div>
                    <div class="bg-primary-100 rounded-full p-4">
                        <i class="fas fa-chart-line text-primary-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-qrcode text-primary-600 mr-2"></i> QR Code Produk
                </h4>
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="bg-white p-4 rounded-lg border-2 border-gray-200">
                        {!! $product->getQrCodeImage() !!}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-700 mb-2">Kode QR:</p>
                        <p class="text-lg font-mono font-bold text-gray-900 mb-4">{{ $product->qr_code }}</p>
                        <p class="text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Gunakan QR code ini untuk memindai produk saat melakukan stock masuk atau keluar.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tambahan</h4>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">QR Code</dt>
                        <dd class="mt-1 text-sm font-mono text-gray-900">
                            {{ $product->qr_code }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $product->created_at->format('d M Y, H:i') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Terakhir Diperbarui</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $product->updated_at->format('d M Y, H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-4 mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('products.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-150 ease-in-out font-medium">
                    Kembali
                </a>
                <a href="{{ route('products.edit', $product) }}" 
                   class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition duration-150 ease-in-out inline-flex items-center shadow-sm hover:shadow">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Produk
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
