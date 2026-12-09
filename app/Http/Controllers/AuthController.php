<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showSignin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }
        return view('auth.signin');
    }

    public function signin(Request $request)
    {
        $request->validate(['email' => 'required', 'password' => 'required']);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->syncSessionCartToDb();
            $this->refreshCartCount();

            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin!')
                : redirect()->intended(route('home'))->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->with('error', 'Email atau password salah.')->withInput(['email' => $request->email]);
    }

    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->syncSessionCartToDb();
        $this->refreshCartCount();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    private function syncSessionCartToDb(): void
    {
        $sessionCart = session('cart', []);
        if (empty($sessionCart) || !Auth::check()) return;

        foreach ($sessionCart as $item) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('menu_item_id', $item['menu_item_id'])->first();
            if ($existing) {
                $existing->increment('quantity', $item['quantity']);
            } else {
                CartItem::create(['user_id' => Auth::id(), 'menu_item_id' => $item['menu_item_id'], 'quantity' => $item['quantity']]);
            }
        }
        session()->forget('cart');
    }

    private function refreshCartCount(): void
    {
        if (Auth::check()) {
            session(['cart_count' => CartItem::where('user_id', Auth::id())->sum('quantity')]);
        }
    }
}
