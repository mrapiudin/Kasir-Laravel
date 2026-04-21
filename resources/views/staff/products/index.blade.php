@extends('layouts.staff')

@section('header')
<h1 class="text-2xl font-bold font-headline text-on-surface">Data Produk & Stok</h1>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-0">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">PRODUK</th>
                    <th class="px-6 py-4 font-semibold">KATEGORI</th>
                    <th class="px-6 py-4 font-semibold">HARGA JUAL</th>
                    <th class="px-6 py-4 font-semibold text-center">STOK</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="w-12 h-12 rounded-lg object-cover bg-slate-100">
                            @else
                            <div class="w-12 h-12 rounded-lg bg-slate-100 flex justify-center items-center">
                                <span class="material-symbols-outlined text-slate-300">inventory_2</span>
                            </div>
                            @endif
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-800">{{ $product->name }}</span>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 mt-0.5">SKU: {{ $product->sku }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-600">
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-semibold">{{ $product->category }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ $product->stock > 0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                        Belum ada data produk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
