<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Contact;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'orders_today'    => Order::whereDate('created_at', today())->count(),
            'total_revenue'   => Order::where('payment_status', 'paid')->sum('total'),
            'revenue_today'   => Order::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total'),
            'total_users'     => User::where('role', 'user')->count(),
            'total_menu'      => MenuItem::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
        ];

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->limit(8)
            ->get();

        $popularItems = OrderItem::select('menu_item_id',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_revenue')
            )
            ->with('menuItem')
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'popularItems'));
    }
}
