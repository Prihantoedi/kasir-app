@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6 text-center">📜 Riwayat Transaksi</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">#</th>
                    <th class="py-3 px-4 text-left">Tanggal</th>
                    <th class="py-3 px-4 text-left">Kasir</th>
                    <th class="py-3 px-4 text-right">Total</th>
                    <th class="py-3 px-4 text-center">Item</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($transactions as $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4">{{ $trx->created_at->format('d M Y H:i') }}</td>
                        <td class="py-3 px-4">{{ $trx->user->name }}</td>
                        <td class="py-3 px-4 text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">{{ $trx->items->count() }}</td>
                        <td class="py-3 px-4 text-center">
                            <button 
                                class="text-indigo-600 hover:text-indigo-800 font-semibold"
                                onclick="showDetails({{ $trx->id }})">
                                Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500">
                            Belum ada transaksi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg max-w-lg w-full p-6">
        <h2 class="text-xl font-bold mb-4">Detail Transaksi</h2>
        <div id="detailContent" class="text-sm mb-4"></div>
        <div class="text-right">
            <button onclick="closeModal()" 
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    const transactions = @json($transactions);

    function showDetails(id) {
        const trx = transactions.find(t => t.id === id);
        if (!trx) return;

        let html = `
            <p><strong>Tanggal:</strong> ${new Date(trx.created_at).toLocaleString('id-ID')}</p>
            <p><strong>Kasir:</strong> ${trx.user.name}</p>
            <hr class="my-2">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-1 text-left">Produk</th>
                        <th class="p-1 text-center">Qty</th>
                        <th class="p-1 text-right">Harga</th>
                        <th class="p-1 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${trx.items.map(i => `
                        <tr>
                            <td class="p-1">${i.product.name}</td>
                            <td class="p-1 text-center">${i.quantity}</td>
                            <td class="p-1 text-right">${i.price.toLocaleString('id-ID')}</td>
                            <td class="p-1 text-right">${i.subtotal.toLocaleString('id-ID')}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            <hr class="my-2">
            <p class="text-right font-semibold">Total: Rp ${trx.total.toLocaleString('id-ID')}</p>
            <p class="text-right text-sm text-gray-500">Dibayar: Rp ${trx.paid.toLocaleString('id-ID')}</p>
            <p class="text-right text-sm text-gray-500">Kembalian: Rp ${trx.change.toLocaleString('id-ID')}</p>
        `;

        document.getElementById('detailContent').innerHTML = html;
        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>
@endsection
