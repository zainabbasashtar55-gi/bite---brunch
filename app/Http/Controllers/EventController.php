<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Stripe\Stripe;

class EventController extends Controller
{
    public function create()
    {
        return view('events');
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'people' => 'required|integer',
            'type' => 'required|string|max:255',
            'menu' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'description' => 'nullable|string',
           'total_amount' => 'required|numeric|min:1',
        ]);

        // -----------------------------
        // 1️⃣ Save EVENT FIRST
        // -----------------------------

         

        $event = Event::create([
            'name' => $request->name,
            'date' => $request->date,
            'time' => $request->time,
            'people' => $request->people,
            'type' => $request->type,
            'menu' => $request->menu,
            'contact_number' => $request->contact_number,
            'description' => $request->description,
            'total_amount' => $request->total_amount,
        ]);

        // -----------------------------
        // 2️⃣ Stripe Checkout
        // -----------------------------
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkout = \Stripe\Checkout\Session::create([
            "payment_method_types" => ["card"],
            "line_items" => [
                [
                    "price_data" => [
                        "currency" => "pkr",
                        "product_data" => [
                            "name" => "Event Booking: " . $event->name
                        ],
                        "unit_amount" => $event->total_amount * 100, // convert PKR to paisa
                    ],
                    "quantity" => 1,
                ]
            ],
            "mode" => "payment",

            
            "success_url" => route("event.payment.success", ["id" => $event->id]),
            "cancel_url" => route("event.payment.cancel", ["id" => $event->id]),
        ]);

        return redirect($checkout->url);
    }

    public function paymentSuccess($id)
    {
        return redirect()->back()->with('success', 'Payment successful! Your event is booked.');
    }

    public function paymentCancel($id)
    {
        return redirect()->back()->with('error', 'Payment cancelled.');
    }
}
