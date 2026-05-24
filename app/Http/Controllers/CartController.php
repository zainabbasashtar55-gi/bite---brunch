<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $menuId = $request->menu_id;
        $menu = Menu::find($menuId);

        if (!$menu) {
            return redirect()->back()->with('error', 'Menu item not found');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity']++;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => 1,
                'image' => $menu->image
            ];
        }

        session()->put('cart', $cart);
        session()->save();

        return redirect()->back()->with('success', $menu->name.' added to cart!');
    }


    public function cart() {
        return view('cart');   
    } 

       public function removeFromCart($id) {
        $cart = session('cart', []);
    
        if (isset($cart[$id])) {
            unset($cart[$id]);
             if (empty($cart)) {
        session()->forget('cart');
    } else {
        session()->put('cart', $cart);
    }
    session()->save();
        }
    
        return redirect()->back()->with('success', ' Menu item removed from cart successfully!');
    }
}
