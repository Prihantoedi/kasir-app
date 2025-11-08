@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-100 p-3 rounded-lg">
                    <i class="fas fa-history text-indigo-600 text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Riwayat Transaksi</h1>
                    <p class="text-gray-500 text-sm">Daftar semua transaksi yang telah dilakukan</p>
                </div>
            </div>
            <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200">
                <span class="text-sm text-gray-600">Total: </span>
                <span class="font-semibold text-indigo-600">{{ $transactions->total() }} transaksi</span>
            </div>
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

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white">
                    <tr>
                        <th class="py-4 px-6 text-left font-semibold text-sm">
                            <i class="fas fa-hashtag mr-2"></i>No
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm">
                            <i class="fas fa-calendar-alt mr-2"></i>Tanggal & Waktu
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm">
                            <i class="fas fa-user mr-2"></i>Kasir
                        </th>
                        <th class="py-4 px-6 text-right font-semibold text-sm">
                            <i class="fas fa-money-bill-wave mr-2"></i>Total
                        </th>
                        <th class="py-4 px-6 text-center font-semibold text-sm">
                            <i class="fas fa-box mr-2"></i>Item
                        </th>
                        <th class="py-4 px-6 text-center font-semibold text-sm">
                            <i class="fas fa-cog mr-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-indigo-50 transition-colors duration-150">
                            <td class="py-4 px-6">
                                <span class="text-gray-600 font-medium">#{{ $loop->iteration }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col">
                                    <span class="text-gray-900 font-medium">
                                        {{ $trx->created_at->format('d M Y') }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $trx->created_at->format('H:i:s') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-indigo-100 p-2 rounded-full">
                                        <i class="fas fa-user text-indigo-600 text-xs"></i>
                                    </div>
                                    <span class="text-gray-900 font-medium">{{ $trx->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <span class="text-lg font-bold text-indigo-700">
                                    Rp {{ number_format($trx->total, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-box mr-1"></i>
                                    {{ $trx->items->count() }} item
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button 
                                    onclick="showDetails({{ $trx->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-all duration-200 hover:scale-105 shadow-sm hover:shadow-md">
                                    <i class="fas fa-eye mr-2"></i>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-inbox text-6xl mb-4"></i>
                                    <p class="text-lg font-medium text-gray-500 mb-2">Belum ada transaksi</p>
                                    <p class="text-sm">Mulai dengan membuat transaksi baru</p>
                                    <a href="{{ route('transactions.create') }}" 
                                        class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                        <i class="fas fa-plus mr-2"></i>
                                        Buat Transaksi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
        <div class="mt-6 flex justify-center">
            <div class="bg-white rounded-lg shadow-md p-2 border border-gray-100">
                {{ $transactions->links() }}
            </div>
        </div>
    @endif
</div>

<!-- Modal Detail Transaksi -->
<div id="detailModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
     onclick="if(event.target === this) closeModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all modal-content">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white p-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-receipt text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">Detail Transaksi</h2>
                        <p class="text-indigo-100 text-sm" id="modalTransactionDate"></p>
                    </div>
                </div>
                <button onclick="closeModal()" 
                        class="text-white hover:bg-white/20 p-2 rounded-lg transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
            <div id="detailContent" class="space-y-4"></div>
        </div>

        <!-- Modal Footer -->
        <div class="bg-gray-50 p-6 rounded-b-2xl border-t border-gray-200">
            <div class="flex justify-end space-x-3">
                <button onclick="closeModal()" 
                        class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                    <i class="fas fa-times mr-2"></i>Tutup
                </button>
                <button onclick="printReceipt()" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const transactions = @json($transactions->items());
    let currentTransaction = null;

    function showDetails(id) {
        const trx = transactions.find(t => t.id === id);
        if (!trx) return;
        
        currentTransaction = trx;
        const modal = document.getElementById('detailModal');
        const date = new Date(trx.created_at);
        
        // Set modal date
        document.getElementById('modalTransactionDate').textContent = 
            date.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

        // Build content
        let html = `
            <!-- Transaction Info -->
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-4 mb-4 border border-indigo-100">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Kasir</p>
                        <p class="font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-circle mr-2 text-indigo-600"></i>
                            ${trx.user.name}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">ID Transaksi</p>
                        <p class="font-semibold text-gray-900">#${trx.id}</p>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-list mr-2 text-indigo-600"></i>
                    Daftar Produk
                </h3>
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Produk</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Qty</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Harga Satuan</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            ${trx.items.map((i, idx) => `
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">${i.product.name}</div>
                                        ${i.product.bardcode ? `<div class="text-xs text-gray-500">Barcode: ${i.product.bardcode}</div>` : ''}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            ${i.quantity}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-medium text-gray-700">
                                        Rp ${parseInt(i.price).toLocaleString('id-ID')}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                        Rp ${parseInt(i.subtotal).toLocaleString('id-ID')}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-calculator mr-2 text-indigo-600"></i>
                    Ringkasan Pembayaran
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600">Total Belanja:</span>
                        <span class="font-semibold text-gray-900">Rp ${parseInt(trx.total).toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                            Uang Dibayar:
                        </span>
                        <span class="font-semibold text-green-700">Rp ${parseInt(trx.paid).toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-exchange-alt mr-2 text-blue-600"></i>
                            Kembalian:
                        </span>
                        <span class="text-xl font-bold text-indigo-700">Rp ${parseInt(trx.change).toLocaleString('id-ID')}</span>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('detailContent').innerHTML = html;
        modal.classList.remove('hidden');
        // Add animation class
        setTimeout(() => {
            modal.querySelector('.modal-content').classList.add('modal-show');
        }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('detailModal');
        const content = modal.querySelector('.modal-content');
        content.classList.remove('modal-show');
        setTimeout(() => {
            modal.classList.add('hidden');
            currentTransaction = null;
        }, 200);
    }

    function printReceipt() {
        if (!currentTransaction) return;
        window.print();
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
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

    .modal-content {
        opacity: 0;
        transform: scale(0.95);
        transition: all 0.3s ease-out;
    }

    .modal-content.modal-show {
        opacity: 1;
        transform: scale(1);
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #detailModal, #detailModal * {
            visibility: visible;
        }
        #detailModal {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white;
        }
    }
</style>
@endsection
