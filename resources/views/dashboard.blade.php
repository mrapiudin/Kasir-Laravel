@extends('layouts.app')

@section('title', 'Dashboard | MRDEV SHOP STAFF')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold font-headline text-slate-800 dark:text-white">Dashboard</h2>
    <p class="text-sm text-slate-500 dark:text-slate-400">Selamat datang di Terminal Staff!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Card 1 -->
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Penjualan Hari Ini</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">Rp 0</h3>
            </div>
            <div class="p-3 bg-teal-50 dark:bg-teal-900/30 rounded-lg">
                <span class="material-symbols-outlined text-teal-600 dark:text-teal-400">payments</span>
            </div>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Transaksi Hari Ini</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">0</h3>
            </div>
            <div class="p-3 bg-blue-50 dark:bg-blue-900/30 rounded-lg">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">receipt_long</span>
            </div>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Produk Tersedia</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">0</h3>
            </div>
            <div class="p-3 bg-orange-50 dark:bg-orange-900/30 rounded-lg">
                <span class="material-symbols-outlined text-orange-600 dark:text-orange-400">inventory_2</span>
            </div>
        </div>
    </div>
</div>
@endsection
