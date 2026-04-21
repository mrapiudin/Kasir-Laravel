@extends('layouts.staff')

@section('header')
<div class="hidden"></div>
@endsection

@section('content')
<style>
    /* === ADD TO CART BUTTON — utilitarian === */
    .add-cart-btn {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0.6rem 0.85rem;
        margin-top: 1rem;
        border: 1.5px solid #00464b;
        border-radius: 6px;
        background: transparent;
        color: #00464b;
        font-family: 'Manrope', sans-serif;
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
        overflow: hidden;
    }
    .add-cart-btn .btn-label { flex: 1; text-align: left; }
    .add-cart-btn .btn-icon {
        width: 26px;
        height: 26px;
        background: #00464b;
        color: #fff;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.15s;
        font-size: 15px;
    }
    .add-cart-btn:hover {
        background: #00464b;
        color: #fff;
    }
    .add-cart-btn:hover .btn-icon {
        background: rgba(255,255,255,0.2);
    }
    .add-cart-btn:active { opacity: 0.85; }
    .add-cart-btn:disabled {
        border-color: #bec8c9;
        color: #bec8c9;
        cursor: not-allowed;
    }
    .add-cart-btn:disabled .btn-icon {
        background: #bec8c9;
    }
    .add-cart-btn:disabled:hover {
        background: transparent;
        color: #bec8c9;
    }

    /* State: sudah di cart */
    .add-cart-btn.in-cart {
        border-color: #166534;
        color: #166534;
    }
    .add-cart-btn.in-cart .btn-icon {
        background: #166534;
    }
    .add-cart-btn.in-cart:hover {
        background: #166534;
        color: #fff;
    }

    /* === NEXT BUTTON — boxy, confident === */
    .next-cart-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0.85rem 1.1rem;
        background: #00464b;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 0.78rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .next-cart-btn:hover { background: #003a3f; }
    .next-cart-btn .arrow-box {
        width: 28px;
        height: 28px;
        border: 1.5px solid rgba(255,255,255,0.35);
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    /* Cart item slide-in */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .cart-item-anim { animation: slideIn 0.2s ease forwards; }

    /* Qty button */
    .qty-btn-normal:hover { background-color: #00464b; color: #fff; }
    .qty-btn-error:hover:not(:disabled) { background-color: #ba1a1a; color: #fff; }
</style>

<div class="flex gap-8 -mt-6">

    <!-- Left Column: Product Selection -->
    <section class="flex-[1.8]">
        <div class="mb-6">
            <a href="{{ route('staff.pembelian.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-primary transition-colors hover:-translate-x-1 duration-200">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Purchases
            </a>
        </div>

        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-4xl font-extrabold font-headline tracking-tight text-primary">Add New Purchase</h2>
                <p class="text-slate-500 mt-2 font-medium">Select items to populate the transaction cart.</p>
            </div>
            <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-full">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Inventory:</span>
                <span class="text-xs font-extrabold text-emerald-700 font-headline">Operational</span>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6" id="product-grid"></div>
    </section>

    <!-- Right Column: Cart Summary -->
    <aside class="flex-1">
        <div class="sticky top-24 space-y-6">
            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden flex flex-col border border-outline-variant/10 shadow-sm">

                <!-- Cart Header -->
                <div class="p-6 pb-5 border-b border-outline-variant/10 flex items-center justify-between">
                    <h2 class="text-xl font-extrabold font-headline text-primary tracking-tight">Your Cart</h2>
                    <span id="cart-count-badge" class="bg-primary text-on-primary text-[10px] font-black px-2.5 py-0.5 rounded-full font-headline hidden">0</span>
                </div>

                <!-- Cart Items -->
                <div class="p-6 space-y-4 overflow-y-auto no-scrollbar max-h-[320px]" id="cart-items-container">
                    <!-- Empty state -->
                    <div id="cart-empty-state" class="flex flex-col items-center justify-center py-8 text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-2 opacity-40">shopping_cart</span>
                        <p class="text-xs font-bold uppercase tracking-widest">Keranjang kosong</p>
                    </div>
                </div>

                <!-- Totals + CTA -->
                <div class="p-6 pt-5 border-t border-outline-variant/10 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Subtotal</span>
                        <span class="text-sm font-bold font-headline text-on-surface" id="subtotal-val">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Pajak (0%)</span>
                        <span class="text-sm font-bold font-headline text-slate-500" id="tax-val">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-outline-variant/10">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Grand Total</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-base font-extrabold text-primary font-headline">Rp</span>
                            <span class="text-3xl font-extrabold text-primary font-headline" id="grand-val">0</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <form action="{{ route('staff.pembelian.processCart') }}" method="POST" id="checkoutForm">
                            @csrf
                            <input type="hidden" name="cart_data" id="cartData">
                            <button type="button" onclick="processCheckout()" class="next-cart-btn">
                                <span>Next: Customer Details</span>
                                <span class="arrow-box">
                                    <span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span>
                                </span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </aside>

</div>

<script>
    /* ===== DATA PRODUK ===== */
    const originalProducts = @json($products);
    const products = originalProducts.map(p => ({
        id: p.id,
        name: p.name,
        category: p.category,
        price: Number(p.price),
        stock: Number(p.stock),
        img: p.image ? `/storage/${p.image}` : null
    }));

    /* ===== STATE ===== */
    const qty = {};       // qty sementara di kartu produk
    const cart = {};      // item yang sudah di-add ke cart
    products.forEach(p => { qty[p.id] = 0; });

    /* ===== HELPERS ===== */
    function formatRupiah(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function isLowStock(p) {
        return p.stock <= 3;
    }

    /* ===== RENDER PRODUK ===== */
    function renderProducts() {
        const grid = document.getElementById('product-grid');
        grid.innerHTML = products.map(p => {
            const q = qty[p.id];
            const low = isLowStock(p);
            const atMax = q >= p.stock;
            const atMin = q === 0;
            const overLimit = q > p.stock;
            const inCart = !!cart[p.id];
            
            const imgSrc = p.img ? p.img : 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'; 
            const imgFallback = !p.img ? `<div class="absolute inset-0 flex items-center justify-center bg-slate-100"><span class="material-symbols-outlined text-4xl text-slate-300">inventory_2</span></div>` : '';

            return `
            <div class="bg-surface-container-lowest p-6 rounded-2xl border ${low ? 'border-2 border-error/10' : 'border border-outline-variant/10'} shadow-sm transition-all hover:shadow-lg hover:shadow-slate-200/50 group" id="product-card-${p.id}">
                
                <!-- Gambar -->
                <div class="aspect-square bg-surface-container-low rounded-xl mb-4 overflow-hidden shadow-sm relative">
                    <img class="w-full h-full object-cover ${!low ? 'group-hover:scale-105 transition-transform duration-500' : ''}" src="${imgSrc}" alt="${p.name}" onerror="this.style.display='none'" />
                    ${imgFallback}
                    ${low ? `
                    <div class="absolute inset-0 bg-error/20 flex items-center justify-center">
                        <span class="bg-error text-on-error px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg">Stock Limited</span>
                    </div>` : ''}
                </div>

                <!-- Info -->
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">${p.category}</p>
                    <h3 class="font-headline font-bold text-on-surface line-clamp-2">${p.name}</h3>
                    <div class="flex justify-between items-baseline pt-2">
                        <span class="font-headline text-lg font-extrabold text-primary">${formatRupiah(p.price)}</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 ${low ? 'bg-red-50 border border-red-200 text-red-700' : 'bg-emerald-50 border border-emerald-200 text-emerald-700'} text-[10px] font-bold rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full ${low ? 'bg-red-500' : 'bg-emerald-500'} inline-block"></span>
                            Stok: ${p.stock}
                        </span>
                    </div>
                </div>

                <!-- Qty Control -->
                <div class="mt-5 flex items-center justify-between ${low ? 'bg-error-container/50' : 'bg-surface-container-low/50'} p-2 rounded-xl">
                    <button
                        class="w-10 h-10 flex items-center justify-center ${low ? 'bg-white text-error qty-btn-error' : 'bg-surface-container-lowest text-primary qty-btn-normal'} rounded-lg shadow-sm transition-all"
                        onclick="changeQty(${p.id}, -1)"
                        ${atMin ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>
                        <span class="material-symbols-outlined text-sm">remove</span>
                    </button>
                    <span class="font-headline font-bold text-on-surface px-4" id="qty-display-${p.id}">${q}</span>
                    <button
                        class="w-10 h-10 flex items-center justify-center ${low ? 'bg-white text-error qty-btn-error' : 'bg-surface-container-lowest text-primary qty-btn-normal'} rounded-lg shadow-sm transition-all"
                        onclick="changeQty(${p.id}, 1)"
                        ${atMax ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                </div>

                <!-- Warning over stock -->
                ${overLimit ? `
                <p class="text-[10px] font-bold text-error flex items-center justify-center gap-1 mt-2">
                    <span class="material-symbols-outlined text-xs">warning</span>
                    Limit ${p.stock} unit: melebihi stok
                </p>` : ''}

                <!-- Tombol Tambah ke Keranjang -->
                <button
                    onclick="addToCart(${p.id})"
                    class="add-cart-btn ${inCart ? 'in-cart' : ''}"
                    ${atMin ? 'disabled' : ''}>
                    <span class="btn-label">${inCart ? 'Update keranjang' : 'Tambah ke keranjang'}</span>
                    <span class="btn-icon">
                        <span class="material-symbols-outlined" style="font-size:15px;">${inCart ? 'check' : 'add'}</span>
                    </span>
                </button>

            </div>`;
        }).join('');
    }

    /* ===== RENDER CART ===== */
    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const emptyState = document.getElementById('cart-empty-state');
        const badge = document.getElementById('cart-count-badge');
        const items = Object.values(cart);

        const totalQty = items.reduce((s, i) => s + i.qty, 0);

        if (totalQty > 0) {
            badge.textContent = totalQty;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }

        if (items.length === 0) {
            container.innerHTML = `
                <div id="cart-empty-state" class="flex flex-col items-center justify-center py-8 text-slate-400">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-40">shopping_cart</span>
                    <p class="text-xs font-bold uppercase tracking-widest">Keranjang kosong</p>
                </div>`;
            updateTotals(0);
            return;
        }

        container.innerHTML = items.map(item => {
            const isOver = item.qty > item.stock;
            const lineTotal = item.price * item.qty;
            const imgSrc = item.img ? item.img : 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'; 
            const imgFallback = !item.img ? `<div class="w-full h-full flex items-center justify-center bg-slate-100"><span class="material-symbols-outlined text-slate-300">inventory_2</span></div>` : '';

            return `
            <div class="cart-item-anim flex items-center justify-between gap-4 ${isOver ? 'bg-red-50 border border-red-100 p-3 rounded-xl' : ''}">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 ${isOver ? 'bg-white' : 'bg-surface-container'} rounded-xl overflow-hidden shadow-sm flex-shrink-0 relative">
                        <img class="w-full h-full object-cover" src="${imgSrc}" alt="${item.name}" onerror="this.style.display='none'" />
                        ${imgFallback}
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-on-surface text-sm line-clamp-1">${item.name}</h4>
                        <p class="text-[10px] ${isOver ? 'text-error' : 'text-slate-400'} font-bold uppercase tracking-tighter mt-0.5">
                            ${item.qty} × ${formatRupiah(item.price)}
                        </p>
                        ${isOver ? `
                        <span class="inline-flex items-center gap-1 mt-1 text-[9px] font-bold text-error">
                            <span class="material-symbols-outlined text-[11px]">warning</span>
                            Melebihi stok (maks. ${item.stock})
                        </span>` : ''}
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-headline font-bold text-primary text-sm whitespace-nowrap">${formatRupiah(lineTotal)}</span>
                    <button onclick="removeFromCart(${item.id})"
                        class="w-7 h-7 flex items-center justify-center text-slate-400 hover:text-error hover:bg-red-50 rounded-lg transition-all">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </div>
            </div>`;
        }).join('');

        const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
        updateTotals(subtotal);
    }

    function updateTotals(subtotal) {
        // Backend handles tax=0 currently. We keep tax logic at 0 here to match.
        const tax = 0; 
        const grand = subtotal + tax;
        document.getElementById('subtotal-val').textContent = formatRupiah(subtotal);
        document.getElementById('tax-val').textContent = formatRupiah(tax);
        document.getElementById('grand-val').textContent = Math.round(grand).toLocaleString('id-ID');
    }

    /* ===== ACTIONS ===== */
    function changeQty(id, delta) {
        const p = products.find(x => x.id === id);
        qty[id] = Math.max(0, Math.min(qty[id] + delta, p.stock));
        renderProducts();
    }

    function addToCart(id) {
        if (qty[id] === 0) return;
        const p = products.find(x => x.id === id);
        cart[id] = { ...p, qty: qty[id] };
        renderProducts();
        renderCart();
    }

    function removeFromCart(id) {
        delete cart[id];
        qty[id] = 0;
        renderProducts();
        renderCart();
    }

    function processCheckout() {
        const itemsArray = Object.values(cart);
        if (itemsArray.length === 0) {
            alert('Keranjang belanja masih kosong!');
            return;
        }
        document.getElementById('cartData').value = JSON.stringify(itemsArray);
        document.getElementById('checkoutForm').submit();
    }

    /* ===== INIT ===== */
    renderProducts();
    renderCart();
</script>
@endsection
