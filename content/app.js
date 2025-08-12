// Global variables and product data
const CART_STORAGE_KEY = 'harim_cart_data'; // Unique key for localStorage
let cart = {}; // Object to store cart items: {productId: {product, quantity}}

// Dummy product data (replace with actual data from backend if available)
const productsData = [
    { id: 'egg001', name: '하림 신선 1등급 계란 (10구)', price: 6500, image: 'content/visuals/content/eggs_10pack.jpg', category: 'eggs', description: '매일 아침 농장에서 갓 수확한 신선한 1등급 계란입니다.' },
    { id: 'egg002', name: '하림 유기농 행복 계란 (15구)', price: 9800, image: 'content/visuals/content/organic_eggs_15pack.webp', category: 'eggs', description: '유기농 사료로 키운 닭이 낳은 프리미엄 계란입니다.' },
    { id: 'meat001', name: '하림 무항생제 닭가슴살 (500g)', price: 8900, image: 'content/visuals/content/antibiotic_free_chicken_breast.jpg', category: 'meat', description: '다이어트와 건강에 좋은 무항생제 닭가슴살입니다.' },
    { id: 'meat002', name: '하림 신선 닭다리살 (1kg)', price: 12500, image: 'content/visuals/content/fresh_chicken_thigh_1kg.jpg', category: 'meat', description: '쫄깃하고 부드러운 식감의 신선한 닭다리살입니다.' },
    { id: 'meat003', name: '하림 토종닭 백숙용 (1.2kg)', price: 18000, image: 'content/visuals/content/native_chicken_for_soup.jpg', category: 'meat', description: '깊고 진한 국물 맛을 내는 토종닭 백숙용입니다.' },
    { id: 'set001', name: '하림 건강 세트 (닭가슴살 + 계란)', price: 19900, image: 'content/visuals/content/health_set_chicken_egg.png', category: 'sets', description: '인기 제품을 한 번에! 건강을 위한 알찬 구성입니다.' },
    { id: 'set002', name: '하림 캠핑 바베큐 세트', price: 29500, image: 'content/visuals/content/camping_bbq_set.jpg', category: 'sets', description: '캠핑이나 야외 바베큐에 최적화된 세트입니다.' },
    { id: 'egg003', name: '하림 특란 (30구)', price: 15000, image: 'content/visuals/content/large_eggs_30pack.webp', category: 'eggs', description: '온 가족이 넉넉하게 즐길 수 있는 특란 30구입니다.' },
    { id: 'meat004', name: '하림 닭볶음탕용 (1kg)', price: 10500, image: 'content/visuals/content/chicken_for_dakbokkeumtang.jpg', category: 'meat', description: '매콤한 닭볶음탕에 안성맞춤인 닭고기입니다.' },
];

// DOM Elements caching
const cartIconBtn = document.getElementById('cart-icon-btn');
const cartCountSpan = document.getElementById('cart-count');
const cartModal = document.getElementById('cartModal');
const cartItemsContainer = document.getElementById('cart-items-container');
const cartTotalPriceSpan = document.getElementById('cart-total-price');
const emptyCartMessage = document.getElementById('empty-cart-message');
const checkoutBtn = document.getElementById('checkout-btn');
const checkoutModal = document.getElementById('checkoutModal');
const checkoutForm = document.getElementById('checkout-form');
const checkoutProductsHiddenInput = document.getElementById('checkout-products-hidden-input');
const orderConfirmationModal = document.getElementById('orderConfirmationModal');
const orderIdSpan = document.getElementById('order-id');
const productListContainer = document.getElementById('product-list-container');
const productSearchInput = document.getElementById('product-search-input');
const productSearchBtn = document.getElementById('product-search-btn');
const filterButtons = document.querySelectorAll('.filter-btn');
const noProductsMessage = document.getElementById('no-products-message');
const categoryCards = document.querySelectorAll('.category-card');

