<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BooktableController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RecipeController;


Route::patch('/admin/orders/{id}/status', [MenuController::class, 'updateOrderStatus'])
    ->name('admin.orders.update-status')
    ->middleware('auth');



Route::get('/admin/users', [MenuController::class, 'users'])
    ->name('admin.users')
    ->middleware('auth');
    
    Route::get('/users/{id}', [MenuController::class, 'showUser'])
        ->name('admin.users.show');
    
    Route::delete('/users/{id}', [MenuController::class, 'deleteUser'])
        ->name('admin.users.destroy');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.submit');

Route::get('/admin/verify-otp', [AuthController::class, 'showOtpForm'])
    ->name('admin.otp.show');

Route::post('/admin/verify-otp', [AuthController::class, 'verifyAdminOtp'])
    ->name('admin.otp.verify');

Route::post('/admin/resend-otp', [AuthController::class, 'resendAdminOtp'])
    ->name('admin.otp.resend');

Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware('auth');

Route::post('/admin/logout', [AuthController::class, 'adminLogout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (REGISTER / LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', [MenuController::class, 'allmenus'])->name('home');
Route::get('/home', [MenuController::class, 'allmenus'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/chefs', [PageController::class, 'chefs'])->name('chefs');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/book', [PageController::class, 'book'])->name('book');
Route::get('/events', [PageController::class, 'events'])->name('events');

/*
|--------------------------------------------------------------------------
| MENU ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/breakfast', [MenuController::class, 'breakfast'])->name('breakfast');
Route::get('/lunch', [MenuController::class, 'lunch'])->name('lunch');
Route::get('/dinner', [MenuController::class, 'dinner'])->name('dinner');
Route::get('/menu-details/{id}', [MenuController::class, 'show'])->name('menu.details');
Route::get('/live-search', [MenuController::class, 'liveSearch'])->name('live.search');

/*
|--------------------------------------------------------------------------
| BOOKING ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/booktable', [PageController::class, 'booktable'])->name('booktable');
Route::get('/booktables', [BooktableController::class, 'index'])->name('booktable.index');
Route::post('/booktable', [BooktableController::class, 'store'])->name('booktable.store');

/*
|--------------------------------------------------------------------------
| EVENT ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/events1', [EventController::class, 'create'])->name('events.create');
Route::post('/events1', [EventController::class, 'store'])->name('events.store');
Route::get('/event/payment/success/{id}', [EventController::class, 'paymentSuccess'])
    ->name('event.payment.success');
Route::get('/event/payment/cancel/{id}', [EventController::class, 'paymentCancel'])
    ->name('event.payment.cancel');

/*
|--------------------------------------------------------------------------
| CONTACT ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| CART & ORDER ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('add.to.cart');
Route::post('/remove-from-cart/{id}', [CartController::class, 'removeFromCart'])->name('remove.from.cart');
Route::get('/cart', [CartController::class, 'cart'])->name('cart');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.show');
Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.place');
Route::get('/orderdetails', [MenuController::class, 'order'])->name('order');
Route::get('/orderdetails/{order}', [OrderController::class, 'details'])->name('order.details');

/*
|--------------------------------------------------------------------------
| RECIPE ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/recipe-search', [RecipeController::class, 'index'])->name('recipe.search');
Route::get('/api/recipes/search', [RecipeController::class, 'searchRecipes'])->name('api.recipes.search');
Route::get('/api/recipes/{id}/detail', [RecipeController::class, 'getRecipeDetail'])->name('api.recipes.detail');
Route::get('/api/test', [RecipeController::class, 'testApi'])->name('api.test');

/*
|--------------------------------------------------------------------------
| RESOURCES
|--------------------------------------------------------------------------
*/
   // Dashboard
  Route::get('/admin/dashboard', [MenuController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('auth');

// Admin Menu CRUD Routes
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('menus', MenuController::class);
});

Route::get('/admin/orders', [MenuController::class, 'orders'])
    ->name('admin.orders')
    ->middleware('auth');

Route::get('/admin/orders/{id}', [MenuController::class, 'showOrder'])
    ->name('admin.orders.show')
    ->middleware('auth');
/*
|--------------------------------------------------------------------------
| TAILWIND TEST
|--------------------------------------------------------------------------
*/
Route::get('/tailwind', function () {
    return view('tailwind');
});