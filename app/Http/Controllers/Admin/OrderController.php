<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(10);

        return view('admin.order.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);

        return view('admin.order.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(
            [
                'status' => 'required|in:pending,processing,shipping,completed,cancelled',
                'payment_status' => 'required|in:unpaid,paid',
            ],
            [
                'status.required' => 'Vui lòng chọn trạng thái đơn hàng',
                'status.in' => 'Trạng thái đơn hàng không hợp lệ',
                'payment_status.required' => 'Vui lòng chọn trạng thái thanh toán',
                'payment_status.in' => 'Trạng thái thanh toán không hợp lệ',
            ]
        );

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ]);

        return redirect()
            ->route('ad.order.show', $order->id)
            ->with('success', 'Cập nhật trạng thái đơn hàng thành công');
    }
}