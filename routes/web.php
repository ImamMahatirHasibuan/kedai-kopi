<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController, MenuController, CartController,
    OrderController, PaymentController,
    AuthController, ContactController
};
use App\Http\Controllers\Admin\{
    DashboardController, MenuController as AdminMenuController,
    OrderController as AdminOrderController, UserController as AdminUserController
};

// ── PUBLIC PAGES ──────────────────────────────────────────
Route::get('/',         [HomeController::class, 'index'])->name('home');
Route::get('/menu',     [MenuController::class, 'index'])->name('menu');
Route::get('/about',    fn() => view('about'))->name('about');
Route::get('/contact',  fn() => view('contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ── AUTH ──────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/signin',   [AuthController::class, 'showSignin'])->name('signin');
    Route::get('/login',    [AuthController::class, 'showSignin'])->name('login');
    Route::post('/signin',  [AuthController::class, 'signin'])->name('signin.post');
    Route::post('/login',   [AuthController::class, 'signin'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/password/reset', fn() => view('auth.forgot'))->name('password.request');

// ── CART (works for guests + logged-in) ──────────────────
Route::get('/cart',          [CartController::class, 'index'])->name('cart');
Route::post('/cart/add',     [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update',  [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove',  [CartController::class, 'remove'])->name('cart.remove');

// ── ORDER ─────────────────────────────────────────────────
Route::get('/order',         [OrderController::class, 'index'])->name('order');
Route::post('/order/table',  [OrderController::class, 'storeTable'])->name('order.table');
Route::post('/order/checkout',[OrderController::class, 'checkout'])->name('order.checkout');

// ── PAYMENT ───────────────────────────────────────────────
Route::get('/payment',         [PaymentController::class, 'index'])->name('payment');
Route::post('/payment',        [PaymentController::class, 'process'])->name('payment.post');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

// ── ADMIN PANEL ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Menu CRUD
    Route::get('/menu',                [AdminMenuController::class, 'index'])->name('menu');
    Route::get('/menu/create',         [AdminMenuController::class, 'create'])->name('menu.create');
    Route::post('/menu',               [AdminMenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menuItem}/edit',[AdminMenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menuItem}',     [AdminMenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menuItem}',  [AdminMenuController::class, 'destroy'])->name('menu.destroy');
    Route::patch('/menu/{menuItem}/toggle', [AdminMenuController::class, 'toggleAvailable'])->name('menu.toggle');

    // Orders
    Route::get('/orders',              [AdminOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}',      [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Users
    Route::get('/users',               [AdminUserController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle',[AdminUserController::class, 'toggleActive'])->name('users.toggle');
    Route::delete('/users/{user}',     [AdminUserController::class, 'destroy'])->name('users.destroy');
});
