<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Receipt - Bonchon KIOSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .receipt {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .receipt-header {
            background: #dc2626;
            color: white;
            text-align: center;
            padding: 30px;
        }
        
        .receipt-body {
            padding: 30px;
        }
        
        .order-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .receipt-items {
            margin: 20px 0;
        }
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e5e7eb;
        }
        
        .total-line {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-weight: bold;
        }
        
        .grand-total {
            font-size: 20px;
            color: #dc2626;
            border-top: 2px solid #dc2626;
            margin-top: 10px;
            padding-top: 15px;
        }
        
        .thankyou {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .receipt-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-primary {
            background: #dc2626;
            border: none;
            flex: 1;
            padding: 12px;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            flex: 1;
            padding: 12px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .receipt {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <img src="{{ asset('src/images/logo.png') }}" alt="Bonchon Logo" style="width: 80px; height: 80px; margin-bottom: 10px; background: white; border-radius: 50%; padding: 10px;">
            <h2>Bonchon</h2>
            <p>Korean Fried Chicken</p>
        </div>
        
        <div class="receipt-body">
            <div class="order-info">
                <div><strong>Order #:</strong> {{ $order['order_number'] }}</div>
                <div><strong>Date:</strong> {{ $order['date'] }}</div>
                <div><strong>Payment:</strong> {{ ucfirst($order['payment_method']) }}</div>
            </div>
            
            <h5>Order Details</h5>
            <div class="receipt-items">
                @foreach($order['items'] as $item)
                    <div class="receipt-item">
                        <div>
                            {{ $item['name'] }}
                            <br>
                            <small>x{{ $item['quantity'] }}</small>
                        </div>
                        <div>${{ number_format($item['subtotal'], 2) }}</div>
                    </div>
                @endforeach
            </div>
            
            <div class="total-line">
                <span>Subtotal:</span>
                <span>${{ number_format($order['subtotal'], 2) }}</span>
            </div>
            <div class="total-line">
                <span>Tax (10%):</span>
                <span>${{ number_format($order['tax'], 2) }}</span>
            </div>
            <div class="total-line grand-total">
                <span>Total:</span>
                <span>${{ number_format($order['total'], 2) }}</span>
            </div>
            
            @if($order['cash_received'])
                <div class="total-line">
                    <span>Cash:</span>
                    <span>${{ number_format($order['cash_received'], 2) }}</span>
                </div>
                <div class="total-line">
                    <span>Change:</span>
                    <span>${{ number_format($order['change'], 2) }}</span>
                </div>
            @endif
            
            <div class="thankyou">
                <i class="fas fa-smile" style="font-size: 32px; color: #dc2626;"></i>
                <h5 class="mt-2">Thank You!</h5>
                <p>Your order is being prepared</p>
                <p class="small">Please wait for your order number to be called</p>
            </div>
        </div>
        
        <div class="receipt-footer">
            <p>123 Food Street, Downtown City</p>
            <p>Tel: +1 (234) 567-8900</p>
            <p>www.bonchon.com</p>
        </div>
        
        <div class="receipt-body no-print">
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <a href="{{ route('kiosk.new') }}" class="btn btn-secondary">
                    <i class="fas fa-plus"></i> New Order
                </a>
            </div>
        </div>
    </div>
</body>
</html>