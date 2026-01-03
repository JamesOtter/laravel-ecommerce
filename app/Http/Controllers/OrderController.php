<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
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
    public function store(Request $request)
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if($cartItems->isEmpty()){
            return redirect()->back();
        }

        DB::transaction(function () use ($cartItems){
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $cartItems->sum(fn ($item) =>
                    $item->product->price * $item->quantity
                ),
                'status' => 'Pending'
            ]);

            foreach ($cartItems as $item){
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            Cart::where('user_id', auth()->id())->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
           'status' => 'required|in:Completed,Pending,Cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()
            ->back()
            ->with('success', 'Order status updated successfully!');
    }
}
