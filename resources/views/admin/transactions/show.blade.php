@extends('layouts.admin')
@section('title', 'Detail Transaksi | MRDev Shop Admin')
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.transactions.index') }}" class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div>
            <h2 class="text-3xl font-extrabold font-headline text-on-surface tracking-tight">Detail Transaksi</h2>
            <p class="text-on-surface-variant mt-1">{{ $transaction->invoice_no }}</p>
        </div>
    </div>
    <span class="px-4 py-1.5 text-xs font-bold uppercase tracking-widest rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 shadow-sm">
        {{ ucfirst($transaction->status) }}
    </span>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="md:col-span-2 space-y-6">
        <!-- Rincian Produk -->
        <div class="bg-surface-container-lowest rounded-xl overflow-hidden border border-outline-variant/10 shadow-sm">
            <div class="p-5 border-b border-outline-variant/10 bg-slate-50">
                <h3 class="font-bold font-headline text-slate-800 text-lg">Item Pembelian</h3>
            </div>
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3 text-center">Qty</th>
                        <th class="px-5 py-3 text-right">Harga</th>
                        <th class="px-5 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transaction->items as $item)
                    <tr>
                        <td class="px-5 py-4">
                            <span class="block font-bold text-sm text-slate-800">{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</span>
                        </td>
                        <td class="px-5 py-4 text-center text-sm font-medium text-slate-600">{{ $item->qty }}</td>
                        <td class="px-5 py-4 text-right text-sm text-slate-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-right text-sm font-bold font-headline text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rincian dan Total -->
    <div class="space-y-6">
        <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/10 shadow-sm">
            <h3 class="font-bold font-headline text-slate-800 border-b border-slate-100 pb-3 mb-4">Informasi</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Tanggal Waktu</span>
                    <span class="font-medium text-slate-800">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kasir Bertugas</span>
                    <span class="font-medium text-slate-800">{{ $transaction->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Pelanggan</span>
                    <span class="font-medium text-slate-800">{{ $transaction->customer ? $transaction->customer->name : 'Pelanggan Umum' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Poin Didapat</span>
                    <span class="font-medium text-emerald-600">+ {{ $transaction->points_earned }} pts</span>
                </div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/10 shadow-sm">
            <h3 class="font-bold font-headline text-slate-800 border-b border-slate-100 pb-3 mb-4">Rincian Pembayaran</h3>
            <div class="space-y-2 text-sm mb-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">Subtotal</span>
                    <span class="font-bold text-slate-800">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                <!-- Jika ada penggunaan diskon poin member -->
                @if($transaction->discount_amount > 0)
                <div class="flex justify-between text-primary">
                    <span>Diskon ({{ $transaction->discount_points }} pts)</span>
                    <span class="font-bold">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
            
            <div class="flex justify-between items-end pt-4 border-t border-slate-200 mb-4">
                <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Akhir</span>
                <span class="text-2xl font-black font-headline text-primary">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-lg space-y-1 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Uang Diterima</span>
                    <span class="font-bold text-slate-700">Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kembalian</span>
                    <span class="font-bold text-slate-700">Rp {{ number_format($transaction->payment_amount - $transaction->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
