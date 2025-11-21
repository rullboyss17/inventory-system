@extends('layouts.inventory')

@section('title', 'Tambah Stock Masuk')
@section('page-subtitle', 'Stock Masuk')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('stock-ins.index') }}" 
           class="inline-flex items-center text-sm text-gray-600 hover:text-green-700 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Stock Masuk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Stock Masuk</h2>

            <form action="{{ route('stock-ins.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- QR Code Scanner -->
                <div class="bg-green-50 border-2 border-green-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-semibold text-green-800 flex items-center">
                            <i class="fas fa-qrcode mr-2"></i> Scan QR Code Produk
                        </label>
                        <button type="button" 
                                id="toggleScanner" 
                                class="px-3 py-1 text-xs font-medium bg-green-600 text-white rounded hover:bg-green-700 transition">
                            Buka Scanner
                        </button>
                    </div>
                    <div id="qrScanner" class="hidden mb-3">
                        <div id="reader" class="w-full mb-3"></div>
                        <p class="text-xs text-green-700 text-center">Arahkan kamera ke QR code produk</p>
                    </div>
                    <input type="text" 
                           id="qr_code_input" 
                           placeholder="Atau masukkan QR code manual"
                           class="w-full px-4 py-2 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 mt-2">
                    <button type="button" 
                            id="searchByQr" 
                            class="w-full mt-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-search mr-2"></i> Cari Produk
                    </button>
                </div>

                <!-- Produk -->
                <div>
                    <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Produk <span class="text-red-500">*</span>
                    </label>
                    <select name="product_id" 
                            id="product_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white @error('product_id') border-red-500 @enderror" 
                            required>
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" 
                                data-stock="{{ $product->stock }}"
                                data-name="{{ $product->name }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (Stok: {{ number_format($product->stock, 0, ',', '.') }})
                        </option>
                        @endforeach
                    </select>
                    <div id="productInfo" class="mt-2 p-3 bg-gray-50 rounded-lg hidden">
                        <p class="text-sm font-semibold text-gray-900" id="productName"></p>
                        <p class="text-xs text-gray-600" id="productStock"></p>
                    </div>
                    @error('product_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="quantity" 
                           id="quantity" 
                           value="{{ old('quantity') }}"
                           min="1"
                           step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('quantity') border-red-500 @enderror" 
                           placeholder="Masukkan jumlah stock masuk"
                           required>
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Masukkan jumlah barang yang masuk ke gudang</p>
                </div>

                <!-- Tanggal -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="date" 
                           id="date" 
                           value="{{ old('date', date('Y-m-d')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('date') border-red-500 @enderror" 
                           required>
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pemasok -->
                <div>
                    <label for="supplier" class="block text-sm font-medium text-gray-700 mb-2">
                        Pemasok
                    </label>
                    <input type="text" 
                           name="supplier" 
                           id="supplier" 
                           value="{{ old('supplier') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('supplier') border-red-500 @enderror" 
                           placeholder="Masukkan nama pemasok (opsional)">
                    @error('supplier')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Nama pemasok atau supplier (opsional)</p>
                </div>

                <!-- Catatan -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan
                    </label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('notes') border-red-500 @enderror" 
                              placeholder="Masukkan catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Catatan tambahan tentang stock masuk ini (opsional)</p>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('stock-ins.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-150 ease-in-out font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 shadow-sm hover:shadow">
                        <span class="flex items-center">
                            <i class="fas fa-check mr-2"></i>
                            Simpan Stock Masuk
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<!-- QR Code Scanner Library -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrcodeScanner = null;
    let isScanning = false;

    document.getElementById('toggleScanner').addEventListener('click', function() {
        const scannerDiv = document.getElementById('qrScanner');
        const toggleBtn = document.getElementById('toggleScanner');
        
        if (scannerDiv.classList.contains('hidden')) {
            scannerDiv.classList.remove('hidden');
            toggleBtn.textContent = 'Tutup Scanner';
            startScanner();
        } else {
            scannerDiv.classList.add('hidden');
            toggleBtn.textContent = 'Buka Scanner';
            stopScanner();
        }
    });

    function startScanner() {
        if (isScanning) return;
        
        html5QrcodeScanner = new Html5Qrcode("reader");
        isScanning = true;

        html5QrcodeScanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            onScanSuccess,
            onScanError
        );
    }

    function stopScanner() {
        if (html5QrcodeScanner && isScanning) {
            html5QrcodeScanner.stop().then(() => {
                isScanning = false;
            }).catch((err) => {
                console.error("Error stopping scanner:", err);
            });
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        document.getElementById('qr_code_input').value = decodedText;
        searchProductByQr(decodedText);
        stopScanner();
        document.getElementById('qrScanner').classList.add('hidden');
        document.getElementById('toggleScanner').textContent = 'Buka Scanner';
    }

    function onScanError(errorMessage) {
        // Ignore scan errors
    }

    document.getElementById('searchByQr').addEventListener('click', function() {
        const qrCode = document.getElementById('qr_code_input').value.trim();
        if (qrCode) {
            searchProductByQr(qrCode);
        }
    });

    function searchProductByQr(qrCode) {
        fetch('{{ route("products.find-by-qr") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ qr_code: qrCode })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('product_id').value = data.product.id;
                document.getElementById('product_id').dispatchEvent(new Event('change'));
                
                // Show product info
                document.getElementById('productName').textContent = data.product.name;
                document.getElementById('productStock').textContent = 'Stok: ' + data.product.stock;
                document.getElementById('productInfo').classList.remove('hidden');
                
                // Show success message
                alert('Produk ditemukan: ' + data.product.name);
            } else {
                alert('Produk tidak ditemukan dengan QR code: ' + qrCode);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mencari produk');
        });
    }

    // Update product info when select changes
    document.getElementById('product_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            document.getElementById('productName').textContent = selectedOption.dataset.name;
            document.getElementById('productStock').textContent = 'Stok: ' + selectedOption.dataset.stock;
            document.getElementById('productInfo').classList.remove('hidden');
        } else {
            document.getElementById('productInfo').classList.add('hidden');
        }
    });
</script>
@endpush
@endsection
