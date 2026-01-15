<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $cartItems = Cart::where('user_id', Auth::id())
                ->with('product')
                ->get();
        } else {
            $sessionId = Session::get('cart_session_id', Session::getId());
            $cartItems = Cart::where('session_id', $sessionId)
                ->with('product')
                ->get();
        }

        $subtotal = $cartItems->sum('subtotal');
        $tax = $subtotal * 0.11;
        $total = $subtotal + $tax;

        return view('cart', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if product is available and has stock
        if (!$product->is_available || $product->stock < $request->quantity) {
            // Jika AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is not available or insufficient stock'
                ], 400);
            }

            // Jika form biasa
            return redirect()->back()->with('error', 'Product is not available or insufficient stock');
        }

        $quantity = $request->quantity ?? 1;

        if (Auth::check()) {
            $userId = Auth::id();
            $cart = Cart::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->first();

            if ($cart) {
                $cart->quantity += $quantity;
                $cart->price = $product->price;
                $cart->save();
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);
            }
        } else {
            $sessionId = Session::get('cart_session_id');
            if (!$sessionId) {
                $sessionId = Session::getId();
                Session::put('cart_session_id', $sessionId);
            }

            $cart = Cart::where('session_id', $sessionId)
                ->where('product_id', $product->id)
                ->first();

            if ($cart) {
                $cart->quantity += $quantity;
                $cart->price = $product->price;
                $cart->save();
            } else {
                Cart::create([
                    'session_id' => $sessionId,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);
            }
        }

        // Get cart count
        if (Auth::check()) {
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $sessionId = Session::get('cart_session_id', Session::getId());
            $cartCount = Cart::where('session_id', $sessionId)->sum('quantity');
        }

        // Jika AJAX request (dari menu.blade.php dengan toast notification)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cartCount' => $cartCount
            ]);
        }

        // Jika form biasa (dari welcome.blade.php) - redirect dengan flash message
        return redirect()->back()->with('success', $product->name . ' added to cart successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::findOrFail($id);

        // Verify ownership
        if (Auth::check() && $cartItem->user_id !== Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized');
        }

        if (!Auth::check() && $cartItem->session_id !== Session::get('cart_session_id')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized');
        }

        // Check stock
        if ($cartItem->product->stock < $request->quantity) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only ' . $cartItem->product->stock . ' items available'
                ], 400);
            }
            return redirect()->back()->with('error', 'Only ' . $cartItem->product->stock . ' items available');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        // Get updated cart totals
        if (Auth::check()) {
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        } else {
            $sessionId = Session::get('cart_session_id', Session::getId());
            $cartItems = Cart::where('session_id', $sessionId)->with('product')->get();
        }

        $subtotal = $cartItems->sum('subtotal');
        $tax = $subtotal * 0.11;
        $total = $subtotal + $tax;

        // If JSON request
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'subtotal' => number_format($cartItem->subtotal, 0, ',', '.'),
                'total' => number_format($total, 0, ',', '.'),
                'tax' => number_format($tax, 0, ',', '.'),
                'cartSubtotal' => number_format($subtotal, 0, ',', '.')
            ]);
        }

        // If regular form request
        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }


    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);

        // Verify ownership
        if (Auth::check() && $cartItem->user_id !== Auth::id()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized');
        }

        if (!Auth::check() && $cartItem->session_id !== Session::get('cart_session_id')) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $cartItem->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Item removed from cart']);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }


    public function clear()
    {
        if (Auth::check()) {
            Cart::where('user_id', Auth::id())->delete();
        } else {
            $sessionId = Session::get('cart_session_id', Session::getId());
            Cart::where('session_id', $sessionId)->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully');
    }

    public function count()
    {
        if (Auth::check()) {
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $sessionId = Session::get('cart_session_id', Session::getId());
            $count = Cart::where('session_id', $sessionId)->sum('quantity');
        }

        return response()->json(['count' => $count]);
    }
}
