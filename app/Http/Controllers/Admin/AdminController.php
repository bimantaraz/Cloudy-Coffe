<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Statistics
        $totalUsers = User::where('role', 'user')->count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');

        // Recent orders
        $recentOrders = Order::with('user', 'items')
            ->latest()
            ->take(10)
            ->get();

        // Low stock products
        $lowStockProducts = Product::where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    /**
     * Display users list
     */
    public function users()
    {
        $users = User::where('role', 'user')
            ->withCount('orders')
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    /**
     * Display orders list for admin
     */
    public function orders(Request $request)
    {
        $query = Order::with('user', 'items.product');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment') && $request->payment != 'all') {
            $query->where('payment_status', $request->payment);
        }

        // Search by order number or customer name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Sort by latest
        $orders = $query->latest()->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        try {
            $order = Order::findOrFail($id);
            $oldStatus = $order->status;

            $order->update(['status' => $request->status]);

            // If cancelled, restore stock
            if ($request->status === 'cancelled' && $oldStatus !== 'cancelled') {
                DB::transaction(function() use ($order) {
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->increment('stock', $item->quantity);
                        }
                    }
                });
            }

            return redirect()->route('admin.orders')->with('success', "Order status updated to " . ucfirst($request->status) . " successfully!");

        } catch (\Exception $e) {
            return redirect()->route('admin.orders')->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,paid,refunded'
        ]);

        try {
            $order = Order::findOrFail($id);
            $order->update(['payment_status' => $request->payment_status]);

            return redirect()->route('admin.orders')->with('success', "Payment status updated to " . ucfirst($request->payment_status) . " successfully!");

        } catch (\Exception $e) {
            return redirect()->route('admin.orders')->with('error', 'Failed to update payment status: ' . $e->getMessage());
        }
    }
}
