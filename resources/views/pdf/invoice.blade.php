<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; border-bottom: 3px solid #173152; padding-bottom: 20px; }
        .company-info h1 { color: #173152; font-size: 28px; margin-bottom: 5px; }
        .company-info p { color: #666; font-size: 10px; }
        .invoice-info { text-align: right; }
        .invoice-info h2 { color: #F67325; font-size: 24px; }
        .invoice-info p { margin: 3px 0; }
        .section { margin-bottom: 20px; }
        .section-title { background: #173152; color: white; padding: 8px 15px; font-size: 14px; margin-bottom: 10px; }
        .info-grid { display: flex; justify-content: space-between; }
        .info-box { width: 48%; }
        .info-box p { margin: 3px 0; }
        .info-box strong { color: #173152; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #F67325; color: white; padding: 10px; text-align: left; }
        td { border: 1px solid #ddd; padding: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { background: #173152; color: white; font-weight: bold; }
        .total-row td { border: none; padding: 12px; }
        .amount { font-size: 16px; color: #F67325; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 2px solid #ddd; text-align: center; color: #666; font-size: 10px; }
        .terms { margin-top: 20px; padding: 15px; background: #f9f9f9; border-left: 4px solid #F67325; }
        .terms h4 { color: #173152; margin-bottom: 5px; }
        .terms p { font-size: 10px; color: #666; }
        .watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg); font-size: 100px; color: rgba(23, 49, 82, 0.05); z-index: -1; pointer-events: none; }
        .stamp { position: absolute; right: 50px; bottom: 100px; width: 100px; height: 100px; border: 3px solid #173152; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #173152; font-weight: bold; transform: rotate(-15deg); opacity: 0.7; }
    </style>
</head>
<body>
    <div class="watermark">VERTEX</div>

    <div class="header">
        <div class="company-info">
            <h1>VERTEX ENTERPRISE</h1>
            <p>Premium Food Machinery Solutions</p>
            <br>
            <p>Sutex Bank College of Computer Applications & Science</p>
            <p>Dilip Nagar, Amroli, Surat, Gujarat</p>
            <p>Email: orders@vertexenterprise.com | Phone: +91 98765 43210</p>
            <p>GSTIN: XXXXXXXXXXXXXXX | PAN: XXXXXXXX</p>
        </div>
        <div class="invoice-info">
            <h2>INVOICE</h2>
            <p><strong>Invoice No:</strong> INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Date:</strong> {{ $generatedDate }}</p>
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            @if($order->payment)
            <p><strong>Payment ID:</strong> {{ $order->payment->razorpay_payment_id }}</p>
            @endif
        </div>
    </div>

    <div class="section">
        <div class="info-grid">
            <div class="info-box">
                <div class="section-title">Bill To (Customer)</div>
                <p><strong>Name:</strong> {{ $order->payment->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $order->payment->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $order->payment->contact ?? 'N/A' }}</p>
                <p><strong>Address:</strong></p>
                <p style="margin-left: 10px;">{{ $order->billing_address ?? $order->payment->address ?? 'N/A' }}</p>
            </div>
            <div class="info-box">
                <div class="section-title">Ship To (Delivery)</div>
                <p><strong>Name:</strong> {{ $order->payment->name ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $order->payment->contact ?? 'N/A' }}</p>
                <p><strong>Address:</strong></p>
                <p style="margin-left: 10px;">{{ $order->billing_address ?? $order->payment->address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Order Details</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">#</th>
                    <th>Product Name</th>
                    <th class="text-center">Model</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $itemCount = 1; @endphp
                @foreach($order->items as $item)
                <tr>
                    <td class="text-center">{{ $itemCount++ }}</td>
                    <td>{{ $item->product->title ?? 'Product' }}</td>
                    <td class="text-center">{{ $item->product->model_no ?? 'N/A' }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">₹{{ number_format($item->price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>Subtotal:</strong></td>
                    <td class="text-right">₹{{ number_format($order->total_amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>GST (18%):</strong></td>
                    <td class="text-right">₹{{ number_format($order->total_amount * 0.18, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>Delivery:</strong></td>
                    <td class="text-right">FREE</td>
                </tr>
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>Grand Total:</strong></td>
                    <td class="text-right amount"><strong>₹{{ number_format($order->total_amount + ($order->total_amount * 0.18), 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="section">
        <p><strong>Amount in Words:</strong> {{ ucfirst($numberToWords) ?? 'Rupees Only' }}</p>
    </div>

    <div class="terms">
        <h4>Terms & Conditions:</h4>
        <p>1. Goods once sold will not be taken back.</p>
        <p>2. Warranty is valid only for manufacturing defects.</p>
        <p>3. Payment should be made within the stipulated time.</p>
        <p>4. Delivery time may vary based on location and availability.</p>
    </div>

    <div class="footer">
        <p><strong>Thank you for your business!</strong></p>
        <p>Vertex Enterprise | Premium Food Machinery Solutions</p>
        <p>This is a computer-generated invoice. No signature required.</p>
    </div>
</body>
</html>
