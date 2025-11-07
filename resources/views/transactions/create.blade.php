@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6 text-center">🧾 Transaksi Kasir</h1>

    <div class="grid md:grid-cols-3 gap-4">
        <!-- LEFT: Produk -->
        <div class="md:col-span-2 bg-white rounded-2xl shadow p-4">
            <input type="text" id="searchProduct" placeholder="Cari produk..." 
                class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-3 focus:ring-2 focus:ring-indigo-400">

            <table class="w-full text-sm text-left border-collapse" id="cartTable">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2">Nama</th>
                        <th class="p-2 text-center">Qty</th>
                        <th class="p-2 text-right">Harga</th>
                        <th class="p-2 text-right">Subtotal</th>
                        <th class="p-2 text-center">🗑️</th>
                    </tr>
                </thead>
                <tbody id="cartBody"></tbody>
            </table>

            <div class="text-right mt-3">
                <p class="text-lg font-semibold">Total: Rp <span id="totalAmount">0</span></p>
            </div>
        </div>

        <!-- RIGHT: Pembayaran -->
        <div class="bg-white rounded-2xl shadow p-4">
            <form id="transactionForm" action="{{ route('transactions.store') }}" method="POST">
            {{-- <form id="transactionForm"> --}}
                @csrf
                <input type="hidden" name="items" id="itemsInput">
                <input type="hidden" name="total" id="totalInput">

                {{-- <label class="block text-sm font-medium mb-1">Pelanggan (Opsional)</label>
                <select name="customer_id" class="w-full border-gray-300 rounded-lg mb-3">
                    <option value="">-- Pilih Pelanggan --</option>
                    <option value="1">Aqua Mineral 1500ml</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select> --}}

                <label class="block text-sm font-medium mb-1">Uang Dibayar</label>
                <input type="number" id="paid" name="paid" 
                    class="w-full border-gray-300 rounded-lg mb-3 px-3 py-2" min="0">

                <label class="block text-sm font-medium mb-1">Kembalian</label>
                <input type="text" name="change" id="change" class="w-full border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>

                <button type="submit"
                    class="mt-4 w-full bg-indigo-600 text-white font-semibold rounded-lg py-2 hover:bg-indigo-700 transition">
                    Simpan Transaksi
                </button>
            </form>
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

        cart.forEach(item => {
            const subtotal = item.qty * item.price;
            total += subtotal;
            cartBody.innerHTML += `
                <tr>
                    <td class="p-2">${item.name}</td>
                    <td class="p-2 text-center">
                        <input type="number" min="1" value="${item.qty}" 
                            onchange="updateQty(${item.id}, this.value)" 
                            class="w-16 text-center border rounded">
                    </td>
                    <td class="p-2 text-right">${item.price.toLocaleString()}</td>
                    <td class="p-2 text-right">${subtotal.toLocaleString()}</td>
                    <td class="p-2 text-center"><button type="button" onclick="removeItem(${item.id})" class="text-red-500">✖</button></td>
                </tr>`;
        });

        totalEl.textContent = total.toLocaleString();
        totalInput.value = total;
        calcChange();
    }

    function calcChange() {
        const paid = parseInt(paidInput.value || 0);
        const total = parseInt(totalInput.value || 0);
        const change = paid - total;
        changeInput.value = change >= 0 ? change.toString() : '-';
    }

    paidInput.addEventListener('input', calcChange);

    form.addEventListener('submit', (e) => {
        if (cart.length === 0) {
            alert('Keranjang masih kosong!');
            e.preventDefault();
            return;
        }
        itemsInput.value = JSON.stringify(cart.map(i => ({
            product_id: i.id, qty: i.qty
        })));
    });
</script>


@endsection
