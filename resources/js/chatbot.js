document.addEventListener('DOMContentLoaded', function () {
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotPanel = document.getElementById('chatbotPanel');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotBody = document.getElementById('chatbotBody');
    const chatbotForm = document.getElementById('chatbotForm');
    const chatbotInput = document.getElementById('chatbotInput');

    const orderModal = document.getElementById('chatbotOrderModal');
    const orderClose = document.getElementById('chatbotOrderClose');
    const orderForm = document.getElementById('chatbotOrderForm');

    if (!chatbotToggle || !chatbotPanel) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    chatbotToggle.addEventListener('click', function () {
        chatbotPanel.classList.toggle('active');
    });

    chatbotClose.addEventListener('click', function () {
        chatbotPanel.classList.remove('active');
    });

    function sendChatMessage(message) {
        if (!message) {
            return;
        }

        appendMessage(message, 'user');
        chatbotInput.value = '';

        appendTyping();

        fetch('/chatbot/message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                message: message
            })
        })
            .then(response => response.json())
            .then(data => {
                removeTyping();

                if (data.type === 'products') {
                    appendProducts(data.message, data.products);
                } else if (data.type === 'posts') {
                    appendPosts(data.message, data.posts || []);
                } else {
                    appendMessage(data.message, 'bot');
                }
            })
            .catch(() => {
                removeTyping();
                appendMessage('Có lỗi xảy ra, bạn vui lòng thử lại nhé.', 'bot');
            });
    }

    chatbotForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const message = chatbotInput.value.trim();
        sendChatMessage(message);
    });

    chatbotBody.addEventListener('click', function (e) {
        const quickReply = e.target.closest('.chatbot-quick-reply');
        if (quickReply) {
            const quickMessage = quickReply.dataset.message || '';
            sendChatMessage(quickMessage);
            return;
        }
    });

    chatbotBody.addEventListener('click', function (e) {
        if (e.target.classList.contains('chatbot-order-btn')) {
            const productId = e.target.dataset.id;
            const productName = e.target.dataset.name;

            document.getElementById('orderProductId').value = productId;
            document.getElementById('orderProductName').value = productName;

            orderModal.classList.add('active');
        }
    });

    orderClose.addEventListener('click', function () {
        orderModal.classList.remove('active');
    });

    orderModal.addEventListener('click', function (e) {
        if (e.target === orderModal) {
            orderModal.classList.remove('active');
        }
    });

    orderForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const submitButton = orderForm.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerText = 'Đang xử lý...';

        fetch('/chatbot/order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: document.getElementById('orderProductId').value,
                fullname: document.getElementById('orderFullname').value,
                phone: document.getElementById('orderPhone').value,
                email: document.getElementById('orderEmail').value,
                address: document.getElementById('orderAddress').value,
                quantity: document.getElementById('orderQuantity').value,
                note: document.getElementById('orderNote').value
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    orderModal.classList.remove('active');
                    orderForm.reset();
                    appendMessage(data.message, 'bot');
                    chatbotPanel.classList.add('active');
                } else {
                    alert(data.message || 'Đặt hàng thất bại.');
                }
            })
            .catch(() => {
                alert('Có lỗi xảy ra khi đặt hàng.');
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.innerText = 'Xác nhận đặt hàng';
            });
    });

    function appendMessage(message, type) {
        const div = document.createElement('div');
        div.className = 'chat-message ' + type;
        div.innerHTML = message;
        chatbotBody.appendChild(div);
        scrollToBottom();
    }

    function appendTyping() {
        const div = document.createElement('div');
        div.className = 'chat-message bot chatbot-typing';
        div.innerHTML = 'Đang trả lời...';
        chatbotBody.appendChild(div);
        scrollToBottom();
    }

    function removeTyping() {
        const typing = document.querySelector('.chatbot-typing');

        if (typing) {
            typing.remove();
        }
    }

    function appendProducts(message, products) {
        appendMessage(message, 'bot');

        const wrapper = document.createElement('div');
        wrapper.className = 'chat-products';

        products.forEach(product => {
            const item = document.createElement('div');
            item.className = 'chat-product-item';

            item.innerHTML = `
                <img src="${product.image}" alt="${product.name}">
                <div class="chat-product-info">
                    <strong>${product.name}</strong>
                    <div>
                        ${product.old_price ? `<span class="old-price">${product.old_price}</span>` : ''}
                        <span class="new-price">${product.price}</span>
                    </div>
                    <div class="chat-product-actions">
                        <a href="${product.url}" target="_blank">Chi tiết</a>
                        <button type="button"
                            class="chatbot-order-btn"
                            data-id="${product.id}"
                            data-name="${product.name}">
                            Đặt nhanh
                        </button>
                    </div>
                </div>
            `;

            wrapper.appendChild(item);
        });

        chatbotBody.appendChild(wrapper);
        scrollToBottom();
    }

    function appendPosts(message, posts) {
        appendMessage(message, 'bot');

        const wrapper = document.createElement('div');
        wrapper.className = 'chat-products';

        posts.forEach(post => {
            const item = document.createElement('div');
            item.className = 'chat-product-item';

            item.innerHTML = `
                <img src="${post.image}" alt="${post.title}">
                <div class="chat-product-info">
                    <strong>${post.title}</strong>
                    <div class="chat-product-actions">
                        <a href="${post.url}" target="_blank">Đọc bài viết</a>
                    </div>
                </div>
            `;

            wrapper.appendChild(item);
        });

        chatbotBody.appendChild(wrapper);
        scrollToBottom();
    }

    function scrollToBottom() {
        chatbotBody.scrollTop = chatbotBody.scrollHeight;
    }
});