const cookieConsentModal = document.getElementById('cookieConsentModal');
const acceptAllCookiesBtn = document.getElementById('acceptAllCookiesBtn');
const rejectCookiesBtn = document.getElementById('rejectCookiesBtn');
const customizeCookiesBtn = document.getElementById('customizeCookiesBtn');
const saveCookieSelectionBtn = document.getElementById('saveCookieSelectionBtn');
const cookieSettingsFooter = document.getElementById('cookieSettingsFooter');
const cookieAnalyticsCheckbox = document.getElementById('cookieAnalytics');
const cookieMarketingCheckbox = document.getElementById('cookieMarketing');

// Bootstrap Modal instances
const bsCartModal = cartModal ? new bootstrap.Modal(cartModal) : null;
const bsCheckoutModal = checkoutModal ? new bootstrap.Modal(checkoutModal) : null;
const bsOrderConfirmationModal = orderConfirmationModal ? new bootstrap.Modal(orderConfirmationModal) : null;
const bsCookieConsentModal = cookieConsentModal ? new bootstrap.Modal(cookieConsentModal) : null;

/**
 * Generates a unique ID for orders or cart storage.
 * @returns {string} A unique ID string.
 */
function generateUniqueId() {
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
        const r = Math.random() * 16 | 0, v = c === 'x' ? r : (r & 0x3 | 0x8);
        return v.toString(16);
    });
}

/**
 * Saves the current cart state to localStorage.
 */
function saveCart() {
    try {
        if (localStorage) {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        }
    } catch (e) {
        console.error('Error saving cart to localStorage:', e);
    }
}

/**
 * Loads the cart state from localStorage.
 */
function loadCart() {
    try {
        if (localStorage) {
            const storedCart = localStorage.getItem(CART_STORAGE_KEY);
            if (storedCart) {
                cart = JSON.parse(storedCart);
            }
        }
    } catch (e) {
        console.error('Error loading cart from localStorage:', e);
        cart = {}; // Reset cart if loading fails
    }
}

/**
 * Updates the cart count displayed in the header.
 */
function updateCartCount() {
    if (cartCountSpan) {
        const totalItems = Object.values(cart).reduce((sum, item) => sum + item.quantity, 0);
        cartCountSpan.textContent = totalItems;
        cartCountSpan.style.display = totalItems > 0 ? 'block' : 'none';
    }
}

/**
 * Renders the products in the product listing section based on filters and search.
 * @param {string} categoryFilter - The category to filter by ('all', 'eggs', 'meat', 'sets').
 * @param {string} searchQuery - The search term for product names.
 */
function renderProducts(categoryFilter = 'all', searchQuery = '') {
    if (!productListContainer) return;

    productListContainer.innerHTML = ''; // Clear existing products
    const lowerCaseSearchQuery = searchQuery.toLowerCase();

    const filteredProducts = productsData.filter(product => {
        const matchesCategory = categoryFilter === 'all' || product.category === categoryFilter;
        const matchesSearch = product.name.toLowerCase().includes(lowerCaseSearchQuery);
        return matchesCategory && matchesSearch;
    });

    if (filteredProducts.length === 0) {
        if (noProductsMessage) noProductsMessage.style.display = 'block';
    } else {
        if (noProductsMessage) noProductsMessage.style.display = 'none';
        filteredProducts.forEach(product => {
            const productCard = document.createElement('div');
            productCard.className = 'col';
            productCard.innerHTML = `
                <div class="card h-100 border-0 shadow-sm product-card">
                    <img src="${product.image}" class="card-img-top" alt="${product.name}">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark">${product.name}</h5>
                        <p class="card-text text-muted">${product.description}</p>
                        <p class="card-text price">${product.price.toLocaleString()}원</p>
                        <div class="d-grid mt-auto">
                            <button class="btn btn-primary add-to-cart-btn" data-product-id="${product.id}">
                                <i class="bi bi-cart-plus"></i> 장바구니에 담기
                            </button>
                        </div>
                    </div>
                </div>
            `;
            productListContainer.appendChild(productCard);
        });

        // Attach event listeners to new 'Add to Cart' buttons
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', (event) => {
                const productId = event.currentTarget.dataset.productId;
                addToCart(productId);
            });
        });
    }
}

