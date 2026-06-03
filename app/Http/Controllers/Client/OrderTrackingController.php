<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('client.login'))
                ->with('error', 'Vui lòng đăng nhập để theo dõi đơn hàng.');
        }

        $query = Order::with(['customer', 'items.product'])
            ->where('user_id', Auth::id());

        if ($request->filled('keyword')) {
            $query->where('order_code', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('client.order.index', compact('orders'));
    }

    public function show(Request $request, string $orderCode)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('client.login'))
                ->with('error', 'Vui lòng đăng nhập để theo dõi đơn hàng.');
        }

        $order = Order::with(['customer', 'items.product'])
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('client.order.show', compact('order'));
    }
}
