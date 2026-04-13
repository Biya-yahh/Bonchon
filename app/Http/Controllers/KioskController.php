<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class KioskController extends Controller
{
    private function getMenu()
    {
        return [
            ['id' => 1, 'name' => 'Soy Garlic Chicken', 'price' => 12.99, 'category' => 'Chicken', 'image' => 'soy_garlic.webp', 'description' => 'Signature soy garlic flavor'],
            ['id' => 2, 'name' => 'Hot & Spicy Chicken', 'price' => 13.99, 'category' => 'Chicken', 'image' => 'spicy.webp', 'description' => 'Spicy gochujang glaze'],
            ['id' => 3, 'name' => 'Honey Citrus Chicken', 'price' => 13.99, 'category' => 'Chicken', 'image' => 'honey.webp', 'description' => 'Sweet honey with citrus'],
            ['id' => 4, 'name' => 'Mango Habanero', 'price' => 13.99, 'category' => 'Chicken', 'image' => 'mango.webp', 'description' => 'Sweet mango & spicy habanero'],
            ['id' => 5, 'name' => 'Kimchi Fried Rice', 'price' => 9.99, 'category' => 'Rice', 'image' => 'kimchi.png', 'description' => 'With fried egg on top'],
            ['id' => 6, 'name' => 'Bibimbap', 'price' => 11.99, 'category' => 'Rice', 'image' => 'bibimbap.webp', 'description' => 'Mixed rice with vegetables'],
            ['id' => 7, 'name' => 'Bulgogi Rice Bowl', 'price' => 10.99, 'category' => 'Rice', 'image' => 'bulgogi.webp', 'description' => 'Marinated beef with rice'],
            ['id' => 8, 'name' => 'Korean Wings (6pcs)', 'price' => 8.99, 'category' => 'Chicken', 'image' => 'wings.webp', 'description' => 'Choice of sauce'],
            ['id' => 9, 'name' => 'Tteokbokki', 'price' => 7.99, 'category' => 'Appetizers', 'image' => 'tteok.png', 'description' => 'Spicy rice cakes'],
            ['id' => 10, 'name' => 'Korean Dumplings', 'price' => 6.99, 'category' => 'Appetizers', 'image' => 'dumpling.webp', 'description' => '8 pcs with sauce'],
            ['id' => 11, 'name' => 'Japchae', 'price' => 10.99, 'category' => 'Noodles', 'image' => 'chapchae.webp', 'description' => 'Glass noodles with veggies'],
            ['id' => 12, 'name' => 'Korean Yogurt Drink', 'price' => 2.99, 'category' => 'Beverages', 'image' => 'yogurt.webp', 'description' => 'Refreshing yogurt'],
            ['id' => 13, 'name' => 'Bubble Tea', 'price' => 4.99, 'category' => 'Beverages', 'image' => 'tea.webp', 'description' => 'Milk tea with pearls'],
            ['id' => 14, 'name' => 'Soda', 'price' => 1.99, 'category' => 'Beverages', 'image' => 'soda.webp', 'description' => 'Coke, Sprite, or Fanta']
        ];
    }

    public function home()
    {
        return view('kiosk.home');
    }

    public function index()
    {
        $menu = $this->getMenu();
        $categories = array_unique(array_column($menu, 'category'));
        return view('kiosk.index', compact('menu', 'categories'));
    }

    public function addToCart(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->id;
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $request->name,
                'price' => (float)$request->price,
                'quantity' => 1
            ];
        }
        
        Session::put('cart', $cart);
        
        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'itemCount' => count($cart),
            'total' => $total,
            'cart' => $cart
        ]);
    }

    public function getCart()
    {
        $cart = Session::get('cart', []);
        $items = [];
        $total = 0;
        
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $items[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
        
        return response()->json([
            'success' => true,
            'items' => $items,
            'total' => $total,
            'count' => count($cart)
        ]);
    }

    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->id;
        
        if ($request->action == 'increase') {
            if (isset($cart[$id])) {
                $cart[$id]['quantity']++;
            }
        } elseif ($request->action == 'decrease') {
            if (isset($cart[$id])) {
                $cart[$id]['quantity']--;
                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            }
        } elseif ($request->action == 'remove') {
            unset($cart[$id]);
        }
        
        Session::put('cart', $cart);
        
        // Recalculate
        $items = [];
        $total = 0;
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $items[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
        
        return response()->json([
            'success' => true,
            'items' => $items,
            'total' => $total,
            'count' => count($cart)
        ]);
    }

    public function clearCart()
    {
        Session::forget('cart');
        return response()->json(['success' => true]);
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('kiosk.index')->with('error', 'Your cart is empty');
        }
        
        $cartItems = [];
        $subtotal = 0;
        
        foreach ($cart as $item) {
            $subtotalItem = $item['price'] * $item['quantity'];
            $cartItems[] = [
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotalItem
            ];
            $subtotal += $subtotalItem;
        }
        
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;
        
        return view('kiosk.checkout', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function processOrder(Request $request)
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('kiosk.index')->with('error', 'Your cart is empty');
        }

        $orderNumber = 'BON-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        
        $items = [];
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotalItem = $item['price'] * $item['quantity'];
            $items[] = [
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $subtotalItem
            ];
            $subtotal += $subtotalItem;
        }
        
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;
        
        $order = [
            'order_number' => $orderNumber,
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'date' => now()->format('Y-m-d H:i:s'),
            'cash_received' => $request->cash_received,
            'change' => $request->cash_received ? $request->cash_received - $total : null
        ];
        
        Session::put('last_order', $order);
        Session::forget('cart');
        
        return redirect()->route('kiosk.receipt');
    }

    public function receipt()
    {
        $order = Session::get('last_order');
        if (!$order) {
            return redirect()->route('kiosk.home');
        }
        return view('kiosk.receipt', compact('order'));
    }

    public function newOrder()
    {
        Session::forget('cart');
        Session::forget('last_order');
        return redirect()->route('kiosk.index');
    }
}