/**
 * Adds a product to the cart or increments its quantity.
 * @param {string} productId - The ID of the product to add.
 */
function addToCart(productId) {
    const product = productsData.find(p => p.id === productId);
    if (product) {
        if (cart[productId]) {
            cart[productId].quantity++;
        } else {
            cart[productId] = { ...product, quantity: 1 };
        }
        saveCart();
        updateCartCount();
        renderCart();
        // Optionally show a small confirmation message
        if (cartIconBtn) {
            cartIconBtn.classList.add('btn-success');
            setTimeout(() => {
                cartIconBtn.classList.remove('btn-success');
            }, 1000);
        }
    }
}

/**
 * Removes a product from the cart.
 * @param {string} productId - The ID of the product to remove.
 */
function removeFromCart(productId) {
    if (cart[productId]) {
        delete cart[productId];
        saveCart();
        updateCartCount();
        renderCart();
    }
}

/**
 * Updates the quantity of a product in the cart.
 * @param {string} productId - The ID of the product.
 * @param {number} newQuantity - The new quantity.
 */
function updateQuantity(productId, newQuantity) {
    if (cart[productId]) {
        const quantity = parseInt(newQuantity, 10);
        if (quantity > 0) {
            cart[productId].quantity = quantity;
        } else {
            delete cart[productId]; // Remove if quantity is 0 or less
        }
        saveCart();
        updateCartCount();
        renderCart();
    }
}

/**
 * Renders the cart items in the cart modal.
 */
function renderCart() {
    if (!cartItemsContainer || !cartTotalPriceSpan || !emptyCartMessage) return;

    cartItemsContainer.innerHTML = '';
    let total = 0;

    const cartItemIds = Object.keys(cart);

    if (cartItemIds.length === 0) {
        emptyCartMessage.style.display = 'block';
        checkoutBtn.disabled = true;
    } else {
        emptyCartMessage.style.display = 'none';
        checkoutBtn.disabled = false;
        cartItemIds.forEach(productId => {
            const item = cart[productId];
            const itemSubtotal = item.price * item.quantity;
            total += itemSubtotal;

            const itemDiv = document.createElement('div');
            itemDiv.className = 'cart-item';
            itemDiv.innerHTML = `
                <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                <div class="cart-item-details">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="text-muted small mb-0">${item.price.toLocaleString()}원 / 개</p>
                </div>
                <div class="cart-item-actions">
                    <select class="form-select form-select-sm quantity-select" data-product-id="${item.id}">
                        ${Array.from({ length: 10 }, (_, i) => `<option value="${i + 1}" ${item.quantity === (i + 1) ? 'selected' : ''}>${i + 1}</option>`).join('')}
                    </select>
                    <button class="btn btn-danger btn-sm remove-from-cart-btn" data-product-id="${item.id}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="cart-item-subtotal">${itemSubtotal.toLocaleString()}원</div>
            `;
            cartItemsContainer.appendChild(itemDiv);
        });

        // Attach event listeners to quantity selects and remove buttons
        cartItemsContainer.querySelectorAll('.quantity-select').forEach(select => {
            select.addEventListener('change', (event) => {
                const productId = event.target.dataset.productId;
                updateQuantity(productId, event.target.value);
            });
        });
        cartItemsContainer.querySelectorAll('.remove-from-cart-btn').forEach(button => {
            button.addEventListener('click', (event) => {
                const productId = event.currentTarget.dataset.productId;
                removeFromCart(productId);
            });
        });
    }

    cartTotalPriceSpan.textContent = `${total.toLocaleString()}원`;
}

/**
 * Clears the cart after a successful order.
 */
