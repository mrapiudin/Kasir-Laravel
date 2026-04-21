@extends('layouts.admin')
@section('title', 'Manage Stock | MRDev Shop Admin')
@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <!-- Stock Update Modal Component inside the Page structure -->
    <div class="relative w-full max-w-lg bg-surface-lowest rounded-xl shadow-[0_20px_40px_rgba(25,28,29,0.06)] overflow-hidden border border-outline-variant/20">
        <!-- Header -->
        <div class="px-8 py-6 flex items-center justify-between border-b border-outline-variant/10 bg-white">
            <div>
                <h2 class="text-2xl font-extrabold font-headline text-primary">Update Product Stock</h2>
                <p class="text-sm text-on-surface-variant">{{ $product->name }} (SKU: {{ $product->sku }})</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="p-2 hover:bg-surface-container rounded-full text-on-surface-variant transition-colors">
                <span class="material-symbols-outlined">close</span>
            </a>
        </div>

        <!-- Form Body -->
        <form action="{{ route('admin.products.stock.update', $product->id) }}" method="POST">
            @csrf
            <div class="px-8 py-8 space-y-8 bg-white">
                
                @if($errors->any())
                    <div class="p-4 bg-error-container text-on-error-container rounded-md text-sm font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <!-- Data Layout -->
                <div class="grid grid-cols-2 gap-8">
                    <!-- Read-only Current Stock -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold uppercase tracking-[0.1em] text-on-surface-variant">Current Stock</label>
                        <div class="bg-surface-container-low px-5 py-3 rounded-md border border-outline-variant/10 flex items-center justify-between">
                            <span class="font-headline font-extrabold text-xl text-on-surface" id="current-stock">{{ $product->stock }}</span>
                            <span class="text-xs text-on-surface-variant font-medium">Units</span>
                        </div>
                    </div>
                    <!-- New Total (Auto-calculated UI) -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold uppercase tracking-[0.1em] text-on-surface-variant">New Total</label>
                        <div class="bg-primary/5 px-5 py-3 rounded-md border border-primary/20 flex items-center justify-between">
                            <span class="font-headline font-extrabold text-xl text-primary" id="new-total">{{ $product->stock }}</span>
                            <span class="text-xs text-primary font-bold">Units</span>
                        </div>
                    </div>
                </div>

                <!-- Adjustment Input Section -->
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold uppercase tracking-[0.1em] text-on-surface-variant">Stock Adjustment (+ / -)</label>
                        <div class="relative group">
                            <div class="flex items-stretch overflow-hidden rounded-md border-2 border-primary/20 bg-surface-container-lowest focus-within:border-primary transition-all">
                                <div class="bg-surface-container-low px-4 flex items-center text-on-surface-variant border-r border-outline-variant/20">
                                    <span class="material-symbols-outlined text-lg">exposure</span>
                                </div>
                                <input name="adjustment" id="adjustment-input" class="flex-1 px-5 py-3.5 border-none focus:ring-0 font-headline font-bold text-lg text-center" placeholder="e.g. -10 or +15" type="number" value="0" required />
                            </div>
                        </div>
                        <p class="text-[10px] text-on-surface-variant mt-1.5 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">info</span>
                            Use negative numbers to reduce stock, positive to increase.
                        </p>
                    </div>
                    <!-- Quick Adjustments -->
                    <div class="flex flex-wrap gap-2 pt-2">
                        <button type="button" onclick="adjustValue(-10)" class="px-4 py-1.5 rounded-full bg-surface-container text-[11px] font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">-10</button>
                        <button type="button" onclick="adjustValue(-5)" class="px-4 py-1.5 rounded-full bg-surface-container text-[11px] font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">-5</button>
                        <button type="button" onclick="adjustValue(0)" class="px-4 py-1.5 rounded-full border border-primary/50 text-[11px] font-bold text-primary hover:bg-primary/5 transition-colors">Reset</button>
                        <button type="button" onclick="adjustValue(5)" class="px-4 py-1.5 rounded-full bg-surface-container text-[11px] font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">+5</button>
                        <button type="button" onclick="adjustValue(10)" class="px-4 py-1.5 rounded-full bg-surface-container text-[11px] font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">+10</button>
                        <button type="button" onclick="adjustValue(50)" class="px-4 py-1.5 rounded-full bg-surface-container text-[11px] font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">+50</button>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-8 py-6 bg-surface-container-low/30 border-t border-outline-variant/10 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 text-sm font-bold text-on-surface-variant hover:bg-surface-container rounded-md transition-all">
                    Cancel
                </a>
                <button type="submit" id="save-btn" class="px-8 py-2.5 text-sm font-bold text-white bg-primary rounded-md shadow-md hover:opacity-90 active:scale-95 transition-all">
                    Save Stock
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const currentStock = {{ $product->stock }};
    const inputField = document.getElementById('adjustment-input');
    const newTotalDisplay = document.getElementById('new-total');
    const saveBtn = document.getElementById('save-btn');

    function updateDisplay() {
        const adjustment = parseInt(inputField.value) || 0;
        const total = currentStock + adjustment;
        newTotalDisplay.textContent = total;
        
        if (total < 0) {
            newTotalDisplay.classList.remove('text-primary');
            newTotalDisplay.classList.add('text-error');
            inputField.parentElement.classList.add('border-error');
            inputField.parentElement.classList.remove('border-primary/20');
            saveBtn.disabled = true;
            saveBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            newTotalDisplay.classList.add('text-primary');
            newTotalDisplay.classList.remove('text-error');
            inputField.parentElement.classList.remove('border-error');
            inputField.parentElement.classList.add('border-primary/20');
            saveBtn.disabled = false;
            saveBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    function adjustValue(val) {
        if(val === 0) {
             inputField.value = 0;
        } else {
             const current = parseInt(inputField.value) || 0;
             inputField.value = current + val;
        }
        updateDisplay();
    }

    inputField.addEventListener('input', updateDisplay);
</script>
@endsection
