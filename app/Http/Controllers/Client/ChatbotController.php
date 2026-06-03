<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function message(Request $request)
    {
        $message = trim($request->input('message', ''));

        if ($message === '') {
            return response()->json([
                'type' => 'text',
                'message' => 'Bạn vui lòng nhập nội dung cần tư vấn nhé.'
            ]);
        }

        $lowerMessage = mb_strtolower($message, 'UTF-8');
        $context = $request->session()->get('chatbot_context', [
            'keywords' => [],
            'gender' => null,
            'colors' => [],
            'size' => null,
            'max_price' => null,
        ]);

        if ($this->isResetContextQuestion($lowerMessage)) {
            $request->session()->forget('chatbot_context');
            return response()->json([
                'type' => 'text',
                'message' => 'Mình đã xóa bộ lọc trước đó. Bạn có thể bắt đầu lại với nhu cầu mới, ví dụ: "áo nữ màu đen dưới 500k".'
            ]);
        }

        if ($this->isOrderTrackingQuestion($lowerMessage)) {
            return $this->handleOrderTrackingQuestion($lowerMessage);
        }

        if ($this->isPriceQuestion($lowerMessage)) {
            return $this->handlePriceQuestion($lowerMessage);
        }

        if ($this->isPostQuestion($lowerMessage)) {
            return $this->handlePostQuestion($lowerMessage);
        }

        if ($this->isPolicyQuestion($lowerMessage)) {
            return response()->json([
                'type' => 'text',
                'message' => 'Shop hỗ trợ đổi trả trong vòng <b>7 ngày</b> nếu sản phẩm lỗi hoặc không đúng mô tả. Giao hàng toàn quốc, miễn phí cho đơn từ <b>500K</b>. Bạn cần mình gợi ý sản phẩm phù hợp ngân sách không?'
            ]);
        }

        if ($this->isPaymentQuestion($lowerMessage)) {
            return response()->json([
                'type' => 'text',
                'message' => 'Hiện shop hỗ trợ <b>COD</b> và <b>chuyển khoản TPBank</b> (tuỳ đơn). Bạn có thể đặt nhanh ngay trong chatbot hoặc vào trang sản phẩm để thanh toán chi tiết.'
            ]);
        }

        if ($this->isComboQuestion($lowerMessage)) {
            return $this->handleComboQuestion();
        }

        if ($this->isGreeting($lowerMessage)) {
            return response()->json([
                'type' => 'text',
                'message' => 'Xin chào! Mình là chatbot tư vấn của shop. Bạn có thể hỏi: "áo dưới 300k", "sản phẩm sale", "giày giá rẻ", "giá sản phẩm 11 bao nhiêu", hoặc bấm đặt hàng nhanh.'
            ]);
        }

        if ($this->isSaleQuestion($lowerMessage)) {
            $products = Product::where('status', 1)
                ->whereNotNull('discount_price')
                ->where('discount_price', '>', 0)
                ->orderBy('discount_price', 'asc')
                ->limit(6)
                ->get();

            return $this->productResponse($products, 'Đây là một số sản phẩm đang giảm giá:');
        }

        if ($this->isNewArrivalQuestion($lowerMessage)) {
            $products = Product::where('status', 1)
                ->latest()
                ->limit(6)
                ->get();

            return $this->productResponse($products, 'Đây là một số sản phẩm mới về:');
        }

        if ($this->isCheapQuestion($lowerMessage)) {
            $products = Product::where('status', 1)
                ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
                ->limit(6)
                ->get();

            return $this->productResponse($products, 'Đây là một số sản phẩm giá tốt:');
        }

        if ($this->isExpensiveQuestion($lowerMessage)) {
            $products = Product::where('status', 1)
                ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) DESC')
                ->limit(6)
                ->get();

            return $this->productResponse($products, 'Đây là một số sản phẩm cao cấp của shop:');
        }

        $context = $this->mergeContext($context, $lowerMessage);
        $request->session()->put('chatbot_context', $context);

        $query = Product::where('status', 1);
        $this->applyContextToProductQuery($query, $context);

        $products = $query
            ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
            ->limit(6)
            ->get();

        if ($products->count() > 0) {
            $messageText = 'Mình tìm thấy một số sản phẩm phù hợp với nhu cầu của bạn:';
            if (!empty($context['size'])) {
                $messageText .= '<br><small>Lưu ý: hiện dữ liệu demo chưa có cột size riêng nên mình đang lọc theo giới tính/màu/giá trước cho bạn.</small>';
            }

            return $this->productResponse($products, $messageText);
        }

        return response()->json([
            'type' => 'text',
            'message' => 'Mình chưa tìm thấy sản phẩm phù hợp. Bạn có thể thử nhập: "áo", "giày", "sản phẩm sale", "dưới 300k", "giá sản phẩm 11 bao nhiêu" hoặc "giá rẻ".'
        ]);
    }

    public function order(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:400',
        ], [
            'product_id.required' => 'Vui lòng chọn sản phẩm.',
            'product_id.exists' => 'Sản phẩm không tồn tại.',
            'fullname.required' => 'Vui lòng nhập họ tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'address.required' => 'Vui lòng nhập địa chỉ.',
            'email.email' => 'Email không hợp lệ.',
            'quantity.required' => 'Vui lòng nhập số lượng.',
            'quantity.min' => 'Số lượng phải lớn hơn 0.',
        ]);

        $product = Product::where('status', 1)->findOrFail($request->product_id);
        $price = $product->final_price;
        $quantity = (int) $request->quantity;
        $total = $price * $quantity;

        DB::beginTransaction();

        try {
            $customer = Customer::updateOrCreate(
                ['phone' => $request->phone],
                [
                    'fullname' => $request->fullname,
                    'email' => $request->email,
                    'address' => $request->address,
                ]
            );

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_code' => 'OD' . now()->format('YmdHis') . strtoupper(Str::random(4)),
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => 'COD',
                'payment_status' => 'unpaid',
                'note' => $request->note,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đặt hàng thành công! Mã đơn hàng của bạn là ' . $order->order_code . '. Shop sẽ liên hệ xác nhận sớm nhất.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.'
            ], 500);
        }
    }

    private function productResponse($products, $message)
    {
        if ($products->count() === 0) {
            return response()->json([
                'type' => 'text',
                'message' => 'Hiện tại shop chưa có sản phẩm phù hợp với yêu cầu này.'
            ]);
        }

        return response()->json([
            'type' => 'products',
            'message' => $message,
            'products' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->proname,
                    'price' => number_format($product->final_price) . ' đ',
                    'old_price' => $product->discount_percent > 0 ? number_format($product->price) . ' đ' : null,
                    'image' => asset('storage/products/' . $product->image),
                    'url' => route('product.show', $product->slug),
                ];
            })->values()
        ]);
    }

    private function isGreeting($message)
    {
        return Str::contains($message, [
            'xin chào',
            'chào',
            'hello',
            'hi',
            'tư vấn',
            'hỗ trợ'
        ]);
    }

    private function isSaleQuestion($message)
    {
        return Str::contains($message, [
            'sale',
            'giảm giá',
            'khuyến mãi',
            'ưu đãi'
        ]);
    }

    private function isCheapQuestion($message)
    {
        return Str::contains($message, [
            'giá rẻ',
            'rẻ',
            'thấp nhất',
            'tiết kiệm'
        ]);
    }

    private function isNewArrivalQuestion($message)
    {
        return Str::contains($message, [
            'mới về',
            'hàng mới',
            'new arrival',
            'sản phẩm mới'
        ]);
    }

    private function isExpensiveQuestion($message)
    {
        return Str::contains($message, [
            'cao cấp',
            'đắt',
            'mắc',
            'xịn',
            'tốt nhất'
        ]);
    }

    private function isPriceQuestion($message)
    {
        return Str::contains($message, [
            'giá',
            'bao nhiêu',
            'nhiêu tiền',
            'giá tiền',
            'giá sản phẩm',
            'sản phẩm này bao nhiêu'
        ]);
    }

    private function isPostQuestion($message)
    {
        return Str::contains($message, [
            'bài viết',
            'blog',
            'mẹo phối đồ',
            'xu hướng',
            'tin tức thời trang',
            'gợi ý phối đồ'
        ]);
    }

    private function isComboQuestion($message)
    {
        return Str::contains($message, [
            'combo',
            'outfit',
            'phối đồ',
            'set đồ'
        ]);
    }

    private function isOrderTrackingQuestion($message)
    {
        return Str::contains($message, [
            'theo dõi đơn',
            'trạng thái đơn',
            'tra cứu đơn',
            'mã đơn'
        ]);
    }

    private function isResetContextQuestion($message)
    {
        return Str::contains($message, [
            'xóa bộ lọc',
            'reset',
            'làm mới tìm kiếm',
            'tìm lại từ đầu'
        ]);
    }

    private function isPolicyQuestion($message)
    {
        return Str::contains($message, [
            'đổi trả',
            'chính sách',
            'vận chuyển',
            'ship',
            'giao hàng'
        ]);
    }

    private function isPaymentQuestion($message)
    {
        return Str::contains($message, [
            'thanh toán',
            'chuyển khoản',
            'cod',
            'tpbank',
            'trả tiền'
        ]);
    }

    private function handlePostQuestion($message)
    {
        $keywords = $this->extractKeywords($message);

        $query = Post::where('status', 1);

        if (!empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('content', 'LIKE', '%' . $keyword . '%');
                }
            });
        }

        $posts = $query->latest()->limit(5)->get();

        if ($posts->isEmpty()) {
            return response()->json([
                'type' => 'text',
                'message' => 'Mình chưa thấy bài viết phù hợp. Bạn thử hỏi như: "mẹo phối đồ", "xu hướng mới", "bài viết thời trang nam".'
            ]);
        }

        return response()->json([
            'type' => 'posts',
            'message' => 'Đây là một số bài viết bạn có thể quan tâm:',
            'posts' => $posts->map(function ($post) {
                return [
                    'title' => $post->title,
                    'url' => route('client.post.show', $post->slug),
                    'image' => $post->image
                        ? asset('storage/posts/' . $post->image)
                        : asset('images/no-image.png'),
                ];
            })->values(),
        ]);
    }

    private function handleComboQuestion()
    {
        $top = Product::where('status', 1)
            ->where(function ($q) {
                $q->where('proname', 'like', '%áo%')
                    ->orWhere('proname', 'like', '%thun%')
                    ->orWhere('proname', 'like', '%sơ mi%');
            })
            ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
            ->first();

        $bottom = Product::where('status', 1)
            ->where(function ($q) {
                $q->where('proname', 'like', '%quần%')
                    ->orWhere('proname', 'like', '%jean%')
                    ->orWhere('proname', 'like', '%chân váy%');
            })
            ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
            ->first();

        $accessory = Product::where('status', 1)
            ->where(function ($q) {
                $q->where('proname', 'like', '%mũ%')
                    ->orWhere('proname', 'like', '%túi%')
                    ->orWhere('proname', 'like', '%thắt lưng%')
                    ->orWhere('proname', 'like', '%phụ kiện%');
            })
            ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
            ->first();

        $products = collect([$top, $bottom, $accessory])
            ->filter()
            ->unique('id')
            ->values();

        if ($products->isEmpty()) {
            return response()->json([
                'type' => 'text',
                'message' => 'Hiện mình chưa ghép được combo phù hợp. Bạn thử nói rõ hơn như: "combo đi học", "outfit công sở".'
            ]);
        }

        return $this->productResponse($products, 'Mình gợi ý combo nhanh (áo + quần + phụ kiện) cho bạn:');
    }

    private function handleOrderTrackingQuestion($message)
    {
        preg_match('/\b(?:OD|DH)[A-Z0-9]+\b/i', strtoupper($message), $orderCodeMatch);
        preg_match('/\b0\d{9,10}\b/', preg_replace('/\s+/', '', $message), $phoneMatch);
        preg_match('/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/', $message, $emailMatch);

        $orderCode = $orderCodeMatch[0] ?? null;
        $phone = $phoneMatch[0] ?? null;
        $email = $emailMatch[0] ?? null;

        if (!$orderCode || (!$phone && !$email)) {
            return response()->json([
                'type' => 'text',
                'message' => 'Để tra cứu đơn, bạn gửi theo mẫu:<br><b>Theo dõi đơn ODxxxx SĐT</b> hoặc <b>Theo dõi đơn ODxxxx email</b>.<br>Ví dụ: <i>Theo dõi đơn OD202605080001ABCD 0912345678</i>'
            ]);
        }

        $order = Order::with('customer')
            ->where('order_code', $orderCode)
            ->whereHas('customer', function ($q) use ($phone, $email) {
                if ($phone && $email) {
                    $q->where(function ($q2) use ($phone, $email) {
                        $q2->where('phone', $phone)->orWhere('email', $email);
                    });
                } elseif ($phone) {
                    $q->where('phone', $phone);
                } else {
                    $q->where('email', $email);
                }
            })
            ->first();

        if (!$order) {
            return response()->json([
                'type' => 'text',
                'message' => 'Không tìm thấy đơn hàng khớp thông tin xác thực. Vui lòng kiểm tra lại mã đơn + SĐT/email đã dùng khi đặt hàng.'
            ]);
        }

        $statusMap = [
            'pending' => 'Chờ xác nhận',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao',
            'delivered' => 'Đã giao',
            'cancelled' => 'Đã hủy',
        ];

        $paymentStatusMap = [
            'unpaid' => 'Chưa thanh toán',
            'paid' => 'Đã thanh toán',
            'failed' => 'Thanh toán thất bại',
        ];

        $statusText = $statusMap[$order->status] ?? $order->status;
        $paymentText = $paymentStatusMap[$order->payment_status] ?? $order->payment_status;

        return response()->json([
            'type' => 'text',
            'message' => 'Đơn <b>' . $order->order_code . '</b><br>Trạng thái: <b>' . $statusText . '</b><br>Thanh toán: <b>' . $paymentText . '</b><br>Tổng tiền: <b>' . number_format((int) $order->total_amount) . ' đ</b>'
        ]);
    }

    private function mergeContext(array $context, string $message): array
    {
        $colors = ['trắng', 'đen', 'xám', 'be', 'xanh navy', 'xanh denim', 'nâu', 'hồng pastel', 'kem', 'xanh rêu'];
        $sizes = ['s', 'm', 'l', 'xl', 'xxl'];

        if (Str::contains($message, 'nam') && !Str::contains($message, 'nam nữ')) {
            $context['gender'] = 'nam';
        }
        if (Str::contains($message, 'nữ')) {
            $context['gender'] = 'nu';
        }
        if (Str::contains($message, 'unisex') || Str::contains($message, 'nam nữ')) {
            $context['gender'] = 'unisex';
        }

        foreach ($colors as $color) {
            if (Str::contains($message, $color)) {
                $context['colors'] = [$color];
                break;
            }
        }

        foreach ($sizes as $size) {
            if (preg_match('/\b' . preg_quote($size, '/') . '\b/i', $message)) {
                $context['size'] = strtoupper($size);
                break;
            }
        }

        $maxPrice = $this->extractPrice($message);
        if ($maxPrice) {
            $context['max_price'] = $maxPrice;
        }

        $keywords = $this->extractKeywords($message);
        if (!empty($keywords)) {
            $context['keywords'] = array_values($keywords);
        }

        return $context;
    }

    private function applyContextToProductQuery($query, array $context): void
    {
        if (!empty($context['max_price'])) {
            $query->whereRaw('COALESCE(NULLIF(discount_price, 0), price) <= ?', [$context['max_price']]);
        }

        if (!empty($context['keywords'])) {
            $query->where(function ($q) use ($context) {
                foreach ($context['keywords'] as $keyword) {
                    $q->orWhere('proname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('description', 'LIKE', '%' . $keyword . '%');
                }
            });
        }

        if (!empty($context['gender'])) {
            if ($context['gender'] === 'nam') {
                $query->where('proname', 'like', '%nam%');
            } elseif ($context['gender'] === 'nu') {
                $query->where('proname', 'like', '%nữ%');
            } else {
                $query->where(function ($q) {
                    $q->where('proname', 'like', '%unisex%')
                        ->orWhere('proname', 'like', '%nam nữ%');
                });
            }
        }

        if (!empty($context['colors'])) {
            $query->where(function ($q) use ($context) {
                foreach ($context['colors'] as $color) {
                    $q->orWhere('proname', 'like', '%màu ' . $color . '%');
                }
            });
        }
    }

    private function handlePriceQuestion($message)
    {
        $product = null;

        // Ví dụ: giá sản phẩm 11 bao nhiêu
        // Ví dụ: giá của sản phẩm 11 bao nhiêu
        if (preg_match('/sản phẩm\s+(\d+)/u', $message, $matches)) {
            $productId = (int) $matches[1];

            $product = Product::where('status', 1)
                ->where('id', $productId)
                ->first();
        }

        // Ví dụ: giá 11
        if (!$product && preg_match('/\b(\d+)\b/u', $message, $matches)) {
            $productId = (int) $matches[1];

            $product = Product::where('status', 1)
                ->where('id', $productId)
                ->first();
        }

        // Ví dụ: áo thun giá bao nhiêu
        if (!$product) {
            $keywords = $this->extractKeywords($message);

            if (!empty($keywords)) {
                $product = Product::where('status', 1)
                    ->where(function ($q) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $q->orWhere('proname', 'LIKE', '%' . $keyword . '%')
                                ->orWhere('description', 'LIKE', '%' . $keyword . '%');
                        }
                    })
                    ->orderByRaw('COALESCE(NULLIF(discount_price, 0), price) ASC')
                    ->first();
            }
        }

        if (!$product) {
            return response()->json([
                'type' => 'text',
                'message' => 'Mình chưa tìm thấy sản phẩm bạn hỏi. Bạn có thể hỏi theo mẫu: "giá sản phẩm 11 bao nhiêu" hoặc nhập tên sản phẩm cụ thể hơn nhé.'
            ]);
        }

        $price = number_format($product->final_price) . ' đ';
        $oldPrice = '';

        if ($product->discount_percent > 0) {
            $oldPrice = '<br>Giá gốc: <del>' . number_format($product->price) . ' đ</del>';
        }

        return response()->json([
            'type' => 'products',
            'message' => 'Sản phẩm bạn hỏi là: <b>' . $product->proname . '</b><br>Giá hiện tại: <b style="color:#dc2626;">' . $price . '</b>' . $oldPrice,
            'products' => [
                [
                    'id' => $product->id,
                    'name' => $product->proname,
                    'price' => $price,
                    'old_price' => $product->discount_percent > 0 ? number_format($product->price) . ' đ' : null,
                    'image' => asset('storage/products/' . $product->image),
                    'url' => route('product.show', $product->slug),
                ]
            ]
        ]);
    }

    private function extractPrice($message)
    {
        if (preg_match('/(\d+)\s*k/i', $message, $matches)) {
            return (int) $matches[1] * 1000;
        }

        if (preg_match('/(\d+)\s*tr/i', $message, $matches)) {
            return (int) $matches[1] * 1000000;
        }

        if (preg_match('/(\d[\d\.]*)\s*(đ|vnd|vnđ)/i', $message, $matches)) {
            return (int) str_replace('.', '', $matches[1]);
        }

        return null;
    }

    private function extractKeywords($message)
    {
        $removeWords = [
            'tôi',
            'muốn',
            'mua',
            'cần',
            'tìm',
            'sản phẩm',
            'giá',
            'giá tiền',
            'bao',
            'nhiêu',
            'bao nhiêu',
            'tiền',
            'dưới',
            'trên',
            'khoảng',
            'cho',
            'của',
            'shop',
            'có',
            'không',
            'nào',
            'đẹp',
            'rẻ',
            'sale',
            'giảm giá',
            'tư vấn',
            'giúp',
            'mình',
            'với'
        ];

        $message = str_replace($removeWords, ' ', $message);
        $message = preg_replace('/\d+\s*(k|tr|đ|vnd|vnđ)?/i', ' ', $message);
        $message = trim(preg_replace('/\s+/', ' ', $message));

        if ($message === '') {
            return [];
        }

        return array_filter(explode(' ', $message), function ($word) {
            return mb_strlen($word, 'UTF-8') >= 2;
        });
    }
}