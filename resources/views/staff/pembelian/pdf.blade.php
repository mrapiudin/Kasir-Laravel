<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk #{{ $transaction->invoice_no }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; color: #333; margin: 0; padding: 20px; }
        .receipt-container { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px dashed #ccc; background: #fff; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0 0 5px 0; font-size: 20px; color: #00464b; }
        .header p { margin: 0; font-size: 12px; color: #666; }
        .divider { border-top: 1px dashed #ccc; margin: 15px 0; }
        .info-table { width: 100%; margin-bottom: 15px; font-size: 12px; }
        .info-table td { padding: 3px 0; }
        .info-table td:last-child { text-align: right; font-weight: bold; }
        .item-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .item-table th { border-bottom: 1px solid #ccc; padding: 5px 0; text-align: left; color: #666; }
        .item-table th:last-child { text-align: right; }
        .item-table td { padding: 8px 0; border-bottom: 1px dotted #eee; }
        .item-table td:last-child { text-align: right; font-weight: bold; }
        .summary { width: 100%; margin-top: 15px; font-size: 12px; }
        .summary td { padding: 3px 0; }
        .summary td:last-child { text-align: right; font-weight: bold; }
        .summary .grand-total { font-size: 16px; color: #00464b; margin-top: 10px; border-top: 1px solid #ccc; padding-top: 10px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>MRDEV SHOP</h1>
            <p>Struk Pembelian Valid</p>
        </div>

        <table class="info-table">
            <tr>
                <td>No. Trx</td>
                <td>{{ $transaction->invoice_no }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>{{ $transaction->user->name }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>{{ $transaction->customer ? $transaction->customer->name : 'Non Member' }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $item)
                <tr>
                    <td>
                        {{ $item->product->name }}<br>
                        <small style="color:#888;">@ Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                    </td>
                    <td style="text-align: center;">{{ $item->qty }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table class="summary">
            <tr>
                <td>Subtotal</td>
                <td>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->discount_amount > 0)
            <tr>
                <td>Diskon Poin ({{ $transaction->discount_points }} pts)</td>
                <td style="color: #ba1a1a;">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr>
                <td class="grand-total" style="font-size: 14px;"><strong>Total Bayar</strong></td>
                <td class="grand-total" style="font-size: 18px;"><strong>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Tunai Transaksi</td>
                <td>Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td>Rp {{ number_format($transaction->payment_amount - $transaction->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>

        @if($transaction->points_earned > 0)
        <div class="divider"></div>
        <div style="text-align: center; font-size: 12px; color: #006066; padding: 5px; background: #e6f6f5;">
            <strong>Anda mendapatkan {{ $transaction->points_earned }} Poin!</strong>
        </div>
        @endif

        <div class="footer">
            Terima kasih atas kunjungan Anda.<br>
            Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
        </div>
    </div>
</body>
</html>
