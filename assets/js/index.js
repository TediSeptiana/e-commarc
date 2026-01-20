document.addEventListener('DOMContentLoaded', () => {
    // Hero Carousel Logic
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;

    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    if (slides.length > 0) {
        setInterval(nextSlide, 5000);
    }

    // AJAX: Fetch Products
    const productsGrid = document.querySelector('.products-grid');
    const cartCountBadge = document.querySelector('.cart-count');

    // Core Cart Logic
    let cart = JSON.parse(localStorage.getItem('ecomarch_cart')) || [];

    function updateCartUI() {
        if (cartCountBadge) {
            cartCountBadge.textContent = cart.length;
        }
    }

    // Initialize UI
    updateCartUI();

    async function fetchProducts() {
        try {
            const response = await fetch('api/get_products.php');
            const result = await response.json();

            if (result.status === 'success' && result.data.length > 0) {
                renderProducts(result.data);
            }
        } catch (error) {
            console.error('Error fetching products:', error);
        }
    }

    function renderProducts(products) {
        if (!productsGrid) return;
        productsGrid.innerHTML = ''; // Clear placeholders

        products.forEach(product => {
            const card = document.createElement('div');
            card.className = 'product-card';

            const imageStyle = product.image_url
                ? `style="background-image: url('${product.image_url}');"`
                : `style="background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;"`;

            const imageContent = product.image_url
                ? ''
                : '<i class="fas fa-shopping-bag fa-3x" style="color: #ccc;"></i>';

            card.innerHTML = `
                <div class="product-image" ${imageStyle}>${imageContent}</div>
                <div class="product-info">
                    <h3 class="product-name">${product.product_name}</h3>
                    <p class="product-price">${product.formatted_price}</p>
                    <div class="product-meta">
                        <span class="star-rating"><i class="fas fa-star"></i> 5.0</span>
                        <span>| ${product.category_name}</span>
                    </div>
                </div>
                <button class="add-to-cart-float" data-id="${product.product_id}">
                    <i class="fas fa-plus"></i>
                </button>
            `;
            productsGrid.appendChild(card);
        });

        // Re-attach event listeners for cart buttons
        attachCartListeners();
    }

    function attachCartListeners() {
        document.querySelectorAll('.add-to-cart-float').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const productId = btn.getAttribute('data-id');

                // Add to cart array
                cart.push({ id: productId, addedAt: new Date().toISOString() });

                // Save to localStorage
                localStorage.setItem('ecomarch_cart', JSON.stringify(cart));

                // Update UI
                updateCartUI();

                // Animation effect
                if (cartCountBadge) {
                    cartCountBadge.style.transform = 'scale(1.3)';
                    setTimeout(() => {
                        cartCountBadge.style.transform = 'scale(1)';
                    }, 200);
                }
            });
        });
    }

    fetchProducts();

    // Scroll Header Logic
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.boxShadow = 'var(--shadow-md)';
        } else {
            header.style.boxShadow = 'var(--shadow-sm)';
        }
    });
});
