@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center space-x-3 mb-2">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <i class="fas fa-chart-line text-indigo-600 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-500 text-sm">Ringkasan aktivitas dan statistik penjualan</p>
            </div>
        </div>
    </div>

    <!-- Sales Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Penjualan Hari Ini -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm mb-1">Penjualan Hari Ini</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($salesToday, 0, ',', '.') }}</p>
                    <p class="text-green-100 text-xs mt-1">
                        <i class="fas fa-shopping-cart mr-1"></i>
                        {{ $transactionsToday }} transaksi
                    </p>
                </div>
                <i class="fas fa-calendar-day text-4xl opacity-50"></i>
            </div>
        </div>

        <!-- Penjualan Bulan Ini -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Penjualan Bulan Ini</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($salesThisMonth, 0, ',', '.') }}</p>
                    <p class="text-blue-100 text-xs mt-1 flex items-center">
                        @if($salesGrowth > 0)
                            <i class="fas fa-arrow-up mr-1"></i>
                            <span class="text-green-200">+{{ number_format($salesGrowth, 1) }}%</span>
                        @elseif($salesGrowth < 0)
                            <i class="fas fa-arrow-down mr-1"></i>
                            <span class="text-red-200">{{ number_format($salesGrowth, 1) }}%</span>
                        @else
                            <i class="fas fa-minus mr-1"></i>
                            <span>0%</span>
                        @endif
                        vs bulan lalu
                    </p>
                </div>
                <i class="fas fa-calendar-alt text-4xl opacity-50"></i>
            </div>
        </div>

        <!-- Rata-rata Transaksi -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm mb-1">Rata-rata Transaksi</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($avgTransactionThisMonth, 0, ',', '.') }}</p>
                    <p class="text-purple-100 text-xs mt-1">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Bulan ini
                    </p>
                </div>
                <i class="fas fa-dollar-sign text-4xl opacity-50"></i>
            </div>
        </div>

        <!-- Total Transaksi Bulan Ini -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm mb-1">Total Transaksi</p>
                    <p class="text-3xl font-bold">{{ number_format($transactionsThisMonth, 0, ',', '.') }}</p>
                    <p class="text-orange-100 text-xs mt-1">
                        <i class="fas fa-receipt mr-1"></i>
                        Bulan ini
                    </p>
                </div>
                <i class="fas fa-file-invoice text-4xl opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-chart-area mr-2 text-indigo-600"></i>
                    Grafik Penjualan (7 Hari Terakhir)
                </h2>
            </div>
            <div class="h-64 flex items-end justify-between gap-2">
                @php
                    $maxSales = max(array_column($salesChartData, 'sales'));
                    $maxHeight = $maxSales > 0 ? $maxSales : 1;
                @endphp
                @foreach($salesChartData as $data)
                    <div class="flex-1 flex flex-col items-center min-w-0">
                        <div class="w-full bg-indigo-100 rounded-t-lg relative group cursor-pointer" 
                             style="height: {{ $data['sales'] > 0 ? (($data['sales'] / $maxHeight) * 100) : 5 }}%; min-height: 5px;"
                             title="Rp {{ number_format($data['sales'], 0, ',', '.') }}">
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover:block bg-gray-800 text-white text-xs px-2 py-1 rounded whitespace-nowrap z-10">
                                Rp {{ number_format($data['sales'], 0, ',', '.') }}
                            </div>
                            <div class="w-full h-full bg-gradient-to-t from-indigo-600 to-indigo-500 rounded-t-lg transition-all hover:from-indigo-700 hover:to-indigo-600"></div>
                        </div>
                        <p class="text-xs text-gray-600 mt-2 text-center truncate w-full">{{ $data['date'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-4">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-indigo-600"></i>
                    Informasi Cepat
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-box mr-2 text-blue-500"></i>
                            Total Produk
                        </span>
                        <span class="font-semibold text-gray-900">{{ $totalProducts }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-users mr-2 text-green-500"></i>
                            Total Kasir
                        </span>
                        <span class="font-semibold text-gray-900">{{ $totalCashiers }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-warehouse mr-2 text-purple-500"></i>
                            Nilai Inventori
                        </span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</span>
                    </div>
                    @if($outOfStockProducts > 0)
                        <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                            <span class="text-red-600 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Produk Habis
                            </span>
                            <span class="font-semibold text-red-600">{{ $outOfStockProducts }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-trophy mr-2 text-yellow-600"></i>
                    Produk Terlaris (30 Hari Terakhir)
                </h2>
            </div>
            <div class="p-4">
                @if($topProducts->count() > 0)
                    <div class="space-y-3">
                        @foreach($topProducts as $index => $product)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-indigo-100 w-8 h-8 rounded-full flex items-center justify-center font-bold text-indigo-600 text-sm">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">
                                            Terjual: {{ number_format($product->total_sold, 0, ',', '.') }} unit
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-indigo-700">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-box-open text-4xl mb-2"></i>
                        <p class="text-sm">Belum ada data penjualan</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Low Stock Products -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2 text-orange-600"></i>
                    Stok Menipis
                </h2>
            </div>
            <div class="p-4">
                @if($lowStockProducts->count() > 0)
                    <div class="space-y-3">
                        @foreach($lowStockProducts as $product)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-orange-100 w-8 h-8 rounded-full flex items-center justify-center">
                                        <i class="fas fa-box text-orange-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($product->stock > 0)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            {{ $product->stock }} unit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($lowStockProducts->count() >= 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                Lihat semua produk <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-check-circle text-4xl mb-2 text-green-500"></i>
                        <p class="text-sm">Semua produk stoknya aman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-clock mr-2 text-indigo-600"></i>
                Transaksi Terbaru
            </h2>
            <a href="{{ route('transactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                Lihat semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-6 text-left text-xs font-semibold text-gray-700">Tanggal</th>
                        <th class="py-3 px-6 text-left text-xs font-semibold text-gray-700">Kasir</th>
                        <th class="py-3 px-6 text-right text-xs font-semibold text-gray-700">Total</th>
                        <th class="py-3 px-6 text-center text-xs font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-6">
                                <div class="text-sm text-gray-900">{{ $transaction->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $transaction->created_at->format('H:i:s') }}</div>
                            </td>
                            <td class="py-3 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-indigo-100 p-1.5 rounded-full">
                                        <i class="fas fa-user text-indigo-600 text-xs"></i>
                                    </div>
                                    <span class="text-sm text-gray-900">{{ $transaction->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-6 text-right">
                                <span class="text-sm font-semibold text-indigo-700">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('transactions.index') }}" 
                                   class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-eye mr-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-400">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p class="text-sm">Belum ada transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
