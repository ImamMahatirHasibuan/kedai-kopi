<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $subtotal = session('checkout_subtotal', 0);
        $tax      = session('checkout_tax', 0);
        $total    = session('checkout_total', 0);

        if ($total === 0) {
            return redirect()->route('cart')
                ->with('error', 'Tidak ada pesanan untuk dibayar.');
        }

        return view('payment.index', compact('subtotal', 'tax', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:ewallet,bank_transfer,credit_card,cash',
        ]);

        $cartItems = session('checkout_cart', []);
        $subtotal  = session('checkout_subtotal', 0);
        $tax       = session('checkout_tax', 0);
        $total     = session('checkout_total', 0);
        $table     = session('order_table', 1);

        if (empty($cartItems)) {
            return redirect()->route('cart')
                ->with('error', 'Keranjang kosong.');
        }

        $orderId = null;

        DB::transaction(function () use ($request, $cartItems, $subtotal, $tax, $total, $table, &$orderId) {
            $order = Order::create([
                'order_number'   => Order::generateNumber(),
                'user_id'        => Auth::id(),
                'customer_name'  => Auth::check() ? Auth::user()->name : 'Guest',
                'table_number'   => $table,
                'notes'          => session('order_notes'),
                'status'         => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cash' ? 'unpaid' : 'paid',
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $total,
                'paid_at'        => $request->payment_method !== 'cash' ? now() : null,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'item_name'    => $item['name'],
                    'item_price'   => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['price'] * $item['quantity'],
                ]);
            }

            // Clear cart
            if (Auth::check()) {
                CartItem::where('user_id', Auth::id())->delete();
            } else {
                session()->forget('cart');
            }

            session()->forget([
                'checkout_cart', 'checkout_subtotal', 'checkout_tax',
                'checkout_total', 'order_table', 'order_notes',
            ]);

            session(['cart_count' => 0, 'last_order_id' => $order->id]);
            $orderId = $order->id;
        });

        return redirect()->route('payment.success');
    }

    public function success()
    {
        $orderId = session('last_order_id');
        $order   = $orderId
            ? Order::with('items.menuItem')->find($orderId)
            : null;

        return view('payment.success', compact('order'));
    }
}
