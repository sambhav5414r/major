<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Warranty Card - Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; border-bottom: 4px solid #173152; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { color: #173152; font-size: 32px; margin-bottom: 5px; }
        .header h2 { color: #F67325; font-size: 20px; }
        .header p { color: #666; font-size: 11px; }
        .card { border: 3px solid #173152; border-radius: 10px; padding: 20px; position: relative; }
        .card-header { background: #173152; color: white; padding: 15px; margin: -20px -20px 20px -20px; border-radius: 7px 7px 0 0; text-align: center; }
        .card-header h3 { font-size: 18px; }
        .warranty-badge { position: absolute; top: -20px; right: 20px; background: #F67325; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .warranty-badge span:first-child { font-size: 24px; }
        .warranty-badge span:last-child { font-size: 10px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .info-item { border: 1px solid #ddd; padding: 10px; border-radius: 5px; }
        .info-item label { display: block; color: #173152; font-weight: bold; font-size: 10px; text-transform: uppercase; margin-bottom: 3px; }
        .info-item p { font-size: 12px; }
        .product-box { background: #f5f5f5; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 2px dashed #173152; }
        .product-box h4 { color: #173152; margin-bottom: 10px; }
        .serial-box { background: white; border: 2px solid #F67325; padding: 10px; margin-top: 10px; text-align: center; }
        .serial-box label { color: #F67325; font-weight: bold; }
        .warranty-period { text-align: center; padding: 20px; background: linear-gradient(135deg, #173152, #F67325); color: white; border-radius: 8px; margin: 20px 0; }
        .warranty-period h2 { font-size: 28px; }
        .warranty-period p { font-size: 14px; }
        .terms { margin-top: 20px; }
        .terms h4 { color: #173152; border-bottom: 2px solid #173152; padding-bottom: 5px; margin-bottom: 10px; }
        .terms ul { padding-left: 20px; }
        .terms li { margin: 5px 0; font-size: 11px; }
        .footer { margin-top: 30px; text-align: center; border-top: 2px solid #ddd; padding-top: 15px; }
        .footer p { font-size: 10px; color: #666; }
        .cut-line { border-top: 2px dashed #ddd; margin: 30px 0; }
        .coupon-section { display: flex; justify-content: space-between; margin-top: 20px; }
        .coupon { width: 45%; border: 2px dashed #173152; padding: 15px; text-align: center; border-radius: 8px; }
        .coupon h5 { color: #173152; margin-bottom: 5px; }
        .coupon p { font-size: 10px; color: #666; }
        .stamp { position: absolute; bottom: 80px; right: 30px; width: 90px; height: 90px; border: 3px double #173152; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #173152; font-weight: bold; font-size: 10px; transform: rotate(-10deg); opacity: 0.6; }
    </style>
</head>
<body>
    <div class="header">
        <h1>VERTEX ENTERPRISE</h1>
        <h2>WARRANTY CARD</h2>
        <p>Premium Food Machinery Solutions | www.vertexenterprise.com</p>
    </div>

    <div class="card">
        <div class="warranty-badge">
            <span>{{ $warrantyPeriod }}</span>
            <span>MONTHS</span>
        </div>

        <div class="card-header">
            <h3>Product Warranty Certificate</h3>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Customer Name</label>
                <p>{{ $order->payment->name ?? 'N/A' }}</p>
            </div>
            <div class="info-item">
                <label>Order ID</label>
                <p>#{{ $order->id }}</p>
            </div>
            <div class="info-item">
                <label>Email</label>
                <p>{{ $order->payment->email ?? 'N/A' }}</p>
            </div>
            <div class="info-item">
                <label>Phone</label>
                <p>{{ $order->payment->contact ?? 'N/A' }}</p>
            </div>
            <div class="info-item">
                <label>Invoice Number</label>
                <p>INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="info-item">
                <label>Invoice Date</label>
                <p>{{ $generatedDate }}</p>
            </div>
        </div>

        <div class="product-box">
            <h4>Product Details</h4>
            @foreach($order->items as $item)
            <p><strong>{{ $item->product->title ?? 'Product' }}</strong></p>
            <p>Model: {{ $item->product->model_no ?? 'N/A' }}</p>
            @endforeach
            
            <div class="serial-box">
                <label>Serial / Machine Number:</label>
                <p style="font-size: 16px; font-weight: bold; margin-top: 5px;">VRTX-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="warranty-period">
            <h2>{{ $warrantyPeriod }} MONTHS</h2>
            <p>Warranty Period</p>
            <p style="margin-top: 10px; font-size: 12px;">
                Valid from: {{ $generatedDate }}<br>
                Valid until: {{ date('d-m-Y', strtotime('+' . $warrantyPeriod . ' months')) }}
            </p>
        </div>

        <div class="terms">
            <h4>Warranty Terms & Conditions</h4>
            <ul>
                <li>This warranty covers manufacturing defects in material and workmanship under normal use.</li>
                <li>The warranty is valid only for the original purchaser and is non-transferable.</li>
                <li>Free service and replacement of defective parts during the warranty period.</li>
                <li>The warranty does not cover damage caused by misuse, accidents, or unauthorized repairs.</li>
                <li>Transportation costs for warranty service will be borne by the customer.</li>
                <li>Regular maintenance as per the user manual is required for warranty validity.</li>
                <li>Contact our service center for any warranty-related issues.</li>
            </ul>
        </div>

        <div class="stamp">
            AUTHORIZED<br>SERVICE<br>CENTER
        </div>

        <div class="cut-line"></div>

        <div class="info-grid">
            <div class="info-item">
                <label>Customer Signature</label>
                <br><br>
                <p>_________________</p>
            </div>
            <div class="info-item">
                <label>Authorized Signature</label>
                <br><br>
                <p>_________________</p>
            </div>
        </div>

        <div class="coupon-section">
            <div class="coupon">
                <h5>Service Coupon - 1</h5>
                <p>Valid for free service at 6 months</p>
                <br>
                <p style="font-size: 10px; color: #999;">Coupon Code: SVC-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}-1</p>
            </div>
            <div class="coupon">
                <h5>Service Coupon - 2</h5>
                <p>Valid for free service at 12 months</p>
                <br>
                <p style="font-size: 10px; color: #999;">Coupon Code: SVC-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}-2</p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p><strong>Vertex Enterprise</strong> | Premium Food Machinery Solutions</p>
        <p>Support: support@vertexenterprise.com | Helpline: +91 98765 43210</p>
        <p>Keep this card safe for warranty claims. Present this card during any service visit.</p>
    </div>
</body>
</html>
