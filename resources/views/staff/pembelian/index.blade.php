@extends('layouts.staff')

@section('header')
<div class="flex justify-between items-center">
    <h1 class="text-2xl font-bold font-headline text-on-surface">Riwayat Transaksi</h1>
    <a href="{{ route('staff.pembelian.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-bold hover:bg-teal-800 transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">add_shopping_cart</span> Transaksi Baru
    </a>
</div>
@endsection

@section('content')
<!-- Search & Fast Filters Area -->
<div class="bg-slate-50 p-4 rounded-xl flex flex-wrap items-center gap-4 mb-6 border border-slate-100">
    <form action="{{ route('staff.pembelian.index') }}" method="GET" class="flex-1 min-w-[300px] flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari ID Invoice / Nama Pelanggan..." type="text" class="px-4 py-2 bg-white rounded-lg border-none ring-1 ring-slate-200 focus:ring-primary w-full text-sm shadow-sm" />
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-sm">Search</button>
        @if(request('search'))
            <a href="{{ route('staff.pembelian.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg text-sm font-bold flex items-center shadow-sm">Reset</a>
        @endif
    </form>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-0">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">TANGGAL</th>
                    <th class="px-6 py-4 font-semibold">INVOICE</th>
                    <th class="px-6 py-4 font-semibold">KASIR</th>
                    <th class="px-6 py-4 font-semibold">PELANGGAN</th>
                    <th class="px-6 py-4 font-semibold">TOTAL</th>
                    <th class="px-6 py-4 font-semibold text-center">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-primary">{{ $trx->invoice_no }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $trx->user->name }}</td>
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
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('staff.pembelian.show', $trx->id) }}" title="Lihat Detail Transaksi" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </a>
                            <a href="{{ route('staff.pembelian.pdf', $trx->id) }}" title="Cetak Struk" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 transition-colors">
                                <span class="material-symbols-outlined text-sm">print</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                        Belum ada data transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
