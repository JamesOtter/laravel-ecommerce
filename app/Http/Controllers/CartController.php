<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

//        $totalPrice = $cartItems->sum(function ($item) {
//            return $item->product->price * $item->quantity;
//        });

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Product $product)
    {
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // If exists, increase quantity (like update)
            $cartItem->increment('quantity');
        } else {
            // If not exists, create new cart item
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');

        return response()->json([
            'cartCount' => $cartCount
        ]);
//        return redirect()->back()->with('success', 'Product added to cart!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();

        return $this->cartResponse();
//        return redirect()->back();
    }

    public function increase(Cart $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->increment('quantity');

        return $this->cartResponse();
//        return redirect()->back();
    }

    public function decrease(Cart $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        if($item->quantity > 1){
            $item->decrement('quantity');
        }

        return $this->cartResponse();
//        return redirect()->back();
    }

    private function cartResponse()
    {
        $items = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return response()->json([
            'items' => $items,
            'cartCount' => $items->sum('quantity'),
            'totalPrice' => $items->sum(fn ($i) => $i->product->price * $i->quantity),
        ]);
    }

    public function list()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'items' => [],
                'totalPrice' => 0
            ]);
        }

        return response()->json([
            'items' => $cartItems,
            'totalPrice' => $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            })
        ]);
    }
}
