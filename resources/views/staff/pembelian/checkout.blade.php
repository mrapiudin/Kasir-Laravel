@extends('layouts.staff')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <a href="{{ route('staff.pembelian.create') }}" class="inline-flex items-center gap-1 text-sm font-bold text-slate-500 hover:text-primary transition-colors mb-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span> Kembali ke POS
        </a>
        <h1 class="text-2xl font-bold font-headline text-on-surface">Checkout & Pembayaran</h1>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 space-y-6">
        
        <!-- Member Selection Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h3 class="font-bold text-lg font-headline text-slate-800 mb-4 border-b border-slate-100 pb-3">Informasi Pelanggan</h3>
            
            <div class="flex gap-4 mb-6">
                <label class="flex items-center gap-2 cursor-pointer p-3 border rounded-xl border-slate-200 hover:border-primary/50 transition-colors flex-1" onclick="toggleMemberType('non')">
                    <input type="radio" name="member_type" value="non" checked class="text-primary focus:ring-primary h-4 w-4">
                    <span class="font-bold text-sm text-slate-700">Pelanggan Umum (Non-Member)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer p-3 border rounded-xl border-slate-200 hover:border-primary/50 transition-colors flex-1" onclick="toggleMemberType('member')">
                    <input type="radio" name="member_type" value="member" class="text-primary focus:ring-primary h-4 w-4">
                    <span class="font-bold text-sm text-slate-700">Pelanggan Member</span>
                </label>
            </div>

            <!-- Member Search Input -->
            <div id="memberSearchArea" class="hidden space-y-4">
                <label class="block text-sm font-semibold text-slate-700">Cari Berdasarkan Nomor HP</label>
                <div class="flex gap-2">
                    <input type="text" id="phoneNumber" placeholder="0812xxxxxxxx" class="flex-1 px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-colors">
                    <button type="button" onclick="searchMember()" class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl transition-colors shrink-0">
                        Cek Member
                    </button>
                </div>
                <div id="memberSearchResult" class="hidden">
                    <!-- Point Display -->
                    <div class="mt-4 p-5 rounded-xl border-2 border-primary/20 bg-primary/5 flex items-center justify-between">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white text-primary border border-primary/20 text-[10px] font-bold rounded-full uppercase tracking-wider mb-2">
                                <span class="material-symbols-outlined text-xs" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                                Member Ditemukan
                            </span>
                            <h4 id="memberNameDisplay" class="text-xl font-bold font-headline text-slate-800"></h4>
                            <p id="memberPhoneDisplay" class="text-sm text-slate-500 font-medium"></p>
                        </div>
                        <div class="text-right bg-white p-3 rounded-lg shadow-sm border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Poin Tersedia</p>
                            <p id="memberPointsDisplay" class="text-3xl font-black font-headline text-primary"></p>
                        </div>
                    </div>

                    <!-- Use Points Option -->
                    <label class="mt-4 flex items-center gap-3 p-4 rounded-xl border border-slate-200 hover:border-primary/30 cursor-pointer bg-white transition-colors" id="usePointsLabel">
                        <input type="checkbox" id="usePointsCheckbox" class="w-5 h-5 rounded text-primary focus:ring-primary border-slate-300" onchange="calculateTotals()">
                        <div>
                            <span class="block font-bold text-slate-800">Gunakan Poin untuk Diskon</span>
                            <span class="block text-xs font-medium text-slate-500 mt-0.5">Diskon maksimal menyesuaikan total transaksi (1 Poin = Rp 100).</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Summary -->
    <div class="lg:col-span-4">
        <form action="{{ route('staff.pembelian.store') }}" method="POST" id="paymentForm">
            @csrf
            <!-- Hidden inputs passed from search/checkbox -->
            <input type="hidden" name="phone" id="submitPhone">
            <input type="hidden" name="use_points" id="submitUsePoints" value="0">
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-6">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                    <h4 class="font-bold font-headline text-slate-800">Ringkasan Pembayaran</h4>
                </div>
                
                <div class="p-6 space-y-4 border-b border-slate-100">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-slate-600">Subtotal</span>
                        <span class="font-bold text-slate-800" id="summarySubtotal" data-value="{{ $subtotal }}">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-primary hidden" id="summaryDiscountRow">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm">confirmation_number</span>
                            <span class="text-sm font-bold">Diskon Poin</span>
                        </div>
                        <span class="font-bold" id="summaryDiscountValue">- Rp 0</span>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex justify-between items-end">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Harga</p>
                            <p class="text-2xl font-black font-headline text-primary" id="summaryGrandTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-slate-50 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Uang Diterima (Rp)</label>
                        <input type="number" name="payment_amount" id="paymentAmount" required min="0" 
                            class="w-full px-4 py-3 text-lg font-bold border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-colors" 
                            placeholder="0" oninput="calculateKembalian()">
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-sm font-bold text-slate-600">Kembalian</span>
                        <span class="text-lg font-black text-slate-800" id="kembalianDisplay">Rp 0</span>
                    </div>

                    <button type="submit" id="submitBtn" class="w-full mt-4 py-3.5 bg-primary text-white rounded-xl font-bold font-headline hover:bg-teal-800 transition-colors shadow-sm active:scale-[0.98] flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-base">check_circle</span> Selesaikan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let isMember = false;
    let memberPoints = 0;
    const subtotal = {{ $subtotal }};
    let discountAmount = 0;
    let grandTotal = subtotal;

    function toggleMemberType(type) {
        const area = document.getElementById('memberSearchArea');
        if (type === 'member') {
            area.classList.remove('hidden');
        } else {
            area.classList.add('hidden');
            // Reset state
            document.getElementById('phoneNumber').value = '';
            document.getElementById('memberSearchResult').classList.add('hidden');
            document.getElementById('submitPhone').value = '';
            isMember = false;
            memberPoints = 0;
            document.getElementById('usePointsCheckbox').checked = false;
            calculateTotals();
        }
    }

    function searchMember() {
        const phone = document.getElementById('phoneNumber').value;
        if (!phone) {
            alert('Masukkan nomor HP');
            return;
        }

        fetch(`{{ route('staff.pembelian.checkCustomer') }}?phone=${phone}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const cust = data.customer;
                    document.getElementById('memberSearchResult').classList.remove('hidden');
                    document.getElementById('memberNameDisplay').textContent = cust.name;
                    document.getElementById('memberPhoneDisplay').textContent = cust.phone;
                    document.getElementById('memberPointsDisplay').textContent = cust.points;
                    
                    document.getElementById('submitPhone').value = cust.phone;
                    
                    isMember = true;
                    memberPoints = cust.points;
                    
                    if (memberPoints === 0) {
                        document.getElementById('usePointsLabel').classList.add('hidden');
                    } else {
                        document.getElementById('usePointsLabel').classList.remove('hidden');
                    }
                } else {
                    alert('Member tidak ditemukan!');
                    document.getElementById('memberSearchResult').classList.add('hidden');
                    document.getElementById('submitPhone').value = '';
                    isMember = false;
                }
                calculateTotals();
            });
    }

    function calculateTotals() {
        const usePointsCheckbox = document.getElementById('usePointsCheckbox');
        document.getElementById('submitUsePoints').value = usePointsCheckbox.checked ? '1' : '0';

        discountAmount = 0;

        if (isMember && usePointsCheckbox.checked) {
            const potentialDiscount = memberPoints * 100;
            discountAmount = Math.min(potentialDiscount, subtotal);
        }

        grandTotal = subtotal - discountAmount;

        const discountRow = document.getElementById('summaryDiscountRow');
        const discountValue = document.getElementById('summaryDiscountValue');
        const grandTotalDisplay = document.getElementById('summaryGrandTotal');

        if (discountAmount > 0) {
            discountRow.classList.remove('hidden');
            discountValue.textContent = `- Rp ${new Intl.NumberFormat('id-ID').format(discountAmount)}`;
        } else {
            discountRow.classList.add('hidden');
        }

        grandTotalDisplay.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(grandTotal)}`;
        
        // Setup validation
        document.getElementById('paymentAmount').min = grandTotal;
        calculateKembalian();
    }

    function calculateKembalian() {
        const paymentInput = document.getElementById('paymentAmount').value;
        const kembalianDisplay = document.getElementById('kembalianDisplay');
        const submitBtn = document.getElementById('submitBtn');
        
        if (!paymentInput) {
            kembalianDisplay.textContent = 'Rp 0';
            kembalianDisplay.className = 'text-lg font-black text-slate-800';
            return;
        }

        const payment = parseInt(paymentInput);
        const kembalian = payment - grandTotal;

        if (kembalian < 0) {
            kembalianDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(kembalian)) + ' (Kurang)';
            kembalianDisplay.className = 'text-lg font-black text-red-600';
            submitBtn.classList.add('opacity-50', 'pointer-events-none');
        } else {
            kembalianDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(kembalian);
            kembalianDisplay.className = 'text-lg font-black text-green-600';
            submitBtn.classList.remove('opacity-50', 'pointer-events-none');
        }
    }
</script>
@endsection
