<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        [$cartItems, $subtotal, $tax, $total] = $this->getCartData();
        return view('cart', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity'     => 'integer|min:1',
        ]);

        $menuItem = MenuItem::findOrFail($request->menu_item_id);
        $qty      = (int)($request->quantity ?? 1);

        if (Auth::check()) {
            $item = CartItem::firstOrNew([
                'user_id'      => Auth::id(),
                'menu_item_id' => $menuItem->id,
            ]);
            $item->quantity = ($item->quantity ?? 0) + $qty;
            $item->save();
            $count = CartItem::where('user_id', Auth::id())->sum('quantity');
        } else {
            $cart = session('cart', []);
            $key  = 'item_' . $menuItem->id;
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] += $qty;
            } else {
                $cart[$key] = [
                    'menu_item_id' => $menuItem->id,
                    'name'         => $menuItem->name,
                    'price'        => $menuItem->price,
                    'image_url'    => $menuItem->image_url,
                    'quantity'     => $qty,
                ];
            }
            session(['cart' => $cart]);
            $count = collect($cart)->sum('quantity');
        }

        session(['cart_count' => $count]);
        return response()->json(['success' => true, 'cart_count' => $count]);
    }

    public function update(Request $request)
    {
        $id    = $request->cart_item_id;
        $delta = (int)$request->delta;

        if (Auth::check()) {
            $item = CartItem::where('user_id', Auth::id())->findOrFail($id);
            $item->quantity += $delta;
            if ($item->quantity <= 0) {
                $item->delete();
                $removed  = true;
                $newQty   = 0;
            } else {
                $item->save();
                $removed  = false;
                $newQty   = $item->quantity;
            }
        } else {
            $cart = session('cart', []);
            $key  = 'item_' . $id;
            if (!isset($cart[$key])) {
                return response()->json(['error' => 'not found'], 404);
            }
            $cart[$key]['quantity'] += $delta;
            if ($cart[$key]['quantity'] <= 0) {
                unset($cart[$key]);
                $removed = true;
                $newQty  = 0;
            } else {
                $removed = false;
                $newQty  = $cart[$key]['quantity'];
            }
            session(['cart' => $cart]);
        }

        [$cartItems, $subtotal, $tax, $total] = $this->getCartData();
        $count = $this->cartCount();
        session(['cart_count' => $count]);

        return response()->json([
            'removed'    => $removed,
            'quantity'   => $newQty,
            'subtotal'   => $subtotal,
            'tax'        => $tax,
            'total'      => $total,
            'cart_count' => $count,
        ]);
    }

    public function remove(Request $request)
    {
        $id = $request->cart_item_id;

        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->findOrFail($id)->delete();
        } else {
            $cart = session('cart', []);
            unset($cart['item_' . $id]);
            session(['cart' => $cart]);
        }

        [$cartItems, $subtotal, $tax, $total] = $this->getCartData();
        $count = $this->cartCount();
        session(['cart_count' => $count]);

        return response()->json([
            'subtotal'   => $subtotal,
            'tax'        => $tax,
            'total'      => $total,
            'cart_count' => $count,
        ]);
    }

    // ── Helpers ────────────────────────────────────────────
    public function getCartData(): array
    {
        if (Auth::check()) {
            $rows = CartItem::with('menuItem')->where('user_id', Auth::id())->get();
            $cartItems = $rows->map(fn($r) => (object)[
                'id'        => $r->id,
                'name'      => $r->menuItem->name,
                'price'     => $r->menuItem->price,
                'image_url' => $r->menuItem->image_url,
                'quantity'  => $r->quantity,
            ]);
        } else {
            $cart = session('cart', []);
            $cartItems = collect(array_values($cart))->map(fn($item, $idx) => (object)[
                'id'        => $idx,
                'name'      => $item['name'],
                'price'     => $item['price'],
                'image_url' => $item['image_url'],
                'quantity'  => $item['quantity'],
            ]);
        }

        $subtotal = $cartItems->sum(fn($i) => $i->price * $i->quantity);
        $tax      = (int) round($subtotal * 0.10);
        $total    = $subtotal + $tax;

        return [$cartItems, $subtotal, $tax, $total];
    }

    private function cartCount(): int
    {
        if (Auth::check()) {
            return (int) CartItem::where('user_id', Auth::id())->sum('quantity');
        }
        return (int) collect(session('cart', []))->sum('quantity');
    }
}
