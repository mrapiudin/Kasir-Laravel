@extends('layouts.admin')

@section('title', 'Dashboard | MRDev Shop Admin')

@section('content')
<!-- Dashboard Header -->
<div class="mb-10 flex justify-between items-end">
    <div>
        <h2 class="text-3xl font-extrabold font-headline text-on-surface tracking-tight">Welcome, {{ Auth::user()->name }}!</h2>
        <p class="text-on-surface-variant font-body mt-1">Real-time performance metrics for your retail ecosystem.</p>
    </div>
</div>

<!-- Bento Grid Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <!-- Total Sales -->
    <div class="bg-surface-container-lowest p-6 rounded-xl relative overflow-hidden group border border-outline-variant/10">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-6xl">payments</span>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Total Sales (All Time)</p>
        <h3 class="text-4xl font-extrabold font-headline text-primary">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
        <div class="mt-4 flex items-center gap-2">
            <span class="text-xs text-slate-500">Total pendapatan kotor</span>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-surface-container-low p-6 rounded-xl group">
        <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Inventory Products</p>
        <h3 class="text-4xl font-extrabold font-headline text-on-surface">{{ number_format($totalProducts) }}</h3>
        <div class="mt-4 flex items-center gap-4">
            <span class="text-xs text-slate-500">Total unit stok produk aktif</span>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-surface-container-lowest p-6 rounded-xl group border border-outline-variant/10">
        <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Total Users</p>
        <h3 class="text-4xl font-extrabold font-headline text-on-surface">{{ $totalUsers }}</h3>
        <div class="mt-4 flex items-center gap-2">
            <span class="text-xs text-slate-500">Admin & Staff terdaftar</span>
        </div>
    </div>
</div>


<!-- Inventory Table -->
<div class="mt-10">
    <div class="flex items-center justify-between mb-6">
        <h4 class="font-headline font-extrabold text-xl">Inventory Products</h4>
        <a href="{{ route('admin.products.index') }}" class="text-primary text-sm font-semibold hover:underline flex items-center gap-1">
            View All <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
    </div>
    <div class="bg-surface-container-lowest rounded-xl overflow-hidden border border-outline-variant/10">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4">Product Name</th>
                    <th class="px-6 py-4 text-center">Category</th>
                    <th class="px-6 py-4 text-center">Stock Level</th>
                    <th class="px-6 py-4 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentProducts as $product)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                            @else
                            <div class="w-10 h-10 rounded-lg bg-surface flex justify-center items-center text-slate-300">
                                <span class="material-symbols-outlined text-xl">inventory_2</span>
                            </div>
                            @endif
                            <div>
                                <span class="text-sm font-bold text-on-surface block">{{ $product->name }}</span>
                                <span class="text-[10px] text-slate-400 mt-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded-md">{{ $product->category }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-sm font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-slate-800' }}">{{ $product->stock }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($product->stock > 5)
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full uppercase tracking-widest"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> In Stock</span>
                        @elseif($product->stock > 0)
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-full uppercase tracking-widest"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Low Stock</span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600 bg-red-50 px-2 py-1 rounded-full uppercase tracking-widest"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Out of Stock</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                        <span class="material-symbols-outlined text-3xl mb-2 block">inventory_2</span>
                        Belum ada data produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
