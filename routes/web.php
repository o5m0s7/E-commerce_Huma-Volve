<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    if (Auth::check() && Auth::user()->is_admin) {
        return redirect('/admin');
    }
    
    $featuredProducts = \App\Models\Meal::with('category')->available()->featured()->latest()->take(8)->get();
    $newProducts = \App\Models\Meal::with('category')->available()->latest()->take(8)->get();
    $categories = \App\Models\Category::active()->withCount('meals')->ordered()->take(6)->get();
    $activeOffers = \App\Models\Offer::where('is_active', true)
        ->where('start_date', '<=', now())
        ->where(function ($q) { $q->whereNull('end_date')->orWhere('end_date', '>=', now()); })
        ->latest()->take(3)->get();

    return view('home', compact('featuredProducts', 'newProducts', 'categories', 'activeOffers'));
})->name('home');

// Products
Route::get('/products', function () {
    $products = \App\Models\Meal::with('category')->available()->latest()->paginate(12);
    $categories = \App\Models\Category::active()->get();
    return view('products.index', compact('products', 'categories'));
})->name('products.index');

Route::get('/products/{meal:slug}', function (\App\Models\Meal $meal) {
    $meal->load(['category', 'reviews' => fn ($q) => $q->approved()->with('user')->latest()]);
    $relatedProducts = \App\Models\Meal::where('category_id', $meal->category_id)
        ->where('id', '!=', $meal->id)->available()->take(4)->get();
    return view('products.show', compact('meal', 'relatedProducts'));
})->name('products.show');

Route::get('/categories/{category:slug}', function (\App\Models\Category $category) {
    $products = $category->meals()->available()->latest()->paginate(12);
    $categories = \App\Models\Category::active()->get();
    return view('products.index', compact('products', 'categories'))->with('currentCategory', $category);
})->name('categories.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'webLogin'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'webRegister'])->name('register.submit');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'webLogout'])->name('logout');

    // Cart
    Route::get('/cart', function () {
        $cart = request()->user()->activeCart()->with('items.meal.category')->first();
        return view('cart.index', compact('cart'));
    })->name('cart.index');

    Route::post('/cart/add', function () {
        $user = request()->user();
        $meal = \App\Models\Meal::findOrFail(request('meal_id'));
        $quantity = min((int)request('quantity', 1), $meal->stock_quantity);

        $cart = $user->getOrCreateCart();
        $cartItem = $cart->items()->where('meal_id', $meal->id)->first();

        if ($cartItem) {
            $cartItem->update(['quantity' => $cartItem->quantity + $quantity]);
        } else {
            $cart->items()->create([
                'meal_id' => $meal->id,
                'quantity' => $quantity,
                'unit_price' => $meal->final_price,
                'subtotal' => $meal->final_price * $quantity,
            ]);
        }

        $cart->calculateTotals();
        return response()->json(['success' => true, 'message' => 'Added to cart!']);
    })->name('cart.add');

    // Favorites toggle
    Route::post('/favorites/{mealId}/toggle', function ($mealId) {
        $user = request()->user();
        $favorite = $user->favorites()->where('meal_id', $mealId)->first();
        
        if ($favorite) {
            $favorite->delete();
            $isFavorited = false;
        } else {
            $user->favorites()->create(['meal_id' => $mealId]);
            $isFavorited = true;
        }
        
        return response()->json([
            'success' => true,
            'data' => ['is_favorited' => $isFavorited]
        ]);
    })->name('favorites.toggle');

    // Checkout
    Route::get('/checkout', function () {
        $addresses = request()->user()->addresses;
        return view('checkout', compact('addresses'));
    })->name('checkout');

    // Orders
    Route::get('/orders', function () {
        $orders = request()->user()->orders()->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    })->name('orders.index');

    Route::get('/orders/{order}', function (\App\Models\Order $order) {
        if ($order->user_id !== request()->user()->id) abort(404);
        $order->load(['items.meal', 'address']);
        return view('orders.show', compact('order'));
    })->name('orders.show');

    // Favorites
    Route::get('/favorites', function () {
        $favorites = request()->user()->favorites()->with('meal.category')->latest()->get();
        return view('favorites.index', compact('favorites'));
    })->name('favorites.index');

    // Profile
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');

    Route::get('/profile/addresses', function () {
        $addresses = request()->user()->addresses;
        return view('profile.addresses', compact('addresses'));
    })->name('profile.addresses');
});