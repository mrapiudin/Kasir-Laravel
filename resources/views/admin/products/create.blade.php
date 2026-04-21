@extends('layouts.admin')
@section('title', 'Add Product | MRDev Shop Admin')
@section('content')
<div class="mb-10">
    <a class="inline-flex items-center gap-1 text-primary hover:text-primary-container transition-colors mb-4 group" href="{{ route('admin.products.index') }}">
        <span class="material-symbols-outlined text-lg transition-transform group-hover:-translate-x-1">arrow_back</span>
        <span class="text-xs font-bold font-headline uppercase tracking-widest">Back to Inventory</span>
    </a>
    <nav class="flex text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2">
        <span class="hover:text-primary cursor-pointer">Inventory</span>
        <span class="mx-2">/</span>
        <span class="text-on-surface">Add New Product</span>
    </nav>
    <h2 class="text-4xl font-extrabold font-headline text-on-surface tracking-tight">Create Product</h2>
    <p class="text-on-surface-variant mt-1">Add a new product here.</p>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    @csrf
    <!-- Left Column: Primary Details -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Product Name Card -->
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
            <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant mb-3">Product Identity</label>
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="name">Product Name</label>
                    <input name="name" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm placeholder:text-slate-400 @error('name') ring-2 ring-error/50 @enderror" id="name" placeholder="e.g. Minimalist Ceramic Vessel" type="text" value="{{ old('name') }}" required />
                    @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1" for="sku">SKU Number</label>
                        <input name="sku" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm @error('sku') ring-2 ring-error/50 @enderror" id="sku" type="text" value="{{ old('sku') }}" required />
                        @error('sku') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1" for="category">Category</label>
                        <input name="category" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm @error('category') ring-2 ring-error/50 @enderror" id="category" type="text" placeholder="e.g. Electronics" value="{{ old('category') }}" required />
                        @error('category') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>
        <!-- Pricing & Stock Card -->
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
            <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant mb-3">Financial &amp; Logistics</label>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="price">Unit Price</label>
                    <div class="flex">
                        <div class="bg-surface-container-high px-4 flex items-center justify-center rounded-l-md border-r border-outline-variant/20 text-on-surface-variant font-headline font-bold text-sm">
                            Rp
                        </div>
                        <input name="price" class="w-full bg-surface-container-low border-none rounded-r-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface font-headline font-bold text-lg @error('price') ring-2 ring-error/50 @enderror" id="price" placeholder="0" type="number" min="0" value="{{ old('price') }}" required />
                    </div>
                    @error('price') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="stock">Initial Stock</label>
                    <input name="stock" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm @error('stock') ring-2 ring-error/50 @enderror" id="stock" placeholder="0" type="number" min="0" value="{{ old('stock') ?? 0 }}" required />
                    @error('stock') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
        <!-- Description Card -->
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
            <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant mb-3">Description</label>
            <textarea name="description" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm resize-none @error('description') ring-2 ring-error/50 @enderror" placeholder="Describe the specifications..." rows="4">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
        </div>
    </div>
    <!-- Right Column: Actions -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Action Summary Card -->
        <div class="bg-primary/5 p-6 rounded-xl border border-primary/10">
            <div class="flex items-start gap-4 mb-6">
                <div class="p-2 bg-primary rounded-lg text-on-primary">
                    <span class="material-symbols-outlined shrink-0" data-icon="info">info</span>
                </div>
                <div>
                    <h5 class="text-sm font-bold font-headline text-primary">Verification Required</h5>
                    <p class="text-xs text-on-primary-fixed-variant mt-1 leading-relaxed">
                        Once saved, this product will immediately be available for POS transactions and inventory tracking.
                    </p>
                </div>
            </div>
            <div class="space-y-3">
                <button type="submit" class="w-full py-4 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-md font-headline font-extrabold text-sm shadow-lg shadow-primary/20 flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined text-lg" data-icon="save">save</span>
                    PUBLISH TO CATALOG
                </button>
                <a href="{{ route('admin.products.index') }}" class="w-full py-4 bg-secondary-container text-on-secondary-container rounded-md font-headline font-bold text-sm flex items-center justify-center gap-2 hover:bg-slate-200 transition-colors">
                    CANCEL CHANGES
                </a>
            </div>
        </div>
    </div>
</form>
@endsection
