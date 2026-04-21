@extends('layouts.admin')
@section('title', 'Transactions | MRDev Shop Admin')
@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-extrabold font-headline text-on-surface tracking-tight">Transactions</h2>
    <p class="text-on-surface-variant mt-1">Semua riwayat transaksi penjualan.</p>
</div>

<!-- Search & Fast Filters Area -->
<div class="bg-surface-container-low p-4 rounded-xl flex flex-wrap items-center gap-4 mb-6">
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex-1 min-w-[300px] flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari ID / Kasir..." type="text" class="px-4 py-2 bg-surface-container-lowest rounded-lg border-none ring-1 ring-outline-variant/20 focus:ring-primary w-full text-sm" />
        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 bg-surface-container-highest text-on-surface rounded-lg text-sm font-bold flex items-center">Reset</a>
        @endif
    </form>
</div>

<div class="bg-surface-container-lowest rounded-xl overflow-hidden border border-outline-variant/10">
    <div class="p-0">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4">Transaction ID</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Cashier</th>
                    <th class="px-6 py-4 text-right">Total</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 font-bold text-primary text-sm">{{ $trx->invoice_no }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $trx->user->name }}</td>
                    <td class="px-6 py-4 text-right font-headline font-bold text-slate-800">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">
                            {{ ucfirst($trx->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.transactions.show', $trx->id) }}" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-primary hover:bg-primary/5 transition-colors" title="View Detail">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-3 block">receipt_long</span>
                        <p class="font-medium">Belum ada transaksi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 bg-surface-container-lowest">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
