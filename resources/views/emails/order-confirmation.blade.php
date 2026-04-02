<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="background: linear-gradient(135deg, #173152, #F67325); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 28px;">Vertex Enterprise</h1>
        <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0;">Premium Food Machinery Solutions</p>
    </div>
    
    <div style="background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; border: 1px solid #ddd;">
        <h2 style="color: #173152; margin-top: 0;">Order Confirmed! 🎉</h2>
        
        <p>Dear {{ $payment->name ?? 'Customer' }},</p>
        
        <p>Thank you for your order! We are pleased to confirm that your order has been successfully placed.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #F67325;">
            <h3 style="color: #173152; margin-top: 0;">Order Details</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: #666;">Order ID:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #173152;">#{{ $order->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;">Product:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #173152;">{{ $order->items->first()->product->title ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;">Amount Paid:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #F67325; font-size: 18px;">₹{{ number_format($order->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;">Payment Method:</td>
                    <td style="padding: 8px 0;">{{ strtoupper($payment->method ?? 'Direct') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;">Payment ID:</td>
                    <td style="padding: 8px 0; font-size: 12px; color: #666;">{{ $payment->razorpay_payment_id ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h3 style="color: #173152; margin-top: 0;">Delivery Address</h3>
            <p style="margin: 0; color: #555;">{{ $payment->address ?? 'N/A' }}</p>
        </div>
        
        <p style="background: #e8f5e9; padding: 15px; border-radius: 8px; color: #2e7d32;">
            <strong>✅ Your order is being processed!</strong><br>
            Our team will contact you shortly to confirm delivery details.
        </p>
        
        <div style="background: #fff3e0; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #FFB74D;">
            <h3 style="color: #E65100; margin-top: 0;">📎 Documents Attached</h3>
            <p style="margin-bottom: 10px;">Please find the following documents attached with this email:</p>
            <ul style="color: #666; padding-left: 20px;">
                <li><strong>Invoice</strong> - Official purchase receipt with GST details</li>
                <li><strong>Warranty Card</strong> - {{ $order->items->first()->product->warranty_months ?? 12 }} months warranty certificate</li>
                <li><strong>Delivery Challan</strong> - For delivery verification</li>
            </ul>
            <p style="margin-top: 10px; font-size: 12px; color: #666;">Please keep these documents safe for future reference and warranty claims.</p>
        </div>
        
        <p>If you have any questions, feel free to contact us:</p>
        <ul style="color: #666;">
            <li>📧 Email: support@vertexenterprise.com</li>
            <li>📞 Phone: +91 98765 43210</li>
        </ul>
        
        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
        
        <p style="text-align: center; color: #999; font-size: 12px;">
            Thank you for choosing <strong>Vertex Enterprise</strong>!<br>
            © 2026 Vertex Enterprise. All rights reserved.
        </p>
    </div>
    
</body>
</html>
