<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $cartItems = $cart ? $cart->items : collect();
        $savedForLater = collect();
        $subtotal = $cart ? $cart->subtotal : 0;
        $tax = $cart ? $cart->tax_total : 0;
        $total = $cart ? $cart->total : 0;
        return view('frontend.cart.index', compact('cartItems', 'savedForLater', 'subtotal', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::active()->visible()->findOrFail($request->product_id);

        if ($product->max_order_qty && $request->quantity > $product->max_order_qty) {
            return back()->withErrors(['quantity' => "Maximum order quantity is {$product->max_order_qty}"]);
        }

        $cart = $this->cartService->getOrCreateCart();
        $variant = $request->variant_id ? ProductVariant::find($request->variant_id) : null;

        $existingItem = $cart->items()->where('product_id', $product->id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $request->quantity);
            $existingItem->update([
                'subtotal' => $existingItem->quantity * $existingItem->unit_price,
                'total' => $existingItem->subtotal + $existingItem->tax_total,
            ]);
        } else {
            $unitPrice = $variant ? $variant->price : $product->price;
            $tax = 0;
            if (config('marketplace.tax.enabled') && $product->is_taxable) {
                $taxRate = config('marketplace.tax.default_rate');
                $tax = ($unitPrice * $request->quantity * $taxRate) / 100;
            }

            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $request->variant_id,
                'vendor_id' => $product->vendor_id,
                'quantity' => $request->quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $unitPrice * $request->quantity,
                'tax_total' => $tax,
                'total' => ($unitPrice * $request->quantity) + $tax,
            ]);
        }

        $this->cartService->recalculate($cart);

        if ($request->ajax()) {
            return $this->cartJsonResponse($cart, 'Item added to cart');
        }

        return redirect()->route('cart.index')->with('success', 'Item added to cart');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:100']);

        $item = CartItem::findOrFail($id);
        $item->update([
            'quantity' => $request->quantity,
            'subtotal' => $request->quantity * $item->unit_price,
            'total' => ($request->quantity * $item->unit_price) + $item->tax_total,
        ]);
        $this->cartService->recalculate($item->cart);
        $cart = $item->cart->fresh()->load('items');

        return $this->cartJsonResponse($cart, 'Cart updated');
    }

    public function remove($id)
    {
        $item = CartItem::findOrFail($id);
        $cart = $item->cart;
        $item->delete();
        $this->cartService->recalculate($cart);
        $cart = $cart->fresh()->load('items');

        if (request()->ajax()) {
            return $this->cartJsonResponse($cart, 'Item removed from cart');
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }

    public function clear()
    {
        $cart = $this->cartService->getCart();
        if ($cart) {
            $cart->items()->delete();
            $this->cartService->recalculate($cart);
            $cart = $cart->fresh()->load('items');
        }

        if (request()->ajax()) {
            return $this->cartJsonResponse($cart, 'Cart cleared');
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        try {
            $cart = $this->cartService->getCart();
            $this->cartService->applyCoupon($cart, $request->code);
            return redirect()->route('cart.index')->with('success', 'Coupon applied successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['coupon' => $e->getMessage()]);
        }
    }

    public function removeCoupon()
    {
        $cart = $this->cartService->getCart();
        $this->cartService->removeCoupon($cart);

        return redirect()->route('cart.index')->with('success', 'Coupon removed');
    }

    public function count()
    {
        return response()->json([
            'count' => $this->cartService->getCartCount(),
        ]);
    }

    public function restoreSession(Request $request)
    {
        $request->validate(['session_id' => 'required|string']);

        session(['cart_session_id' => $request->session_id]);

        $count = $this->cartService->getCartCount();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    private function cartJsonResponse($cart, string $message)
    {
        $items = $cart && $cart->items ? $cart->items : collect();
        return response()->json([
            'success' => true,
            'message' => $message,
            'cart_count' => $items->sum('quantity'),
            'session_id' => $cart && !$cart->user_id ? $cart->session_id : null,
            'subtotal' => $cart ? (float) $cart->subtotal : 0,
            'tax' => $cart ? (float) $cart->tax_total : 0,
            'total' => $cart ? (float) $cart->total : 0,
            'empty' => $items->count() === 0,
            'items' => $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'subtotal' => (float) $item->total,
                    'quantity' => $item->quantity,
                ];
            })->values(),
        ]);
    }
}
