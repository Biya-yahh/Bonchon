{{-- resources/views/kiosk/checkout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Checkout - Bonchon KIOSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }
        
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .checkout-header {
            background: #dc2626;
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }
        
        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-circle {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-circle i {
            font-size: 32px;
            color: #dc2626;
        }
        
        .brand-text {
            color: white;
            font-size: 28px;
            font-weight: 800;
        }
        
        .back-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 30px;
        }
        
        .order-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .order-header {
            background: #1f2937;
            color: white;
            padding: 20px 25px;
        }
        
        .order-header h2 {
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .order-items {
            padding: 20px 25px;
            max-height: 450px;
            overflow-y: auto;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #eef2f6;
        }
        
        .item-name {
            font-weight: 700;
            font-size: 17px;
            color: #1e293b;
        }
        
        .item-meta {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
        }
        
        .item-price {
            font-weight: 600;
            color: #0f172a;
        }
        
        .item-quantity {
            background: #f1f5f9;
            padding: 5px 12px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 15px;
            min-width: 65px;
            text-align: center;
        }
        
        .totals-section {
            background: #f8fafc;
            padding: 20px 25px;
            border-top: 2px solid #e2e8f0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        
        .total-row.final {
            font-size: 22px;
            font-weight: 800;
            color: #dc2626;
            border-top: 2px dashed #cbd5e1;
            margin-top: 10px;
            padding-top: 15px;
        }
        
        .payment-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            padding: 25px;
            position: sticky;
            top: 20px;
        }
        
        .payment-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #eef2f6;
            padding-bottom: 15px;
        }
        
        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .method-btn {
            flex: 1;
            padding: 14px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 60px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .method-btn.active {
            border-color: #dc2626;
            background: #fff5f5;
            color: #dc2626;
        }
        
        .cash-input {
            width: 100%;
            padding: 14px 18px;
            font-size: 24px;
            font-weight: 600;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            text-align: right;
        }
        
        .cash-input:focus {
            outline: none;
            border-color: #dc2626;
        }
        
        .change-box {
            background: #f1f5f9;
            border-radius: 20px;
            padding: 15px;
            margin-top: 15px;
            text-align: center;
        }
        
        .change-amount {
            font-size: 28px;
            font-weight: 800;
            color: #10b981;
        }
        
        .insufficient {
            color: #dc2626;
            font-size: 14px;
            margin-top: 8px;
        }
        
        .process-btn {
            width: 100%;
            background: #dc2626;
            border: none;
            padding: 16px;
            font-size: 18px;
            font-weight: 700;
            border-radius: 60px;
            color: white;
            margin-top: 25px;
            transition: all 0.2s;
        }
        
        .process-btn:hover:not(:disabled) {
            background: #b91c1c;
            transform: scale(0.98);
        }
        
        .process-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
        }
        
        @media (max-width: 850px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .payment-card {
                position: static;
            }
        }
        
        .toast-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border-radius: 40px;
            z-index: 2000;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <div class="checkout-header">
        <div class="logo-area">
            <div class="logo-circle">
                <i class="fas fa-drumstick-bite"></i>
            </div>
            <div class="brand-text">Bonchon KIOSK</div>
        </div>
        <a href="{{ route('kiosk.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Menu
        </a>
    </div>

    <div class="checkout-grid">
        <!-- Order Summary -->
        <div class="order-card">
            <div class="order-header">
                <h2><i class="fas fa-receipt"></i> Your Order Summary</h2>
            </div>
            <div class="order-items" id="orderItemsList">
                @forelse($cartItems as $item)
                    <div class="order-item">
                        <div class="order-item-details">
                            <div class="item-name">{{ $item['name'] }}</div>
                            <div class="item-meta">${{ number_format($item['price'], 2) }} each</div>
                        </div>
                        <div class="item-quantity">x{{ $item['quantity'] }}</div>
                        <div class="item-price">${{ number_format($item['subtotal'], 2) }}</div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                        <p>Your cart is empty</p>
                        <a href="{{ route('kiosk.index') }}" class="btn btn-danger mt-2">Browse Menu</a>
                    </div>
                @endforelse
            </div>
            <div class="totals-section">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>Tax (10%):</span>
                    <span>${{ number_format($tax, 2) }}</span>
                </div>
                <div class="total-row final">
                    <span><strong>TOTAL</strong></span>
                    <span id="totalAmount">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Section -->
        <div class="payment-card">
            <div class="payment-title">
                <i class="fas fa-credit-card"></i> Payment Method
            </div>
            
            <div class="payment-methods">
                <div class="method-btn active" data-method="cash" id="cashMethodBtn">
                    <i class="fas fa-money-bill-wave"></i> Cash
                </div>
                <div class="method-btn" data-method="card" id="cardMethodBtn">
                    <i class="fas fa-credit-card"></i> Card
                </div>
            </div>
            
            <form id="paymentForm" action="{{ route('kiosk.process') }}" method="POST">
                @csrf
                <div id="cashSection">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cash Received ($)</label>
                        <input type="number" name="cash_received" id="cashReceived" class="cash-input" step="0.01" min="0">
                    </div>
                    <div class="change-box">
                        <div class="text-muted mb-1">Change Due</div>
                        <div class="change-amount" id="changeAmount">$0.00</div>
                    </div>
                    <div id="insufficientMsg" class="insufficient" style="display: none;">⚠️ Insufficient cash received</div>
                </div>
                
                <div id="cardSection" style="display: none;">
                    <div class="text-center p-4">
                        <i class="fas fa-credit-card fa-3x mb-3 text-danger"></i>
                        <p>Please tap or insert your card on the terminal.</p>
                        <div class="alert alert-light">💳 Card payment will be processed securely</div>
                    </div>
                </div>
                
                <input type="hidden" name="payment_method" id="paymentMethod" value="cash">
                <button type="submit" class="process-btn" id="processBtn">Complete Order</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const total = {{ $total }};
    let selectedMethod = 'cash';
    
    // Payment method switching
    $('#cashMethodBtn, #cardMethodBtn').click(function() {
        selectedMethod = $(this).data('method');
        $('#cashMethodBtn, #cardMethodBtn').removeClass('active');
        $(this).addClass('active');
        
        if (selectedMethod === 'cash') {
            $('#cashSection').show();
            $('#cardSection').hide();
            $('#paymentMethod').val('cash');
        } else {
            $('#cashSection').hide();
            $('#cardSection').show();
            $('#paymentMethod').val('card');
        }
        
        validateCash();
    });
    
    // Cash input validation
    $('#cashReceived').on('input', function() {
        validateCash();
    });
    
    function validateCash() {
        if (selectedMethod !== 'cash') {
            $('#processBtn').prop('disabled', false);
            return;
        }
        
        const cashReceived = parseFloat($('#cashReceived').val());
        
        if (isNaN(cashReceived) || cashReceived < total) {
            $('#processBtn').prop('disabled', true);
            $('#insufficientMsg').show();
            if (!isNaN(cashReceived)) {
                const change = cashReceived - total;
                $('#changeAmount').text(`$${change.toFixed(2)}`);
                if (change < 0) {
                    $('#changeAmount').css('color', '#dc2626');
                } else {
                    $('#changeAmount').css('color', '#10b981');
                }
            } else {
                $('#changeAmount').text('$0.00');
                $('#changeAmount').css('color', '#10b981');
            }
        } else {
            $('#processBtn').prop('disabled', false);
            $('#insufficientMsg').hide();
            const change = cashReceived - total;
            $('#changeAmount').text(`$${change.toFixed(2)}`);
            $('#changeAmount').css('color', '#10b981');
        }
    }
    
    // Form validation before submit
    $('#paymentForm').on('submit', function(e) {
        if (selectedMethod === 'cash') {
            const cashReceived = parseFloat($('#cashReceived').val());
            if (isNaN(cashReceived) || cashReceived < total) {
                e.preventDefault();
                showToast('Please enter sufficient cash amount', 'error');
                return false;
            }
        }
        
        showToast('Processing your order...', 'info');
        return true;
    });
    
    function showToast(message, type = 'success') {
        const toast = $(`<div class="toast-message">${message}</div>`);
        if (type === 'error') toast.css('background', '#dc2626');
        if (type === 'info') toast.css('background', '#3b82f6');
        $('body').append(toast);
        setTimeout(() => toast.fadeOut(300, function() { $(this).remove(); }), 2000);
    }
    
    // Initial validation
    validateCash();
</script>
</body>
</html>