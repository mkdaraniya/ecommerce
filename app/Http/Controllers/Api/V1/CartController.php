<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        $cart = $this->cartService->getCart();
        if (!$cart) {
            return response()->json(['success' => true, 'data' => ['items' => [], 'total' => 0]]);
        }
        $cart->load(['items.product.images', 'items.variant', 'coupon']);
        return response()->json(['success' => true, 'data' => $cart]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::active()->visible()->findOrFail($request->product_id);
        $cart = $this->cartService->getOrCreateCart();
        $variant = $request->variant_id ? ProductVariant::find($request->variant_id) : null;

        $existingItem = $cart->items()->where('product_id', $product->id)
            ->where('variant_id', $request->variant_id)->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $request->quantity);
            $existingItem->update(['subtotal' => $existingItem->quantity * $existingItem->unit_price]);
        } else {
            $unitPrice = $variant ? $variant->price : $product->price;
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $request->variant_id,
                'vendor_id' => $product->vendor_id,
                'quantity' => $request->quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $unitPrice * $request->quantity,
                'total' => $unitPrice * $request->quantity,
            ]);
        }

        $this->cartService->recalculate($cart);
        $cart->load('items.product.images');

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
            'data' => $cart,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:100']);

        $item = CartItem::findOrFail($id);
        $item->update(['quantity' => $request->quantity]);
        $this->cartService->recalculate($item->cart);

        return response()->json(['success' => true, 'message' => 'Cart updated']);
    }

    public function remove($id)
    {
        $item = CartItem::findOrFail($id);
        $cart = $item->cart;
        $item->delete();
        $this->cartService->recalculate($cart);

        return response()->json(['success' => true, 'message' => 'Item removed from cart']);
    }

    public function clear()
    {
        $cart = $this->cartService->getCart();
        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }

        return response()->json(['success' => true, 'message' => 'Cart cleared']);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        try {
            $cart = $this->cartService->getCart();
            $this->cartService->applyCoupon($cart, $request->code);
            return response()->json(['success' => true, 'message' => 'Coupon applied']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function removeCoupon()
    {
        $cart = $this->cartService->getCart();
        $this->cartService->removeCoupon($cart);

        return response()->json(['success' => true, 'message' => 'Coupon removed']);
    }
}
