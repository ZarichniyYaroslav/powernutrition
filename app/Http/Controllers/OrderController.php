<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Кошик порожній.');
        }

        $items = [];
        $subtotal = 0;
        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = ['product' => $product, 'qty' => $qty, 'sum' => $product->price * $qty];
                $subtotal += $product->price * $qty;
            }
        }
        $delivery = $subtotal >= CartController::FREE_DELIVERY_FROM ? 0 : CartController::DELIVERY_COST;

        return view('cart.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total' => $subtotal + $delivery,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Кошик порожній.');
        }

        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'delivery_method' => 'required|in:nova_poshta,nova_poshta_courier,ukrposhta,self',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'payment_method' => 'required|in:card,cod,cash',
            'comment' => 'nullable|string|max:1000',
        ];

        $messages = [
            'customer_name.required' => 'Вкажіть Ваше ім\'я та прізвище.',
            'customer_phone.required' => 'Вкажіть номер телефону.',
            'customer_email.required' => 'Вкажіть Email.',
            'customer_email.email' => 'Невірний формат Email.',
            'city.required' => 'Вкажіть місто.',
            'address.required' => 'Вкажіть адресу або відділення.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->route('checkout')
                ->withErrors($validator)
                ->withInput();
        }

        // Рахуємо суму
        $subtotal = 0;
        $itemsData = [];
        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal += $product->price * $qty;
                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                ];
            }
        }
        $delivery = $subtotal >= CartController::FREE_DELIVERY_FROM ? 0 : CartController::DELIVERY_COST;

        $order = DB::transaction(function () use ($request, $subtotal, $delivery, $itemsData) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'PN-' . strtoupper(uniqid()),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'delivery_method' => $request->delivery_method,
                'city' => $request->city,
                'address' => $request->address,
                'payment_method' => $request->payment_method,
                'comment' => $request->comment,
                'subtotal' => $subtotal,
                'delivery_cost' => $delivery,
                'total' => $subtotal + $delivery,
                'status' => 'new',
            ]);

            foreach ($itemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.success', $order->id);
    }

    public function success($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('cart.success', ['order' => $order]);
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('orders.index', ['orders' => $orders]);
    }

    public function show($id)
    {
        $order = Order::with('items')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        return view('orders.show', ['order' => $order]);
    }
}
