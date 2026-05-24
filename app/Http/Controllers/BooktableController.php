<?php

namespace App\Http\Controllers;
use App\Models\Booktable;

use Illuminate\Http\Request;

class BooktableController extends Controller
{
    public function index()
    {
        $booktables = Booktable::all();
        return view('booktable.index', compact('booktables'));

    }
  

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date' => 'required|date',
            'time' => 'required|string|max:10',
            'people' => 'required|integer|min:1',
        ]);

       Booktable::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date' => $request->date,
            'time' => $request->time,
            'people' => $request->people,
        ]);

        return redirect()->back()->with('success', 'Table booked successfully!');
    }   
}
