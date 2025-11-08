@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-4">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-100 p-3 rounded-lg">
                    <i class="fas fa-box text-indigo-600 text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Daftar Produk</h1>
                    <p class="text-gray-500 text-sm">Kelola produk dan stok barang</p>
                </div>
            </div>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg shadow-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 hover:scale-105">
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Produk
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div id="successAlert" class="mb-6 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-lg shadow-lg flex items-center justify-between animate-slide-down">
            <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-2xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('successAlert').remove()" class="text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="bg-white rounded-xl shadow-md p-4 mb-6 border border-gray-100">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" 
                       name="search" 
                       placeholder="Cari produk berdasarkan nama atau barcode..." 
                       value="{{ request('search') }}"
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <i class="fas fa-search mr-2"></i>
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition">
                    <i class="fas fa-times mr-2"></i>
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white">
                    <tr>
                        <th class="py-4 px-6 text-left font-semibold text-sm">
                            <i class="fas fa-barcode mr-2"></i>Barcode
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm">
                            <i class="fas fa-tag mr-2"></i>Nama Produk
                        </th>
                        <th class="py-4 px-6 text-right font-semibold text-sm">
                            <i class="fas fa-money-bill-wave mr-2"></i>Harga
                        </th>
                        <th class="py-4 px-6 text-center font-semibold text-sm">
                            <i class="fas fa-warehouse mr-2"></i>Stok
                        </th>
                        <th class="py-4 px-6 text-center font-semibold text-sm">
                            <i class="fas fa-cog mr-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($products as $product)
                        <tr class="hover:bg-indigo-50 transition-colors duration-150">
                            <td class="py-4 px-6">
                                @if($product->bardcode)
                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-barcode mr-1"></i>
                                        {{ $product->bardcode }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-sm italic">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <span class="text-lg font-bold text-indigo-700">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($product->stock > 10)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        {{ $product->stock }}
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('products.edit', $product->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-yellow-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-600 transition-all duration-200 hover:scale-105 shadow-sm hover:shadow-md">
                                        <i class="fas fa-edit mr-1"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirmDelete(event)">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 transition-all duration-200 hover:scale-105 shadow-sm hover:shadow-md">
                                            <i class="fas fa-trash-alt mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-box-open text-6xl mb-4"></i>
                                    <p class="text-lg font-medium text-gray-500 mb-2">
                                        @if(request('search'))
                                            Produk tidak ditemukan
                                        @else
                                            Belum ada produk
                                        @endif
                                    </p>
                                    <p class="text-sm mb-4">
                                        @if(request('search'))
                                            Coba gunakan kata kunci lain
                                        @else
                                            Mulai dengan menambahkan produk pertama
                                        @endif
                                    </p>
                                    @if(!request('search'))
                                        <a href="{{ route('products.create') }}" 
                                           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Produk
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="mt-6 flex justify-center">
            <div class="bg-white rounded-lg shadow-md p-2 border border-gray-100">
                {{ $products->links() }}
            </div>
        </div>
    @endif

    <!-- Stats Card -->
    @if(isset($totalProducts) && $totalProducts > 0)
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl shadow-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">Total Produk</p>
                        <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                    </div>
                    <i class="fas fa-box text-3xl opacity-50"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl shadow-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">Stok Tersedia</p>
                        <p class="text-2xl font-bold">{{ number_format($totalStock, 0, ',', '.') }}</p>
                    </div>
                    <i class="fas fa-warehouse text-3xl opacity-50"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl shadow-md p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm">Nilai Total</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
                    </div>
                    <i class="fas fa-money-bill-wave text-3xl opacity-50"></i>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function confirmDelete(event) {
        event.preventDefault();
        if (confirm('Yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.')) {
            event.target.closest('form').submit();
        }
        return false;
    }
</script>

<style>
    @keyframes slide-down {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    .animate-slide-down {
        animation: slide-down 0.3s ease-out;
    }
</style>
@endsection
