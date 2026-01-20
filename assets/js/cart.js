// assets/js/cart.js
document.addEventListener('DOMContentLoaded', () => {
    const cartItemsList = document.getElementById('cartItemsList');
    const totalItemsText = document.getElementById('totalItems');
    const totalPriceText = document.getElementById('totalPrice');
    const checkoutBtn = document.getElementById('checkoutBtn');

    let cart = JSON.parse(localStorage.getItem('ecomarch_cart')) || [];
    let productDetails = [];

    async function initCart() {
        if (cart.length === 0) {
            renderEmptyCart();
            return;
        }

        const productIds = [...new Set(cart.map(item => item.id))];

        try {
            const response = await fetch('api/get_cart_details.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ productIds })
            });
            const result = await response.json();

            if (result.status === 'success') {
                productDetails = result.data;
                renderCartItems();
            } else {
                renderError('Gagal memuat data produk.');
            }
        } catch (error) {
            console.error('Error loading cart:', error);
            renderError('Terjadi kesalahan jaringan.');
        }
    }

    function renderCartItems() {
        if (cart.length === 0) {
            renderEmptyCart();
            return;
        }

        // Group cart items to count quantities
        const counts = {};
        cart.forEach(item => { counts[item.id] = (counts[item.id] || 0) + 1; });

        cartItemsList.innerHTML = '<h2>Keranjang Belanja</h2>';

        let totalItems = 0;
        let totalPrice = 0;

        productDetails.forEach(product => {
            const qty = counts[product.product_id] || 0;
            if (qty === 0) return;

            totalItems += qty;
            totalPrice += product.price * qty;

            const itemEl = document.createElement('div');
            itemEl.className = 'cart-item';
            itemEl.innerHTML = `
                <img src="${product.image_url || 'assets/img/placeholder.png'}" class="cart-item-img">
                <div class="cart-item-info">
                    <h3>${product.product_name}</h3>
                    <p class="cart-item-price">Rp ${numberFormat(product.price)}</p>
                    <div class="cart-item-actions">
                        <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty(${product.product_id}, -1)">-</button>
                            <span class="qty-val">${qty}</span>
                            <button class="qty-btn" onclick="updateQty(${product.product_id}, 1)">+</button>
                        </div>
                        <button class="remove-btn" onclick="removeFromCart(${product.product_id})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            `;
            cartItemsList.appendChild(itemEl);
        });

        totalItemsText.textContent = totalItems;
        totalPriceText.textContent = `Rp ${numberFormat(totalPrice)}`;
        checkoutBtn.disabled = false;
    }

    window.updateQty = (id, delta) => {
        const idStr = String(id);
        if (delta > 0) {
            cart.push({ id: idStr, addedAt: new Date().toISOString() });
        } else {
            const index = cart.findLastIndex(item => item.id === idStr);
            if (index !== -1) cart.splice(index, 1);
        }
        saveAndRender();
    };

    window.removeFromCart = (id) => {
        const idStr = String(id);
        cart = cart.filter(item => item.id !== idStr);
        saveAndRender();
    };

    function saveAndRender() {
        localStorage.setItem('ecomarch_cart', JSON.stringify(cart));
        renderCartItems();
    }

    function renderEmptyCart() {
        cartItemsList.innerHTML = `
            <h2>Keranjang Belanja</h2>
            <div style="padding: 50px; text-align: center;">
                <i class="fas fa-shopping-cart fa-3x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                <p style="color: var(--text-dim);">Wah, keranjang belanjamu kosong!</p>
                <a href="index.php" class="cta-btn" style="margin-top: 20px; display: inline-block;">Mulai Belanja</a>
            </div>
        `;
        totalItemsText.textContent = '0';
        totalPriceText.textContent = 'Rp 0';
        checkoutBtn.disabled = true;
    }

    function renderError(msg) {
        cartItemsList.innerHTML = `<div style="padding: 40px; color: #ef4444; text-align: center;">${msg}</div>`;
    }

    function numberFormat(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    initCart();
});
