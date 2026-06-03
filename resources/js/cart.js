document.addEventListener("submit", function (e) {
    const form = e.target.closest(".form-add-cart");
    if (!form) return;

    e.preventDefault();
    addToCart(form);
});

export function addToCart(form) {
    const url = form.action;
    const formData = new FormData(form);

    fetch(url, {
        method: "POST",
        body: formData,
        headers: {
            "Accept": "application/json"
        }
    })
    .then(res => {
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.json();
    })
    .then(data => {
        const cartCount = document.getElementById("cart-count");
        if (cartCount && data.cart_count !== undefined) {
            cartCount.innerText = data.cart_count;
        }

        const container = document.getElementById('ajax-alert-container');
        if (container) {
            container.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }
    })
    .catch(err => {
        console.error("Lỗi:", err);
    });
}