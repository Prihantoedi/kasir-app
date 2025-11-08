@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-4 sm:p-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center space-x-3 mb-2">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <i class="fas fa-cash-register text-indigo-600 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Transaksi Kasir</h1>
                <p class="text-gray-500 text-sm">Scan barcode atau ketik nama produk</p>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- LEFT: Produk & Keranjang -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Search Bar -->
            <div class="bg-white rounded-xl shadow-md p-4 border border-gray-100">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" id="searchProduct" placeholder="Cari produk atau scan barcode..." 
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm">
                </div>
                <p class="text-xs text-gray-500 mt-2 flex items-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    Tekan Enter setelah scan barcode atau ketik nama produk
                </p>
            </div>

            <!-- Cart Table -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-shopping-cart mr-2 text-indigo-600"></i>
                        Keranjang Belanja
                    </h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="cartTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Produk</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Qty</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Harga</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartBody" class="divide-y divide-gray-200">
                            <tr id="emptyCart">
                                <td colspan="5" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-shopping-basket text-4xl mb-3"></i>
                                        <p class="text-sm">Keranjang masih kosong</p>
                                        <p class="text-xs mt-1">Tambahkan produk untuk memulai transaksi</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Total -->
                <div class="p-4 bg-gradient-to-r from-indigo-50 to-indigo-100 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-700">Total Pembayaran:</span>
                        <span class="text-2xl font-bold text-indigo-700">
                            Rp <span id="totalAmount">0</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Pembayaran -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100 sticky top-20">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center mb-4">
                        <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                        Pembayaran
                    </h2>
                </div>

                <form id="transactionForm" action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="items" id="itemsInput">
                    <input type="hidden" name="total" id="totalInput">

                    <!-- Uang Dibayar -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-wallet mr-1"></i>
                            Uang Dibayar
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                            <input type="number" id="paid" name="paid" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-lg font-semibold" 
                                min="0" placeholder="0">
                        </div>
                    </div>

                    <!-- Kembalian -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-exchange-alt mr-1"></i>
                            Kembalian
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                            <input type="text" name="change" id="change" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-lg font-semibold" 
                                readonly>
                        </div>
                        <div id="changeStatus" class="mt-2 hidden">
                            <span id="changeBadge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium"></span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn"
                        class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold py-3 rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                        <i class="fas fa-check-circle"></i>
                        <span>Simpan Transaksi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const products = @json($products);

    const searchInput = document.getElementById('searchProduct');
    const cartBody = document.getElementById('cartBody');
    const totalEl = document.getElementById('totalAmount');
    const paidInput = document.getElementById('paid');
    const changeInput = document.getElementById('change');
    const form = document.getElementById('transactionForm');
    const itemsInput = document.getElementById('itemsInput');
    const totalInput = document.getElementById('totalInput');
    let cart = [];

    
    // Tambah produk berdasarkan pencarian

    let barcodeBuffer = '';
    let lastKeyTime = 0;
    let lastInput = '';
    let typingTimer;
    let lastAddedId = null;

    searchInput.addEventListener('keydown', (e) => {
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
            handleBarcode(barcodeBuffer);
            barcodeBuffer = '';
            return;
        }

        // Kalau user mengetik manual (lebih lambat)
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            handleManual(searchInput.value);
        }, 700);
    });
    
    function handleBarcode(code) {
        const query = code.trim().toLowerCase();
        if (!query) return;

        const found = products.find(p =>
            (p.bardcode && p.bardcode.toLowerCase() === query) ||
            (p.name && p.name.toLowerCase() === query)
        );

        if (found && lastAddedId !== found.id) {
            addToCart(found);
            lastAddedId = found.id;
            searchInput.value = ''; // kosongkan setelah scan
        }
    }

    function handleManual(queryText){
        const query = queryText.trim().toLowerCase();
        if(!query) return;

        // cari exact match nama dulu
        let found = products.find(p => p.name.toLowerCase() === query);

        // kalo ga ketemu, coba cocokin barcode exact

        if(!found){
            found = products.find(p => p.bardcode && p.bardcode === query);
        }

        // kalo belum ketemu juga, baru fallback: cari yang mirip tapi prioritas pertama

        if(!found){
            found = products.find(p => 
                (p.name && p.name.toLowerCase().includes(query)) || 
                (p.bardcode && p.bardcode.includes(query))
            );
        }

        // kalo ada hasil dan tidak sama dengan input sebelumnya
        if(found && lastInput !== found.id){
            addToCart(found);
            lastInput = found.id; // simpan biar gak nambah berkali-kali
            searchInput.select(); // blok teks biar bisa langsung ketik produk baru
        }
    }
   

    function handleSearch(){
        const query = searchInput.value.trim().toLowerCase();
        if(!query) return;

        // cari exact match nama dulu
        let found = products.find(p => p.name.toLowerCase() === query);

        // kalo ga ketemu, coba cocokin barcode exact

        if(!found){
            found = products.find(p => p.bardcode && p.bardcode === query);
        }

        // kalo belum ketemu juga, baru fallback: cari yang mirip tapi prioritas pertama

        if(!found){
            found = products.find(p => 
                (p.name && p.name.toLowerCase().includes(query)) || 
                (p.bardcode && p.bardcode.includes(query))
            );
        }

        // kalo ada hasil dan tidak sama dengan input sebelumnya
        if(found && lastInput !== found.id){
            addToCart(found);
            lastInput = found.id; // simpan biar gak nambah berkali-kali
            searchInput.select(); // blok teks biar bisa langsung ketik produk baru
        }
    }



   

    function addToCart(product) {
        const existing = cart.find(item => item.id === product.id);
        if (existing) existing.qty++;
        else cart.push({...product, qty: 1});
        renderCart();
    }

    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function updateQty(id, qty) {
        const item = cart.find(i => i.id === id);
        if (item) {
            item.qty = Math.max(1, qty);
            renderCart();
        }
    }

    function renderCart() {
        cartBody.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            cartBody.innerHTML = `
                <tr id="emptyCart">
                    <td colspan="5" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-shopping-basket text-4xl mb-3"></i>
                            <p class="text-sm">Keranjang masih kosong</p>
                            <p class="text-xs mt-1">Tambahkan produk untuk memulai transaksi</p>
                        </div>
                    </td>
                </tr>`;
        } else {
            cart.forEach(item => {
                const subtotal = item.qty * item.price;
                total += subtotal;
                cartBody.innerHTML += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">${item.name}</div>
                            ${item.bardcode ? `<div class="text-xs text-gray-500">Barcode: ${item.bardcode}</div>` : ''}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <input type="number" min="1" value="${item.qty}" 
                                onchange="updateQty(${item.id}, this.value)" 
                                class="w-20 text-center border border-gray-300 rounded-lg px-2 py-1 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-gray-700">
                            Rp ${item.price.toLocaleString('id-ID')}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">
                            Rp ${subtotal.toLocaleString('id-ID')}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button" onclick="removeItem(${item.id})" 
                                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-all">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>`;
            });
        }

        totalEl.textContent = total.toLocaleString('id-ID');
        totalInput.value = total;
        calcChange();
        updateSubmitButton();
    }

    function calcChange() {
        const paid = parseInt(paidInput.value || 0);
        const total = parseInt(totalInput.value || 0);
        const change = paid - total;
        const changeStatus = document.getElementById('changeStatus');
        const changeBadge = document.getElementById('changeBadge');
        
        if (change >= 0) {
            changeInput.value = change.toLocaleString('id-ID');
            changeInput.classList.remove('bg-red-50', 'border-red-300', 'text-red-700');
            changeInput.classList.add('bg-green-50', 'border-green-300', 'text-green-700');
            
            if (change > 0) {
                changeStatus.classList.remove('hidden');
                changeBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800';
                changeBadge.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Kembalian: Rp ' + change.toLocaleString('id-ID');
            } else {
                changeStatus.classList.add('hidden');
            }
        } else {
            changeInput.value = 'Uang kurang: Rp ' + Math.abs(change).toLocaleString('id-ID');
            changeInput.classList.remove('bg-green-50', 'border-green-300', 'text-green-700');
            changeInput.classList.add('bg-red-50', 'border-red-300', 'text-red-700');
            changeStatus.classList.remove('hidden');
            changeBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800';
            changeBadge.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> Uang pembayaran kurang';
        }
    }

    function updateSubmitButton() {
        const submitBtn = document.getElementById('submitBtn');
        if (cart.length === 0) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    paidInput.addEventListener('input', calcChange);

    form.addEventListener('submit', (e) => {
        if (cart.length === 0) {
            e.preventDefault();
            // Show nice alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'fixed top-20 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center space-x-2 animate-slide-in';
            alertDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i><span>Keranjang masih kosong! Tambahkan produk terlebih dahulu.</span>';
            document.body.appendChild(alertDiv);
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
            return;
        }
        
        const paid = parseInt(paidInput.value || 0);
        const total = parseInt(totalInput.value || 0);
        
        if (paid < total) {
            e.preventDefault();
            const alertDiv = document.createElement('div');
            alertDiv.className = 'fixed top-20 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center space-x-2 animate-slide-in';
            alertDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i><span>Uang pembayaran kurang! Silakan periksa kembali.</span>';
            document.body.appendChild(alertDiv);
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
            return;
        }
        
        itemsInput.value = JSON.stringify(cart.map(i => ({
            product_id: i.id, qty: i.qty
        })));
    });

    // Initialize
    updateSubmitButton();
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
