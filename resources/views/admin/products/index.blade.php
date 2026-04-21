@extends('layouts.admin')
@section('title', 'Manage Inventory | MRDev Shop Admin')
@section('content')

@if(session('success'))
<div class="mb-4 overflow-hidden rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 shadow-sm">
    <div class="flex items-start gap-3">
        <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-semibold text-emerald-950">Saved</p>
            <p class="mt-0.5 text-sm text-emerald-900/80">{{ session('success') }}</p>
        </div>
    </div>
</div>
@endif

<div class="flex justify-between items-end mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-on-surface font-headline tracking-tight">Product Inventory</h2>
        <p class="text-slate-500 mt-1">Manage and track all products in your shop.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="flex items-center gap-2 px-6 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-lg shadow-lg hover:opacity-90 transition-all active:scale-95 group">
        <span class="material-symbols-outlined text-lg">add_circle</span>
        <span class="font-headline font-bold text-sm uppercase">Add Product</span>
    </a>
</div>

<!-- Search & Fast Filters Area -->
<div class="bg-surface-container-low p-4 rounded-xl flex flex-wrap items-center gap-4 mb-6">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex-1 min-w-[300px] flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search products, SKUs..." type="text" class="px-4 py-2 bg-surface-container-lowest rounded-lg border-none ring-1 ring-outline-variant/20 focus:ring-primary w-full text-sm" />
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold">Search</button>
        @if(request('search') || request('category'))
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-surface-container-highest text-on-surface rounded-lg text-sm font-bold flex items-center">Reset</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-outline-variant/10">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline">Product</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline">SKU</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline">Category</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline">Price (IDR)</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline">Stock</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-outline text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                @forelse($products as $product)
                <tr class="hover:bg-surface-container/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div>
                                <p class="text-sm font-bold text-on-surface font-headline">{{ $product->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-mono text-on-surface-variant">{{ $product->sku }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-secondary-container/30 text-on-secondary-container text-[10px] font-bold uppercase tracking-wider rounded-full">{{ $product->category }}</span>
                    </td>
                    <td class="px-6 py-4 font-headline font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            @if($product->stock > 10)
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-xs font-semibold text-on-surface-variant">{{ $product->stock }} in stock</span>
                            @elseif($product->stock > 0)
                                <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                                <span class="text-xs font-semibold text-amber-600">{{ $product->stock }} in stock (Low)</span>
                            @else
                                <div class="w-2 h-2 rounded-full bg-error"></div>
                                <span class="text-xs font-semibold text-error">Out of Stock</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 hover:bg-secondary-container/50 text-secondary transition-all rounded-lg" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <a href="{{ route('admin.products.stock', $product->id) }}" class="px-3 py-1 text-[10px] font-bold bg-surface-container-high hover:bg-surface-container-highest rounded text-on-surface transition-all" title="Update Stock">STOCK</a>
                            <button type="button" onclick="openDeleteModal('{{ route('admin.products.destroy', $product->id) }}', '{{ addslashes($product->name) }}')" class="p-2 hover:bg-error-container/50 text-error transition-all rounded-lg" title="Delete">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-3 block">inventory_2</span>
                        <p class="font-medium">No products found</p>
                        <p class="text-xs mt-1">Start by adding a new product</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-8 py-4 border-t border-outline-variant/10 bg-surface-container-low/50">
        {{ $products->links() }}
    </div>
    @endif
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-on-surface/50 backdrop-blur-sm transition-opacity">
    <div class="relative w-full max-w-lg bg-surface-bright rounded-xl shadow-[0_20px_40px_rgba(25,28,29,0.06)] overflow-hidden border border-outline-variant/10">
        <!-- Modal Header -->
        <div class="px-8 py-6 flex items-center justify-between border-b border-outline-variant/10">
            <div>
                <h2 class="text-2xl font-extrabold font-headline text-error">Delete Product</h2>
                <p class="text-sm text-on-surface-variant" id="deleteProductName">Product Name</p>
            </div>
            <button type="button" onclick="closeDeleteModal()" class="p-2 hover:bg-surface-container rounded-full text-on-surface-variant transition-colors">
                <span class="material-symbols-outlined" data-icon="close">close</span>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="px-8 py-8">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center text-error flex-shrink-0">
                    <span class="material-symbols-outlined">warning</span>
                </div>
                <div>
                    <h3 class="font-headline text-lg font-bold text-on-surface">Confirm Deletion</h3>
                    <p class="text-on-surface-variant mt-1 text-sm leading-relaxed">
                        Are you sure you want to permanently delete <span class="font-bold" id="deleteProductNameConfirm">Product Name</span>? 
                        This action cannot be undone and will remove the item from all inventory reports.
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="px-8 py-6 bg-surface-container-low/50 flex items-center justify-end gap-3">
                <button type="button" onclick="closeDeleteModal()" class="px-6 py-2.5 text-sm font-bold text-on-surface-variant hover:bg-surface-container rounded-md transition-all">
                    Cancel
                </button>
                <button type="submit" class="px-8 py-2.5 text-sm font-bold text-white bg-error rounded-md shadow-md hover:bg-error/90 active:scale-95 transition-all">
                    Delete Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeleteModal(url, name) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteProductName').innerText = name;
        document.getElementById('deleteProductNameConfirm').innerText = name;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>

@endsection