function clearCart() {
    cart = {};
    saveCart();
    updateCartCount();
    renderCart();
}

/**
 * Handles the submission of the checkout form.
 * @param {Event} event - The form submission event.
 */
function handleCheckoutFormSubmit(event) {
    event.preventDefault();

    const form = event.target;
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    // Prepare cart data for hidden input
    const cartItemsForSubmission = Object.values(cart).map(item => ({
        id: item.id,
        name: item.name,
        price: item.price,
        quantity: item.quantity
    }));
    if (checkoutProductsHiddenInput) {
        checkoutProductsHiddenInput.value = JSON.stringify(cartItemsForSubmission);
    }

    // Simulate form submission (in a real scenario, this would be an AJAX call)
    const formData = new FormData(form);
    const orderDetails = {};
    for (const [key, value] of formData.entries()) {
        orderDetails[key] = value;
    }

    // Generate a unique order ID
    const orderId = generateUniqueId().substring(0, 8).toUpperCase();

    // Close checkout modal, show confirmation modal
    if (bsCheckoutModal) bsCheckoutModal.hide();
    if (orderIdSpan) orderIdSpan.textContent = orderId;
    if (bsOrderConfirmationModal) bsOrderConfirmationModal.show();

    // Clear cart after successful order
    clearCart();

    // Reset form validation state
    form.classList.remove('was-validated');
    form.reset();

    console.log('Order submitted:', orderDetails);
}

/**
 * Checks for cookie consent and displays the modal if not given.
 */
function checkCookieConsent() {
    if (!bsCookieConsentModal) return;
    try {
        if (localStorage) {
            const consent = localStorage.getItem('harim_cookie_consent');
            if (!consent) {
                bsCookieConsentModal.show();
            } else {
                // Apply consent settings if already given
                const consentData = JSON.parse(consent);
                if (cookieAnalyticsCheckbox) cookieAnalyticsCheckbox.checked = consentData.analytics;
                if (cookieMarketingCheckbox) cookieMarketingCheckbox.checked = consentData.marketing;
            }
        }
    } catch (e) {
        console.error('Error checking cookie consent:', e);
        bsCookieConsentModal.show(); // Show modal if localStorage fails
    }
}

/**
 * Handles cookie consent actions (accept, reject, save).
 * @param {string} choice - 'accept_all', 'reject', or 'save_selection'.
 */
