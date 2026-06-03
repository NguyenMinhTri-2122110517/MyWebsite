<div class="chatbot-box" id="chatbotBox">
    <button class="chatbot-toggle" id="chatbotToggle" type="button">
        <span>💬</span>
    </button>

    <div class="chatbot-panel" id="chatbotPanel">
        <div class="chatbot-header">
            <div>
                <strong>Shop Assistant</strong>
                <small>Tư vấn sản phẩm & đặt hàng</small>
            </div>
            <button type="button" id="chatbotClose">×</button>
        </div>

        <div class="chatbot-body" id="chatbotBody">
            <div class="chat-message bot">
                Xin chào! Mình có thể tư vấn sản phẩm và hỗ trợ bạn đặt hàng nhanh.
                <br>
                Bạn thử nhập: <b>sản phẩm sale</b>, <b>áo dưới 300k</b>, <b>giá rẻ</b>.
            </div>

            <div class="chatbot-quick-replies">
                <button type="button" class="chatbot-quick-reply" data-message="sản phẩm sale">Hàng sale</button>
                <button type="button" class="chatbot-quick-reply" data-message="sản phẩm mới về">Mới về</button>
                <button type="button" class="chatbot-quick-reply" data-message="chính sách đổi trả">Đổi trả</button>
                <button type="button" class="chatbot-quick-reply" data-message="theo dõi đơn">Theo dõi đơn</button>
            </div>
        </div>

        <form class="chatbot-input" id="chatbotForm">
            <input type="text" id="chatbotInput" placeholder="Nhập nội dung cần tư vấn..." autocomplete="off">
            <button type="submit">Gửi</button>
        </form>
    </div>
</div>

<div class="chatbot-order-modal" id="chatbotOrderModal">
    <div class="chatbot-order-content">
        <div class="chatbot-order-header">
            <h5>Đặt hàng nhanh</h5>
            <button type="button" id="chatbotOrderClose">×</button>
        </div>

        <form id="chatbotOrderForm">
            <input type="hidden" id="orderProductId">

            <div class="mb-2">
                <label class="form-label">Sản phẩm</label>
                <input type="text" id="orderProductName" class="form-control" readonly>
            </div>

            <div class="mb-2">
                <label class="form-label">Họ tên</label>
                <input type="text" id="orderFullname" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Số điện thoại</label>
                <input type="text" id="orderPhone" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" id="orderEmail" class="form-control">
            </div>

            <div class="mb-2">
                <label class="form-label">Địa chỉ</label>
                <input type="text" id="orderAddress" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Số lượng</label>
                <input type="number" id="orderQuantity" class="form-control" value="1" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <textarea id="orderNote" class="form-control" rows="2"></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Xác nhận đặt hàng
            </button>
        </form>
    </div>
</div>