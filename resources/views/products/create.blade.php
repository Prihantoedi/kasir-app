@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center space-x-3 mb-2">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <i class="fas fa-plus-circle text-indigo-600 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Produk Baru</h1>
                <p class="text-gray-500 text-sm">Isi form di bawah untuk menambahkan produk baru</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag mr-2 text-indigo-600"></i>
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror"
                       placeholder="Masukkan nama produk">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Barcode -->
            <div>
                <label for="barcode" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-barcode mr-2 text-indigo-600"></i>
                    Barcode <span class="text-gray-400 text-xs">(Opsional)</span>
                </label>
                <input type="text" 
                       id="barcode" 
                       name="bardcode" 
                       value="{{ old('barcode') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('barcode') border-red-500 @enderror"
                       placeholder="Masukkan barcode produk (opsional)">
                <p class="mt-1 text-xs text-gray-500 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    Barcode digunakan untuk memudahkan pencarian dan scanning produk. 
                    <span class="font-semibold text-indigo-600 ml-1">Scanner barcode didukung!</span>
                </p>
                @error('barcode')
                    <p class="mt-1 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Harga & Stok (Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Harga -->
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2 text-indigo-600"></i>
                        Harga <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               value="{{ old('price') }}"
                               required
                               min="0"
                               step="0.01"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('price') border-red-500 @enderror"
                               placeholder="0">
                    </div>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-warehouse mr-2 text-indigo-600"></i>
                        Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="stock" 
                           name="stock" 
                           value="{{ old('stock') }}"
                           required
                           min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('stock') border-red-500 @enderror"
                           placeholder="0">
                    @error('stock')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Produk
                </button>
                <a href="{{ route('products.index') }}"
                   class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex items-start space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-lightbulb text-blue-600"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-blue-900 mb-1">Tips</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Pastikan nama produk jelas dan mudah dikenali</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Barcode akan memudahkan proses scanning saat transaksi</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                        <span>Harga dan stok dapat diubah nanti melalui menu Edit</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Barcode Scanner Support
    const barcodeInput = document.getElementById('barcode');
    let barcodeBuffer = '';
    let lastKeyTime = 0;
    let typingTimer;

    barcodeInput.addEventListener('keydown', (e) => {
        const currentTime = new Date().getTime();
        const timeDiff = currentTime - lastKeyTime;

        // Jika waktu antar huruf < 100ms, kemungkinan scanner
        if (timeDiff < 100) {
            barcodeBuffer += e.key;
        } else {
            barcodeBuffer = e.key;
        }

        lastKeyTime = currentTime;

        // Kalau scanner kirim Enter di akhir (biasanya)
        if (e.key === 'Enter') {
            e.preventDefault();
            handleBarcodeScan(barcodeBuffer);
            barcodeBuffer = '';
            return;
        }

        // Kalau user mengetik manual (lebih lambat)
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            // User typing manually, do nothing special
            barcodeBuffer = '';
        }, 500);
    });

    function handleBarcodeScan(code) {
        const cleanCode = code.trim();
        if (!cleanCode) return;

        // Set nilai barcode
        barcodeInput.value = cleanCode;
        
        // Visual feedback
        barcodeInput.classList.add('bg-green-50', 'border-green-500');
        setTimeout(() => {
            barcodeInput.classList.remove('bg-green-50', 'border-green-500');
        }, 500);

        // Auto focus ke field berikutnya (harga)
        document.getElementById('price').focus();
        
        // Show notification
        showNotification('Barcode berhasil di-scan!', 'success');
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 px-6 py-3 rounded-lg shadow-lg z-50 flex items-center space-x-2 animate-slide-in ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Auto focus barcode input on page load
    window.addEventListener('load', () => {
        // Only auto-focus if barcode field is empty
        if (!barcodeInput.value) {
            barcodeInput.focus();
        }
    });
</script>

<style>
    @keyframes slide-in {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    .animate-slide-in {
        animation: slide-in 0.3s ease-out;
    }
</style>
@endsection