function handleCookieConsent(choice) {
    let consentData = {
        mandatory: true,
        analytics: false,
        marketing: false,
        timestamp: new Date().toISOString()
    };

    if (choice === 'accept_all') {
        consentData.analytics = true;
        consentData.marketing = true;
    } else if (choice === 'save_selection') {
        if (cookieAnalyticsCheckbox) consentData.analytics = cookieAnalyticsCheckbox.checked;
        if (cookieMarketingCheckbox) consentData.marketing = cookieMarketingCheckbox.checked;
    } else if (choice === 'reject') {
        // Analytics and marketing remain false
    }

    try {
        if (localStorage) {
            localStorage.setItem('harim_cookie_consent', JSON.stringify(consentData));
        }
    } catch (e) {
        console.error('Error saving cookie consent:', e);
    }
    if (bsCookieConsentModal) bsCookieConsentModal.hide();
}

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Bootstrap components
    const collapseElements = document.querySelectorAll('.collapse');
    collapseElements.forEach(el => new bootstrap.Collapse(el, { toggle: false }));

    // Load cart and render products on page load
    loadCart();
    updateCartCount();
    renderProducts();
    checkCookieConsent();

    // Event listener for main search form in Hero section
    const heroSearchForm = document.getElementById('product-search-form');
    const heroSearchInput = document.getElementById('search-input');
    const categoryFilterList = document.getElementById('category-filter-list');
    const priceFilterList = document.getElementById('price-filter-list');

    if (heroSearchForm) {
        heroSearchForm.addEventListener('submit', (event) => {
            const query = heroSearchInput ? heroSearchInput.value : '';
            // For a single page, we'll just re-render products section
            // In a multi-page app, this would redirect to a search results page
            renderProducts('all', query);
            // Scroll to products section
            document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
            // Update product search input with hero search query
            if (productSearchInput) productSearchInput.value = query;
            // Reset filter buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            const allFilterBtn = document.querySelector('.filter-btn[data-filter="all"]');
            if (allFilterBtn) allFilterBtn.classList.add('active');
        });
    }

    if (categoryFilterList) {
        categoryFilterList.addEventListener('click', (event) => {
            if (event.target.classList.contains('filter-item')) {
                const filter = event.target.dataset.filter;
                // Apply filter to product section
                renderProducts(filter, productSearchInput ? productSearchInput.value : '');
                // Update active state for filter buttons in product section
                filterButtons.forEach(btn => btn.classList.remove('active'));
                const targetBtn = document.querySelector(`.filter-btn[data-filter="${filter}"]`);
                if (targetBtn) targetBtn.classList.add('active');
                document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Event listener for category cards
    if (categoryCards) {
        categoryCards.forEach(card => {
            card.addEventListener('click', (event) => {
                const filter = event.currentTarget.dataset.filter;
                renderProducts(filter, '');
                filterButtons.forEach(btn => btn.classList.remove('active'));
                const targetBtn = document.querySelector(`.filter-btn[data-filter="${filter}"]`);
                if (targetBtn) targetBtn.classList.add('active');
                if (productSearchInput) productSearchInput.value = '';
                document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
            });
        });
    }

    // Event listeners for product section filters and search
    if (productSearchBtn) {
        productSearchBtn.addEventListener('click', () => {
            const query = productSearchInput ? productSearchInput.value : '';
            const activeFilter = document.querySelector('.filter-btn.active')?.dataset.filter || 'all';
            renderProducts(activeFilter, query);
        });
    }

    if (productSearchInput) {
        productSearchInput.addEventListener('keypress', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                productSearchBtn.click();
            }
        });
    }

    if (filterButtons) {
        filterButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                event.currentTarget.classList.add('active');
                const filter = event.currentTarget.dataset.filter;
                const query = productSearchInput ? productSearchInput.value : '';
                renderProducts(filter, query);
            });
        });
    }

    // Cart modal interactions
    if (cartIconBtn) {
        cartIconBtn.addEventListener('click', () => {
            renderCart();
        });
    }

    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', () => {
            if (bsCartModal) bsCartModal.hide();
            if (bsCheckoutModal) bsCheckoutModal.show();
        });
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', handleCheckoutFormSubmit);
    }

    // Cookie Consent Modal Interactions
    if (acceptAllCookiesBtn) {
        acceptAllCookiesBtn.addEventListener('click', () => handleCookieConsent('accept_all'));
    }
    if (rejectCookiesBtn) {
        rejectCookiesBtn.addEventListener('click', () => handleCookieConsent('reject'));
    }
    if (customizeCookiesBtn) {
        customizeCookiesBtn.addEventListener('click', () => {
            if (cookieSettingsFooter) cookieSettingsFooter.classList.remove('d-none');
            if (acceptAllCookiesBtn) acceptAllCookiesBtn.classList.add('d-none');
            if (rejectCookiesBtn) rejectCookiesBtn.classList.add('d-none');
            if (customizeCookiesBtn) customizeCookiesBtn.classList.add('d-none');
        });
    }
    if (saveCookieSelectionBtn) {
        saveCookieSelectionBtn.addEventListener('click', () => handleCookieConsent('save_selection'));
    }

    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);

        // Clear validation on input change for better UX
        form.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', () => {
                if (input.checkValidity()) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            });
            input.addEventListener('blur', () => {
                if (input.value.trim() === '') {
                    input.classList.remove('is-valid', 'is-invalid');
                }
            });
        });
    });
});
