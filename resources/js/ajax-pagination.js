document.addEventListener('DOMContentLoaded', function () {
    const productList = document.getElementById('ajax-product-list');

    if (!productList) {
        return;
    }

    document.addEventListener('click', function (event) {
        const link = event.target.closest('#ajax-product-list .pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();

        const url = link.getAttribute('href');

        if (!url) {
            return;
        }

        productList.style.opacity = '0.5';

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Không thể tải dữ liệu phân trang');
                }

                return response.text();
            })
            .then(function (html) {
                productList.innerHTML = html;

                window.history.pushState({}, '', url);

                window.scrollTo({
                    top: productList.offsetTop - 80,
                    behavior: 'smooth',
                });
            })
            .catch(function () {
                alert('Có lỗi xảy ra khi tải trang sản phẩm.');
            })
            .finally(function () {
                productList.style.opacity = '1';
            });
    });
});