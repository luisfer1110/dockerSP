<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function getCart(Request $request): Cart
    {
        $sessionId = $request->session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId], ['status' => 'active', 'total' => 0]);
    }

    public function index(Request $request)
    {
        $cart = $this->getCart($request)->load(['items.product']);
        return view('carrito.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'nullable|integer|min:1'
        ]);
        $qty = $data['quantity'] ?? 1;
        $cart = $this->getCart($request);

        $item = CartItem::firstOrNew([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $qty;
        $item->unit_price = $product->price;
        $item->subtotal = $item->quantity * $item->unit_price;
        $item->save();

        // actualizar total del carrito
        $cart->total = CartItem::where('cart_id', $cart->id)->sum('subtotal');
        $cart->save();

        return redirect()->route('carrito.index')->with('status', 'Producto agregado al carrito');
    }

    public function remove(Request $request, CartItem $item)
    {
        $cart = $this->getCart($request);
        if ($item->cart_id === $cart->id) {
            $item->delete();
            $cart->total = CartItem::where('cart_id', $cart->id)->sum('subtotal');
            $cart->save();
        }
        return redirect()->route('carrito.index')->with('status', 'Item eliminado');
    }
}
