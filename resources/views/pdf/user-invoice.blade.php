<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoiceNumber }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { margin: 0; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #333; }
        
        /* ==================== PAGE 1 ==================== */
        .page1 { width: 100%; min-height: 100vh; }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #173152, #1a3a5c);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
        }
        .company-left { display: flex; align-items: center; gap: 15px; }
        .logo-circle {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 900;
            color: #173152;
        }
        .company-text h1 { font-size: 22px; font-weight: 900; letter-spacing: 2px; }
        .company-text p { font-size: 8px; opacity: 0.9; margin-top: 2px; }
        .company-text .contact { font-size: 7px; opacity: 0.7; margin-top: 8px; line-height: 1.5; }
        
        .invoice-right { text-align: right; }
        .invoice-right h2 { font-size: 28px; font-weight: 900; color: #F67325; }
        .invoice-right .num { font-size: 11px; margin-top: 5px; }
        .invoice-right .date { font-size: 9px; opacity: 0.8; margin-top: 3px; }
        .invoice-right .gstin { font-size: 8px; opacity: 0.6; margin-top: 8px; }
        
        /* Info Bar */
        .info-bar {
            background: #f5f5f5;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e0e0e0;
        }
        .info-box { }
        .info-label {
            font-size: 7px;
            font-weight: 700;
            color: white;
            background: #173152;
            padding: 4px 10px;
            display: inline-block;
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        .info-content { font-size: 9px; line-height: 1.6; }
        .info-content strong { font-size: 10px; color: #173152; display: block; }
        
        .meta-badges { display: flex; gap: 10px; align-items: flex-start; }
        .badge {
            padding: 8px 15px;
            border-radius: 5px;
            text-align: center;
            font-size: 8px;
        }
        .badge-green { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-blue { background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; }
        .badge-value { font-size: 14px; font-weight: 700; display: block; }
        
        /* Products Table */
        .products-section { padding: 15px 30px; }
        .section-head {
            font-size: 10px;
            font-weight: 700;
            color: #173152;
            padding-bottom: 8px;
            border-bottom: 2px solid #173152;
            margin-bottom: 10px;
        }
        
        .products-table { width: 100%; border-collapse: collapse; }
        .products-table th {
            background: #173152;
            color: white;
            padding: 8px 10px;
            text-align: left;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .products-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
            font-size: 9px;
        }
        .products-table tr:nth-child(even) { background: #fafafa; }
        .p-name { font-weight: 700; color: #173152; font-size: 10px; }
        .p-detail { font-size: 8px; color: #666; margin-top: 3px; }
        .p-serial { font-size: 7px; color: #999; margin-top: 2px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Totals */
        .totals-area {
            padding: 15px 30px;
            display: flex;
            justify-content: flex-end;
        }
        .totals-box { width: 250px; }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #eee;
            font-size: 9px;
        }
        .totals-row.final {
            background: #173152;
            color: white;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
        }
        .t-label { color: #666; }
        .t-label-final { color: rgba(255,255,255,0.8); }
        .t-value { font-weight: 600; color: #173152; }
        .t-value-final { color: #F67325; }
        
        /* Amount Words */
        .amount-words {
            padding: 12px 30px;
            background: #fff8e1;
            border-top: 1px solid #ffe082;
        }
        .amount-words span:first-child { font-size: 8px; color: #999; text-transform: uppercase; }
        .amount-words span:last-child { font-size: 10px; color: #173152; font-weight: 600; margin-left: 10px; font-style: italic; }
        
        /* ==================== PAGE 2 ==================== */
        .page2 { width: 100%; min-height: 100vh; }
        
        .page2-header {
            background: #173152;
            color: white;
            padding: 12px 30px;
            text-align: center;
        }
        .page2-header h2 { font-size: 14px; font-weight: 700; }
        .page2-header p { font-size: 8px; opacity: 0.8; }
        
        /* Warranty Banner */
        .warranty-banner {
            margin: 20px 30px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border: 2px solid #4caf50;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .warranty-badge {
            width: 70px;
            height: 70px;
            background: #4caf50;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }
        .w-badge-num { font-size: 24px; font-weight: 900; }
        .w-badge-text { font-size: 7px; text-transform: uppercase; }
        .warranty-text h3 { font-size: 14px; color: #2e7d32; margin-bottom: 5px; }
        .warranty-text p { font-size: 9px; color: #555; margin: 2px 0; }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 0 30px 15px;
        }
        .info-card {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 12px;
            border-left: 3px solid #173152;
        }
        .info-card-title {
            font-size: 10px;
            font-weight: 700;
            color: #173152;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 8px;
        }
        .info-row-label { color: #666; }
        .info-row-value { font-weight: 600; color: #173152; }
        
        /* Terms */
        .terms-section {
            margin: 0 30px 15px;
            background: #fff8e1;
            border-left: 3px solid #ffc107;
            padding: 12px;
            border-radius: 0 8px 8px 0;
        }
        .terms-title { font-size: 10px; font-weight: 700; color: #f57c00; margin-bottom: 8px; }
        .terms-list { font-size: 7px; color: #666; line-height: 1.6; padding-left: 15px; }
        .terms-list li { margin: 2px 0; }
        
        /* Signatures */
        .signatures {
            display: flex;
            justify-content: space-between;
            padding: 20px 30px;
            margin-top: 10px;
        }
        .sign-box { width: 40%; text-align: center; }
        .sign-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 8px;
        }
        .sign-label { font-size: 7px; color: #999; text-transform: uppercase; }
        .sign-name { font-size: 9px; font-weight: 600; color: #173152; margin-top: 3px; }
        
        /* Footer */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #173152;
            color: white;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-co { font-size: 10px; font-weight: 700; }
        .footer-text { font-size: 7px; opacity: 0.8; }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(23, 49, 82, 0.03);
            z-index: -1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="watermark">VERTEX</div>
    
    <!-- ==================== PAGE 1 ==================== -->
    <div class="page1">
        <!-- Header -->
        <div class="header">
            <div class="company-left">
                <div class="logo-circle">V</div>
                <div class="company-text">
                    <h1>VERTEX ENTERPRISE</h1>
                    <p>Premium Food Machinery Solutions</p>
                    <div class="contact">
                        Sutex Bank College, Dilip Nagar, Amroli, Surat, Gujarat - 394107<br>
                        Email: orders@vertexenterprise.com | Phone: +91 98765 43210
                    </div>
                </div>
            </div>
            <div class="invoice-right">
                <h2>INVOICE</h2>
                <div class="num">{{ $invoiceNumber }}</div>
                <div class="date">{{ $generatedDate }}</div>
                <div class="gstin">GSTIN: {{ $gstin }} | PAN: {{ $pan }}</div>
            </div>
        </div>
        
        <!-- Info Bar -->
        <div class="info-bar">
            <div class="info-box">
                <div class="info-label">Bill To (Customer)</div>
                <div class="info-content">
                    <strong>{{ $payment->name ?? 'Customer' }}</strong><br>
                    {{ $payment->address ?? $order->billing_address ?? 'Address not available' }}<br>
                    Email: {{ $payment->email ?? 'N/A' }}<br>
                    Phone: {{ $payment->contact ?? 'N/A' }}
                </div>
            </div>
            <div class="meta-badges">
                <div class="badge badge-green">
                    <span class="badge-value">PAID</span>
                    Status
                </div>
                <div class="badge badge-blue">
                    <span class="badge-value">{{ strtoupper($payment->method ?? 'N/A') }}</span>
                    Payment Method
                </div>
            </div>
        </div>
        
        <!-- Products -->
        <div class="products-section">
            <div class="section-head">Order Items</div>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Product Details</th>
                        <th class="text-center" style="width: 8%;">Qty</th>
                        <th class="text-right" style="width: 18%;">Rate (₹)</th>
                        <th class="text-right" style="width: 18%;">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @foreach($order->items as $item)
                        @php 
                            $itemTotal = $item->price * $item->quantity; 
                            $subtotal += $itemTotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="p-name">{{ $item->product->title ?? 'Product' }}</div>
                                @if($item->product->model_no)
                                    <div class="p-detail">Model: {{ $item->product->model_no }}</div>
                                @endif
                                <div class="p-serial">Product ID: VRTX-{{ str_pad($item->product_id ?? $item->id, 6, '0', STR_PAD_LEFT) }}</div>
                                <div class="p-serial">Machine S/No: VRTX-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</div>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">₹{{ number_format($item->price, 2) }}</td>
                            <td class="text-right">₹{{ number_format($itemTotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Totals -->
        <div class="totals-area">
            <div class="totals-box">
                @php $gst = $subtotal * 0.18; $total = $subtotal + $gst; @endphp
                <div class="totals-row">
                    <span class="t-label">Subtotal (Base Price)</span>
                    <span class="t-value">₹{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span class="t-label">CGST (9%)</span>
                    <span class="t-value">₹{{ number_format($subtotal * 0.09, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span class="t-label">SGST (9%)</span>
                    <span class="t-value">₹{{ number_format($subtotal * 0.09, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span class="t-label">Delivery Charges</span>
                    <span class="t-value" style="color: #2e7d32;">FREE</span>
                </div>
                <div class="totals-row final">
                    <span class="t-label-final">GRAND TOTAL</span>
                    <span class="t-value-final">₹{{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
        
        <!-- Amount Words -->
        <div class="amount-words">
            <span>Amount in Words:</span>
            <span>{{ ucfirst(\App\Helpers\Helper::numberToWords($total)) }} Rupees Only</span>
        </div>
    </div>
    
    <!-- ==================== PAGE 2 ==================== -->
    <div class="page2">
        <div class="page2-header">
            <h2>INVOICE DETAILS & WARRANTY INFORMATION</h2>
            <p>{{ $invoiceNumber }} | VERTEX ENTERPRISE | Page 2 of 2</p>
        </div>
        
        <!-- Warranty Banner -->
        <div class="warranty-banner">
            <div class="warranty-badge">
                <span class="w-badge-num">{{ $order->items->first()->product->warranty_months ?? 12 }}</span>
                <span class="w-badge-text">MONTHS</span>
            </div>
            <div class="warranty-text">
                <h3>WARRANTY CERTIFICATE</h3>
                <p><strong>Warranty Period:</strong> {{ $order->items->first()->product->warranty_months ?? 12 }} Months from date of invoice</p>
                <p><strong>Valid From:</strong> {{ $generatedDate }} | <strong>Valid Till:</strong> {{ date('d-m-Y', strtotime('+12 months', strtotime($order->created_at))) }}</p>
                <p><strong>Warranty Type:</strong> Manufacturing Defects Cover</p>
            </div>
        </div>
        
        <!-- Info Grid -->
        <div class="info-grid">
            <!-- Product Info -->
            <div class="info-card">
                <div class="info-card-title">Product Information</div>
                @foreach($order->items as $item)
                <div class="info-row">
                    <span class="info-row-label">Product</span>
                    <span class="info-row-value">{{ $item->product->title ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Model No</span>
                    <span class="info-row-value">{{ $item->product->model_no ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Product ID</span>
                    <span class="info-row-value">VRTX-{{ str_pad($item->product_id ?? $item->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Machine S/No</span>
                    <span class="info-row-value">VRTX-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Quantity</span>
                    <span class="info-row-value">{{ $item->quantity }} Unit(s)</span>
                </div>
                @endforeach
            </div>
            
            <!-- Tax Breakdown -->
            <div class="info-card">
                <div class="info-card-title">Tax Breakdown</div>
                <div class="info-row">
                    <span class="info-row-label">Base Amount</span>
                    <span class="info-row-value">₹{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">CGST (9%)</span>
                    <span class="info-row-value">₹{{ number_format($subtotal * 0.09, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">SGST (9%)</span>
                    <span class="info-row-value">₹{{ number_format($subtotal * 0.09, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Total GST</span>
                    <span class="info-row-value">₹{{ number_format($gst, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Delivery</span>
                    <span class="info-row-value" style="color: #2e7d32;">FREE</span>
                </div>
                <div class="info-row" style="background: #173152; color: white; padding: 8px; margin: 8px -12px -12px; border-radius: 0 0 5px 5px;">
                    <span style="color: white;">Total Amount</span>
                    <span style="color: #F67325; font-weight: 700;">₹{{ number_format($total, 2) }}</span>
                </div>
            </div>
            
            <!-- Bank Details -->
            <div class="info-card">
                <div class="info-card-title">Bank Details</div>
                <div class="info-row">
                    <span class="info-row-label">Account Name</span>
                    <span class="info-row-value">Vertex Enterprise</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Account Number</span>
                    <span class="info-row-value">XXXXXXXXXXXX</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">IFSC Code</span>
                    <span class="info-row-value">XXXX000XXXX</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Bank</span>
                    <span class="info-row-value">State Bank of India</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Branch</span>
                    <span class="info-row-value">Surat Main Branch</span>
                </div>
            </div>
            
            <!-- Invoice Info -->
            <div class="info-card">
                <div class="info-card-title">Invoice Information</div>
                <div class="info-row">
                    <span class="info-row-label">Invoice No</span>
                    <span class="info-row-value">{{ $invoiceNumber }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Invoice Date</span>
                    <span class="info-row-value">{{ $generatedDate }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Order ID</span>
                    <span class="info-row-value">#{{ $order->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Payment ID</span>
                    <span class="info-row-value">{{ $order->razorpay_payment_id ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Payment Method</span>
                    <span class="info-row-value">{{ strtoupper($payment->method ?? 'N/A') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Terms -->
        <div class="terms-section">
            <div class="terms-title">Terms & Conditions</div>
            <ol class="terms-list">
                <li>Goods once sold will not be taken back or exchanged under any circumstances.</li>
                <li>Warranty is valid only for manufacturing defects and not for physical damage, misuse, or unauthorized repairs.</li>
                <li>Payment should be made within the stipulated time to avoid order cancellation.</li>
                <li>Delivery time may vary based on location and product availability (7-15 business days).</li>
                <li>This invoice is valid as proof of purchase for warranty claims and service requests.</li>
                <li>Transportation costs for warranty service visits shall be borne by the customer.</li>
                <li>Regular maintenance as per user manual is required for warranty validity.</li>
            </ol>
        </div>
        
        <!-- Signatures -->
        <div class="signatures">
            <div class="sign-box">
                <div class="sign-label">Customer Signature</div>
                <div class="sign-line">
                    <div class="sign-name">{{ $payment->name ?? 'Customer' }}</div>
                </div>
            </div>
            <div class="sign-box">
                <div class="sign-label">For Vertex Enterprise</div>
                <div class="sign-line">
                    <div class="sign-name">Authorized Signatory</div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="page-footer">
            <div class="footer-co">VERTEX ENTERPRISE</div>
            <div class="footer-text">Thank you for your business! | Computer-generated invoice | © 2026 Vertex Enterprise</div>
        </div>
    </div>
</body>
</html>
