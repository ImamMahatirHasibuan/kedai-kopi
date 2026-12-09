<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $occupiedTables = Order::whereIn('status', ['pending', 'processing', 'ready'])
            ->pluck('table_number')
            ->unique()
            ->toArray();

        return view('order.index', compact('occupiedTables'));
    }

    public function storeTable(Request $request)
    {
        $request->validate([
            'table' => 'required|integer|min:1|max:10',
        ]);

        session([
            'order_table' => $request->table,
            'order_notes' => $request->notes,
        ]);

        return redirect()->route('menu')
            ->with('success', '✅ Meja ' . $request->table . ' berhasil dipilih! Silakan pilih menu.');
    }

    public function checkout(Request $request)
    {
        $table = session('order_table');

        if (!$table) {
            return redirect()->route('order')
                ->with('error', 'Silakan pilih meja terlebih dahulu.');
        }

        // Get cart items
        $cartCtrl = new CartController();
        [$cartItems, $subtotal, $tax, $total] = $cartCtrl->getCartData();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        // Save to session for payment page
        session([
            'checkout_cart'     => $cartItems->map(fn($i) => [
                'menu_item_id' => Auth::check()
                    ? CartItem::where('user_id', Auth::id())->find($i->id)?->menu_item_id ?? $i->id
                    : $i->id,
                'name'     => $i->name,
                'price'    => $i->price,
                'quantity' => $i->quantity,
            ])->toArray(),
            'checkout_subtotal' => $subtotal,
            'checkout_tax'      => $tax,
            'checkout_total'    => $total,
        ]);

        return redirect()->route('payment');
    }
}
