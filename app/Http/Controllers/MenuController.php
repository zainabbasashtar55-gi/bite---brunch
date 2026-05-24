<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{


    // ========== PUBLIC MENU PAGES ==========
    public function allmenus()
    {
        $menus = Menu::latest()->get();
        return view('pages.home', compact('menus'));
    }

    public function breakfast()
    {
        $breakfasts = Menu::where('type', 'breakfast')->latest()->get();
        return view('breakfast', compact('breakfasts'));
    }

    public function lunch()
    {
        $lunches = Menu::where('type', 'lunch')->latest()->get();
        return view('lunch', compact('lunches'));
    }

    public function dinner()
    {
        $dinners= Menu::where('type', 'dinner')->latest()->get();
        return view('dinner', compact('dinners'));
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu-details', compact('menu'));
    }

    public function liveSearch(Request $request)
    {
        $query = $request->get('query');
        $menus = Menu::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();
        return response()->json($menus);
    }

    // ========== ADMIN DASHBOARD ==========
  public function index()
{
    // Role check - sirf admin ko access
    // if (session('role') !== 'admin') {
    //     return redirect('/login')->with('error', 'Unauthorized access');
    // }

    $menus = Menu::latest()->get();
    $totalOrders = Order::count() ?? 0;
        $totalCustomers = User::count() ?? 0;  
    $totalRevenue = Order::sum('total_amount') ?? 0;
    
    $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
        ->whereYear('created_at', date('Y'))
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total')
        ->toArray();
    
    while (count($monthlyRevenue) < 6) {
        array_unshift($monthlyRevenue, rand(15000, 30000));
    }
    $monthlyRevenue = array_slice($monthlyRevenue, -6);

    return view('admin.dashboard', compact(
        'menus', 
        'totalOrders', 
         'totalCustomers', 
        'totalRevenue', 
        'monthlyRevenue'
    ));
}

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:breakfast,lunch,dinner',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
             'description' => 'nullable|string',  
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/menus'), $imageName);
            $validated['image'] = $imageName;
        }

        Menu::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Dish added successfully!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:breakfast,lunch,dinner',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
             'description' => 'nullable|string',  
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image && file_exists(public_path('uploads/menus/' . $menu->image))) {
                unlink(public_path('uploads/menus/' . $menu->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/menus'), $imageName);
            $validated['image'] = $imageName;
        }

        $menu->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Dish updated successfully!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && file_exists(public_path('uploads/menus/' . $menu->image))) {
            unlink(public_path('uploads/menus/' . $menu->image));
        }
        
        $menu->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Dish deleted successfully!');
    }

    public function orders(Request $request)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/login');
    }

    $query = Order::with('items')->latest();

    // Filter by status
    if ($request->has('status') && in_array($request->status, ['pending', 'processing', 'completed', 'cancelled'])) {
        $query->where('status', $request->status);
    }

    $orders = $query->paginate(20);

    $pendingCount = Order::where('status', 'pending')->count();
    $processingCount = Order::where('status', 'processing')->count();
    $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');

    return view('admin.orders', compact(
        'orders',
        'pendingCount',
        'processingCount',
        'totalRevenue'
    ));
}

public function showOrder($id)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/login');
    }

    $order = Order::with('items.menu')->findOrFail($id);
    return view('admin.order-detail', compact('order'));
}

public function updateOrderStatus(Request $request, $id)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/login');
    }

    $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled',
    ]);

    $order = Order::findOrFail($id);
    $order->update(['status' => $request->status]);

    return redirect()->route('admin.orders.show', $id)
        ->with('success', 'Order status updated to ' . ucfirst($request->status));
}
}