<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function show($orderCode)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('client.login'))
                ->with('error', 'Vui lòng đăng nhập để thanh toán đơn hàng.');
        }

        $order = Order::with(['customer', 'items.product'])
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payment = $this->buildPaymentInfo($order);

        return view('client.payment.show', compact('order', 'payment'));
    }

    public function status($orderCode)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'order_code' => $order->order_code,
            'payment_status' => $order->payment_status,
            'order_status' => $order->status,
            'redirect_url' => route('client.order.index', [
                'payment' => 'success',
            ]),
        ])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache');
    }

    private function buildPaymentInfo(Order $order): array
    {
        $method = strtolower($order->payment_method ?? 'cod');
        $amount = (int) $order->total_amount;
        $content = $order->order_code;

        if ($method === 'tpbank') {
            $bankCode = config('payment.tpbank_code', env('TPBANK_CODE', 'TPB'));
            $accountNo = config('payment.tpbank_account_no', env('TPBANK_ACCOUNT_NO', '0123456789'));
            $accountName = config('payment.tpbank_account_name', env('TPBANK_ACCOUNT_NAME', 'NGUYEN MINH TRI'));

            return [
                'title' => 'Chuyển khoản TPBank',
                'type' => 'bank_qr',
                'account_name' => $accountName,
                'account_number' => $accountNo,
                'bank_code' => $bankCode,
                'qr_url' => "https://img.vietqr.io/image/{$bankCode}-{$accountNo}-compact2.png?amount={$amount}&addInfo=" . urlencode($content) . '&accountName=' . urlencode($accountName),
                'content' => $content,
            ];
        }

        return [
            'title' => 'Thanh toán khi nhận hàng',
            'type' => 'cod',
            'content' => $content,
        ];
    }

    public function sepayWebhook(Request $request)
    {
        $apiKey = config('payment.sepay_webhook_api_key');
        $authorization = $request->header('Authorization');

        if ($apiKey && $authorization !== 'Apikey ' . $apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API Key',
            ], 401);
        }

        $data = $request->json()->all();

        if (empty($data)) {
            $data = json_decode($request->getContent(), true) ?? [];
        }

        Log::info('SEPAY RAW BODY', [
            'raw' => $request->getContent(),
            'data' => $data,
        ]);

        $transferType = strtolower(trim($data['transferType'] ?? ''));
        $transferAmount = (int) ($data['transferAmount'] ?? 0);

        if ($transferType !== 'in') {
            return response()->json([
                'success' => true,
                'message' => 'Bỏ qua vì không phải giao dịch tiền vào',
            ], 200);
        }

        $searchText = strtoupper(
            ($data['content'] ?? '') . ' ' .
            ($data['code'] ?? '') . ' ' .
            ($data['description'] ?? '')
        );

        preg_match('/DH[A-Z0-9]+/', $searchText, $matches);

        $orderCode = $matches[0] ?? null;

        if (!$orderCode) {
            return response()->json([
                'success' => true,
                'message' => 'Không tìm thấy mã đơn hàng trong nội dung chuyển khoản',
                'content' => $data['content'] ?? null,
                'code' => $data['code'] ?? null,
                'description' => $data['description'] ?? null,
            ], 200);
        }

        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            return response()->json([
                'success' => true,
                'message' => 'Không tìm thấy đơn hàng',
                'order_code' => $orderCode,
            ], 200);
        }

        if ((int) $order->total_amount !== $transferAmount) {
            return response()->json([
                'success' => true,
                'message' => 'Số tiền không khớp',
                'order_total' => (int) $order->total_amount,
                'transfer_amount' => $transferAmount,
            ], 200);
        }

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thanh toán thành công',
            'order_code' => $order->order_code,
        ], 200);
    }
}