@extends('layouts.staff')

@section('header')
<h1 class="text-2xl font-bold font-headline text-on-surface">Dashboard</h1>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center items-center">
        <span class="material-symbols-outlined text-4xl text-primary mb-2">point_of_sale</span>
        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Transaksi Hari Ini</h3>
        <p class="text-3xl font-black font-headline text-slate-800">{{ $todayTransactions }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center items-center">
        <span class="material-symbols-outlined text-4xl text-primary mb-2">account_balance_wallet</span>
        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Pemasukan Hari Ini</h3>
        <p class="text-3xl font-black font-headline text-slate-800">Rp {{ number_format($todaySales, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center items-center">
        <span class="material-symbols-outlined text-4xl text-primary mb-2">receipt_long</span>
        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Transaksi</h3>
        <p class="text-3xl font-black font-headline text-slate-800">{{ $totalTransactions }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center items-center">
        <span class="material-symbols-outlined text-4xl text-primary mb-2">inventory_2</span>
        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Total Stok Produk</h3>
        <p class="text-3xl font-black font-headline text-slate-800">{{ $totalProducts }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
        <h3 class="font-bold text-lg text-slate-800 font-headline">Transaksi Terakhir</h3>
        <a href="{{ route('staff.pembelian.index') }}" class="text-sm font-semibold text-primary hover:text-teal-700">Lihat Semua</a>
    </div>
    <div class="p-0">
        @if($recentTransactions->count() > 0)
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">TANGGAL</th>
                    <th class="px-6 py-4 font-semibold">INVOICE</th>
                    <th class="px-6 py-4 font-semibold">PELANGGAN</th>
                    <th class="px-6 py-4 font-semibold">TOTAL</th>
                    <th class="px-6 py-4 font-semibold text-center">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentTransactions as $trx)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-primary">{{ $trx->invoice_no }}</td>
                    <td class="px-6 py-4">
                        @if($trx->customer)
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary scale-75" style="font-variation-settings: 'FILL' 1;">stars</span>
                                <span class="text-sm font-semibold text-slate-800">{{ $trx->customer->name }}</span>
                            </div>
                        @else
                            <span class="text-sm font-medium text-slate-500">Non Member</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('staff.pembelian.show', $trx->id) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[16px]">visibility</span> Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="p-8 text-center text-slate-500">
            <span class="material-symbols-outlined text-4xl mb-2 opacity-50">receipt_long</span>
            <p>Belum ada transaksi.</p>
        </div>
        @endif
    </div>
</div>
@endsection
