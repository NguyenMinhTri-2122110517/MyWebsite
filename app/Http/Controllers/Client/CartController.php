<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function addToCart(Request $req, $id)
    {
        if (!Auth::check()) {
            if ($req->ajax() || $req->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Vui lòng đăng nhập trước khi thêm sản phẩm vào giỏ hàng.',
                    'redirect' => route('client.login'),
                ], 401);
            }

            return redirect()
                ->route('client.login')
                ->with('error', 'Vui lòng đăng nhập trước khi thêm sản phẩm vào giỏ hàng.');
        }

        $product = Product::select('id', 'proname', 'price', 'discount_price', 'image', 'slug')
            ->where('status', 1)
            ->findOrFail($id);

        $cart = Session::get('cart', []);

        $price = ($product->discount_price && $product->discount_price > 0)
            ? $product->discount_price
            : $product->price;

        $quantity = (int) $req->input('quantity', 1);

        if ($quantity < 1) {
            $quantity = 1;
        }

        $color = $req->input('color');
        $size = $req->input('size', 'S');

        $cartKey = $id . '_' . ($color ?? 'default') . '_' . ($size ?? 'default');

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'productid' => $product->id,
                'proname'   => $product->proname,
                'quantity'  => $quantity,
                'price'     => $price,
                'image'     => $product->image,
                'slug'      => $product->slug,
                'color'     => $color,
                'size'      => $size,
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Đã thêm vào giỏ',
            'cart' => $cart,
            'cart_count' => count($cart),
        ]);
    }

    public function show()
    {
        return view('client.cart.show');
    }

    public function removeCart($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Đã xóa sản phẩm');
    }

    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->guest(route('client.login'))
                ->with('error', 'Vui lòng đăng nhập trước khi đặt hàng và thanh toán.');
        }

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng đang trống');
        }

        return view('client.cart.checkout');
    }

    public function save(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('client.login'))
                ->with('error', 'Vui lòng đăng nhập trước khi đặt hàng và thanh toán.');
        }

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'nullable|email|max:255',
            'phone'    => 'required|string|max:20',
            'address'  => 'required|string|max:255',
            'note'     => 'nullable|string|max:400',
            'payment_method' => 'required|in:cod,tpbank',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng đang trống');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $customer = Customer::updateOrCreate(
                [
                    'phone' => $request->phone,
                ],
                [
                    'fullname' => $request->fullname,
                    'email'    => $request->email,
                    'address'  => $request->address,
                ]
            );

            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $order = Order::create([
                'customer_id'    => $customer->id,
                'user_id'        => Auth::id(),
                'order_code'     => 'DH' . strtoupper(Str::random(8)),
                'total_amount'   => $total,
                'status'         => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'note'           => $request->note,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['productid'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }

            return $order;
        });

        Session::forget('cart');

        if ($order->payment_method === 'cod') {
            return redirect()
                ->route('client.order.show', $order->order_code)
                ->with('success', 'Đặt hàng thành công. Bạn sẽ thanh toán khi nhận hàng.');
        }

        return redirect()->route('payment.show', $order->order_code);
    }
    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);

        if (!isset($cart[$id])) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm trong giỏ hàng.',
            ], 404);
        }

        $cart[$id]['quantity'] = (int) $request->quantity;

        Session::put('cart', $cart);

        $lineTotal = $cart[$id]['price'] * $cart[$id]['quantity'];
        $cartTotal = 0;

        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'quantity' => $cart[$id]['quantity'],
            'line_total' => number_format($lineTotal),
            'cart_total' => number_format($cartTotal),
        ]);
    }
}
