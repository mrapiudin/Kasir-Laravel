@extends('layouts.staff')

@section('header')
<div class="opacity-0 hidden"></div>
@endsection

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-140px)] -mt-8 py-10">
    <div class="max-w-md w-full flex flex-col items-center">
        <!-- Success Animation / Hero -->
        <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mb-6">
            <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>

        <h2 class="text-2xl font-extrabold font-headline text-slate-800 mb-2 text-center">Transaksi Berhasil</h2>
        <p class="text-slate-500 text-center text-sm mb-8">Pembayaran telah diterima dan sistem inventaris sudah diperbarui otomatis.</p>

        <!-- Compact Clean Receipt -->
        <div class="w-full bg-white rounded-xl border border-slate-100 p-6 mb-8 text-left shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-primary"></div>
            <div class="flex justify-between items-center mb-6 pb-6 border-b border-slate-100 gap-4 mt-2">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 tracking-widest uppercase mb-1">Invoice ID</p>
                    <p class="font-headline font-bold text-slate-800 text-sm sm:text-base">{{ $transaction->invoice_no }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 tracking-widest uppercase mb-1">Total Transaksi</p>
                    <p class="font-headline font-black text-primary text-lg sm:text-xl whitespace-nowrap">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="space-y-3 mb-6">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500 font-medium">Kasir</span>
                    <span class="font-bold text-slate-800">{{ $transaction->user->name }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500 font-medium">Pelanggan</span>
                    <span class="font-bold text-slate-800">{{ $transaction->customer ? $transaction->customer->name : 'Non Member' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500 font-medium">Tanggal</span>
                    <span class="font-bold text-slate-800">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                </div>
                @if($transaction->discount_amount > 0)
                <div class="flex justify-between text-sm text-primary">
                    <span class="font-medium">Poin Digunakan ({{ $transaction->discount_points }} pts)</span>
                    <span class="font-bold">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($transaction->points_earned > 0)
                <div class="flex justify-between text-sm text-green-600 mt-2 p-2 bg-green-50 rounded-lg">
                    <span class="font-medium">Poin Didapat</span>
                    <span class="font-bold">+ {{ $transaction->points_earned }} pts</span>
                </div>
                @endif
            </div>

            <div class="bg-slate-50 p-4 rounded-lg">
                <div class="flex justify-between text-sm mb-3 border-b border-slate-200 pb-2">
                    <span class="text-slate-800 font-bold text-xs uppercase tracking-wider">Detail</span>
                    <span class="text-primary font-bold text-xs">{{ $transaction->items->sum('qty') }} Items</span>
                </div>
                <ul class="text-xs text-slate-600 font-medium space-y-2">
                    @foreach($transaction->items as $item)
                    <li class="flex justify-between gap-4">
                        <span>{{ $item->product->name }} (x{{ $item->qty }})</span> 
                        <span class="font-bold text-slate-800 whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            
            <div class="mt-6 text-center">
                <p class="text-[10px] text-slate-400 italic">Simpan struk ini sebagai bukti transaksi resmi.</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 w-full">
            <a href="{{ route('staff.pembelian.pdf', $transaction->id) }}" target="_blank" class="flex-1 bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-slate-900 transition-colors py-3 rounded-xl font-bold font-headline flex justify-center items-center gap-2 text-sm shadow-sm">
                <span class="material-symbols-outlined text-base">print</span> Cetak Struk
            </a>
            <a href="{{ route('staff.pembelian.create') }}" class="flex-[2] bg-primary text-white hover:bg-teal-800 transition-colors py-3 rounded-xl font-bold font-headline flex justify-center items-center gap-2 text-sm shadow-sm">
                <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">add_shopping_cart</span> Transaksi Baru
            </a>
        </div>
    </div>
</div>
@endsection
