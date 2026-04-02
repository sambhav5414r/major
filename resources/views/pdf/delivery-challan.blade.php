<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delivery Challan #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { display: flex; justify-content: space-between; border-bottom: 3px solid #173152; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #173152; font-size: 24px; }
        .header p { font-size: 10px; color: #666; }
        .challan-title { text-align: right; }
        .challan-title h2 { color: #F67325; font-size: 20px; }
        .info-grid { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .info-box { width: 48%; }
        .info-box h4 { background: #173152; color: white; padding: 8px 12px; font-size: 12px; }
        .info-box p { padding: 5px 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #F67325; color: white; padding: 10px; text-align: left; font-size: 11px; }
        td { border: 1px solid #ddd; padding: 8px; font-size: 11px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .sign-box { margin-top: 30px; display: flex; justify-content: space-between; }
        .sign-section { width: 30%; text-align: center; }
        .sign-section p { margin-top: 40px; border-top: 1px solid #333; padding-top: 5px; font-size: 10px; }
        .terms { margin-top: 20px; padding: 10px; background: #f9f9f9; border-left: 4px solid #F67325; font-size: 10px; }
        .terms h4 { color: #173152; margin-bottom: 5px; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; border-top: 2px solid #ddd; padding-top: 15px; }
        .receiver-box { border: 2px dashed #173152; padding: 15px; margin-top: 20px; border-radius: 8px; }
        .receiver-box h4 { background: #173152; color: white; padding: 8px; margin: -15px -15px 15px -15px; border-radius: 6px 6px 0 0; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>VERTEX ENTERPRISE</h1>
            <p>Premium Food Machinery Solutions</p>
            <p>Sutex Bank College, Amroli, Surat, Gujarat</p>
            <p>Phone: +91 98765 43210 | Email: orders@vertexenterprise.com</p>
        </div>
        <div class="challan-title">
            <h2>DELIVERY CHALLAN</h2>
            <p><strong>Challan No:</strong> DEL-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Date:</strong> {{ $generatedDate }}</p>
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h4>Dispatch From</h4>
            <p><strong>Vertex Enterprise</strong></p>
            <p>Sutex Bank College of Computer Applications</p>
            <p>Dilip Nagar, Amroli</p>
            <p>Surat, Gujarat - 394107</p>
        </div>
        <div class="info-box">
            <h4>Deliver To (Customer)</h4>
            <p><strong>{{ $order->payment->name ?? 'N/A' }}</strong></p>
            <p>Phone: {{ $order->payment->contact ?? 'N/A' }}</p>
            <p>{{ $order->billing_address ?? $order->payment->address ?? 'N/A' }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Description</th>
                <th class="text-center">Model No</th>
                <th class="text-center">Serial No</th>
                <th class="text-center">Qty</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php $itemCount = 1; @endphp
            @foreach($order->items as $item)
            <tr>
                <td class="text-center">{{ $itemCount++ }}</td>
                <td>{{ $item->product->title ?? 'Product' }}</td>
                <td class="text-center">{{ $item->product->model_no ?? 'N/A' }}</td>
                <td class="text-center">VRTX-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td>As per order</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="receiver-box">
        <h4>Receiver's Acknowledgement</h4>
        <p style="margin: 10px 0;">I hereby acknowledge receipt of the above mentioned goods in good condition.</p>
        <div class="sign-box">
            <div class="sign-section">
                <p>Receiver's Signature</p>
            </div>
            <div class="sign-section">
                <p>Transporter's Signature</p>
            </div>
            <div class="sign-section">
                <p>Authorized Signatory</p>
            </div>
        </div>
    </div>

    <div class="terms">
        <h4>Terms & Conditions:</h4>
        <p>1. Please inspect the goods at the time of delivery.</p>
        <p>2. Any damage or shortage must be reported immediately.</p>
        <p>3. Installation will be done by our service engineer (if applicable).</p>
        <p>4. Keep this challan safe for future reference.</p>
    </div>

    <div class="footer">
        <p><strong>Thank you for your business!</strong></p>
        <p>Vertex Enterprise | Premium Food Machinery Solutions</p>
        <p>This is a computer-generated document. No signature required.</p>
    </div>
</body>
</html>
