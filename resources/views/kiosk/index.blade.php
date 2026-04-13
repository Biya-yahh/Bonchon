<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Bonchon KIOSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
            height: 100vh;
        }
        
        .kiosk-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .kiosk-header {
            background: #dc2626;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-img {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-img img {
            width: 70%;
            height: 70%;
            object-fit: contain;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            margin-left: 15px;
        }
        
        .new-order-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            cursor: pointer;
        }
        
        .kiosk-main {
            flex: 1;
            display: flex;
            overflow: hidden;
        }
        
        .menu-section {
            flex: 2;
            overflow-y: auto;
            padding: 20px;
        }
        
        .category-buttons {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        
        .category-btn {
            padding: 10px 20px;
            background: white;
            border: 2px solid #dc2626;
            color: #dc2626;
            border-radius: 25px;
            cursor: pointer;
            white-space: nowrap;
        }
        
        .category-btn.active {
            background: #dc2626;
            color: white;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .menu-item {
            background: white;
            border-radius: 15px;
            padding: 15px;
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .menu-item:active {
            transform: scale(0.98);
        }
        
        .menu-image {
            width: 100%;
            height: 150px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .menu-name {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0 5px;
        }
        
        .menu-price {
            color: #dc2626;
            font-size: 18px;
            font-weight: bold;
        }
        
        .cart-section {
            width: 350px;
            background: white;
            border-left: 2px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }
        
        .cart-header {
            background: #1f2937;
            color: white;
            padding: 15px;
            text-align: center;
        }
        
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: bold;
            font-size: 14px;
        }
        
        .cart-item-price {
            font-size: 12px;
            color: #6c757d;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .quantity-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
        
        .quantity-btn.remove {
            background: #6c757d;
        }
        
        .cart-footer {
            padding: 15px;
            border-top: 2px solid #e5e7eb;
        }
        
        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 12px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .checkout-btn:disabled {
            background: #e5e7eb;
            cursor: not-allowed;
        }
        
        .clear-cart-btn {
            width: 100%;
            padding: 8px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .empty-cart {
            text-align: center;
            color: #6c757d;
            padding: 30px;
        }
        
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
        }
        
        @media (max-width: 768px) {
            .cart-section {
                width: 280px;
            }
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="kiosk-container">
        <div class="kiosk-header">
            <div style="display: flex; align-items: center;">
                <div class="logo-img">
                    <img src="{{ asset('src/images/logo.png') }}" alt="Logo">
                </div>
                <div class="logo-text">Bonchon</div>
            </div>
            <button class="new-order-btn" onclick="newOrder()">
                <i class="fas fa-plus"></i> New Order
            </button>
        </div>
        
        <div class="kiosk-main">
            <div class="menu-section">
                <div class="category-buttons">
                    <button class="category-btn active" data-category="all">All</button>
                    @foreach($categories as $cat)
                        <button class="category-btn" data-category="{{ $cat }}">{{ $cat }}</button>
                    @endforeach
                </div>
                
                <div class="menu-grid">
                    @foreach($menu as $item)
                        <div class="menu-item" data-id="{{ $item['id'] }}" data-name="{{ $item['name'] }}" data-price="{{ $item['price'] }}" data-category="{{ $item['category'] }}">
                            <div class="menu-image">
                                <img src="{{ asset('src/images/' . $item['image']) }}" alt="{{ $item['name'] }}">
                            </div>
                            <div class="menu-name">{{ $item['name'] }}</div>
                            <div class="menu-price">${{ number_format($item['price'], 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="cart-section">
                <div class="cart-header">
                    <h4><i class="fas fa-shopping-cart"></i> Your Order</h4>
                </div>
                <div class="cart-items" id="cartItems">
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket fa-3x mb-2"></i>
                        <p>Cart is empty</p>
                    </div>
                </div>
                <div class="cart-footer">
                    <div class="cart-total">
                        <span>Total:</span>
                        <span id="cartTotal">$0.00</span>
                    </div>
<button class="checkout-btn" onclick="goToCheckout()">Checkout</button>

<script>
function goToCheckout() {
    window.location.href = '{{ route("kiosk.checkout") }}';
}
</script>                      
                    </button>
                    <button class="clear-cart-btn" id="clearCartBtn" onclick="clearCart()" style="display: none;">
                        Clear Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function loadCart() {
            $.ajax({
                url: '{{ route("kiosk.getCart") }}',
                method: 'GET',
                success: function(response) {
                    updateCart(response.items, response.total, response.count);
                }
            });
        }
        
        function updateCart(items, total, count) {
            const container = $('#cartItems');
            
            if (count === 0) {
                container.html('<div class="empty-cart"><i class="fas fa-shopping-basket fa-3x mb-2"></i><p>Cart is empty</p></div>');
                $('#checkoutBtn').prop('disabled', true);
                $('#clearCartBtn').hide();
                $('#cartTotal').text('$0.00');
                return;
            }
            
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="updateQty(${item.id}, 'decrease')">-</button>
                            <span>${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQty(${item.id}, 'increase')">+</button>
                            <button class="quantity-btn remove" onclick="updateQty(${item.id}, 'remove')">×</button>
                        </div>
                    </div>
                `;
            });
            
            container.html(html);
            $('#cartTotal').text('$' + total.toFixed(2));
            $('#checkoutBtn').prop('disabled', false);
            $('#clearCartBtn').show();
        }
        
        function updateQty(id, action) {
            $.ajax({
                url: '{{ route("kiosk.update") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    action: action
                },
                success: function(response) {
                    updateCart(response.items, response.total, response.count);
                    showToast('Cart updated');
                }
            });
        }
        
        $('.menu-item').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const price = $(this).data('price');
            
            $.ajax({
                url: '{{ route("kiosk.add") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    name: name,
                    price: price
                },
                success: function() {
                    showToast('Added to cart!');
                    loadCart();
                }
            });
        });
        
        function clearCart() {
            if (confirm('Clear all items?')) {
                $.ajax({
                    url: '{{ route("kiosk.clear") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function() {
                        loadCart();
                        showToast('Cart cleared');
                    }
                });
            }
        }
        
        function goToCheckout() {
            window.location.href = '{{ route("kiosk.checkout") }}';
        }
        
        function newOrder() {
            if (confirm('Start new order?')) {
                clearCart();
            }
        }
        
        $('.category-btn').on('click', function() {
            $('.category-btn').removeClass('active');
            $(this).addClass('active');
            const cat = $(this).data('category');
            
            $('.menu-item').each(function() {
                if (cat === 'all' || $(this).data('category') === cat) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        function showToast(msg) {
            $('.toast').remove();
            $('body').append('<div class="toast">' + msg + '</div>');
            setTimeout(() => $('.toast').fadeOut(300, function() { $(this).remove(); }), 1500);
        }
        
        loadCart();
    </script>
</body>
</html>