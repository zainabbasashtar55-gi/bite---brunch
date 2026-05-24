<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class OrderController extends Controller
{
   
    public function checkout()
    {
        return view('checkout'); 
    }
   public function placeOrder(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:191',
        'contact_number' => 'required|string',
        'address_line1' => 'required|string',
        'city' => 'required|string',
        'payment_method' => 'required|in:cod,card',
    ]);

    $cart = session('cart', []);
    if (empty($cart)) {
        return redirect()->back()->with('error', 'Your cart is empty.');
    }

    DB::beginTransaction();
    try {
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Set status based on payment method (MUST match ENUM)
        // ENUM: pending, processing, completed, cancelled
        $status = $request->payment_method === 'card'
            ? 'pending'        // WAITING FOR PAYMENT
            : 'processing';    // COD orders can begin processing

        // Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'contact_number' => $request->contact_number,
            'address_line1' => $request->address_line1,
            'city' => $request->city,
            'payment_method' => $request->payment_method,
            'total_amount' => $total,
            'status' => $status,
        ]);

      
        foreach ($cart as $menuId => $item) {
            $order->items()->create([
                'menu_id' => $menuId,
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        // Clear cart
        session()->forget('cart');

      
        if ($request->payment_method === 'cod') {
            DB::commit();
            return redirect()->route('home')
                            ->with('success', 'Order placed successfully (COD)!');
        }

      
        if ($request->payment_method === 'card') {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Order #' . $order->id
                        ],
                        'unit_amount' => $total * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('order.details', $order->id) . '?payment=success',
                'cancel_url' => route('checkout.show'),
            ]);

            DB::commit();
            return redirect()->away($session->url);
        }

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Failed: ' . $e->getMessage());
    }
}

public function details(Order $order, Request $request)
{
    // When Stripe returns with payment success
    if ($request->payment === 'success' && $order->status === 'pending') {
        $order->status = 'completed';   
        $order->save();
    }

    return view('order_details', compact('order'));
}
}