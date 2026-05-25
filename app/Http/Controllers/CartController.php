<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    const FREE_DELIVERY_FROM = 2000;
    const DELIVERY_COST = 80;

    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'sum' => $product->price * $qty,
                ];
                $subtotal += $product->price * $qty;
            }
        }

        $delivery = $subtotal >= self::FREE_DELIVERY_FROM || $subtotal == 0 ? 0 : self::DELIVERY_COST;

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total' => $subtotal + $delivery,
        ]);
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $qty = max(1, (int) $request->input('qty', 1));

        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id] += $qty;
        } else {
            $cart[$id] = $qty;
        }
        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Товар «' . $product->name . '» додано до кошика.');
    }

    public function update(Request $request, $id)
    {
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id] = $qty;
            session(['cart' => $cart]);
        }
        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', 'Товар видалено з кошика.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Кошик очищено.');
    }
}
