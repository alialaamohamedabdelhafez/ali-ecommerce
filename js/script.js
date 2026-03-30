/**
 * PremiumShop Overhaul UI Logic
 */

// 1. Foolproof Loader Removal (Self-executing for highest priority)
(function() {
    const removeLoader = () => {
        const loaderEl = document.getElementById('loader');
        if (loaderEl) {
            loaderEl.style.opacity = '0';
            loaderEl.style.pointerEvents = 'none'; // Prevent interaction blocking during fade
            setTimeout(() => {
                loaderEl.style.display = 'none';
                loaderEl.style.visibility = 'hidden';
            }, 500);
        }
    };

    // Try multiple triggers to ensure removal
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        removeLoader();
    } else {
        window.addEventListener('load', removeLoader);
        document.addEventListener('DOMContentLoaded', removeLoader);
        // Absolute safety timeout - show content no matter what
        setTimeout(removeLoader, 1500);
    }
})();


const init = () => {
    // 2. Dark Mode 2.0
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    if (themeToggle) {
        const icon = themeToggle.querySelector('i');
        const updateIcon = (isDark) => {
            if (icon) icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        };

        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            updateIcon(true);
        }

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateIcon(isDark);
            showToast(isDark ? 'Dark mode enabled' : 'Light mode enabled', 'fa-circle-half-stroke');
        });
    }

    // 3. Toasts Logic
    window.showToast = (message, iconClass = 'fa-circle-check') => {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `<i class="fa-solid ${iconClass}"></i> <span>${message}</span>`;
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.4s ease forwards';
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    };

    // 4. Scroll to Top
    const scrollTop = document.getElementById('scroll-top');
    if (scrollTop) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) scrollTop.classList.add('visible');
            else scrollTop.classList.remove('visible');
        });

        scrollTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 5. Cart Auto-update Price (Real AJAX)
    const qtyInputs = document.querySelectorAll('.cart-qty-input');
    qtyInputs.forEach(input => {
        input.oninput = (e) => {
            const qty = e.target.value;
            if (qty < 1) return;
            
            const formData = new FormData();
            formData.append('update_cart', '1');
            formData.append('ajax', '1');
            // Extract product ID from the name attribute: qty[123] -> 123
            const match = e.target.name.match(/qty\[(\d+)\]/);
            if (!match) return;
            const productId = match[1];
            formData.append(`qty[${productId}]`, qty);

            fetch('cart_action.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const subtotalEl = document.getElementById('cart-subtotal');
                    const discountEl = document.getElementById('cart-discount');
                    const badgeEl = document.getElementById('cart-badge-count');
                    
                    if (subtotalEl) subtotalEl.innerText = `$${data.total}`;
                    if (discountEl) discountEl.innerText = `-$${data.discount}`;
                    if (badgeEl) badgeEl.innerText = data.item_count;
                    
                    showToast('Collective updated.', 'fa-arrows-rotate');
                }
            })
            .catch(err => console.error('Error updating cart:', err));
        };
    });

    // 6. Checkout Logic
    window.selectPayment = (method, element) => {
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
        if (element) element.classList.add('active');
        
        const cardDetails = document.getElementById('card-details');
        if (cardDetails) {
            cardDetails.style.display = method === 'card' ? 'block' : 'none';
        }
        showToast(`Switched to ${method === 'card' ? 'Credit Card' : 'PayPal'}`, 'fa-wallet');
    };

    const checkoutForm = document.getElementById('checkout-form');
    const completeBtn = document.getElementById('complete-purchase');

    if (checkoutForm && completeBtn) {
        const validateForm = () => {
            const isValid = checkoutForm.checkValidity();
            completeBtn.style.opacity = isValid ? '1' : '0.5';
            completeBtn.style.cursor = isValid ? 'pointer' : 'not-allowed';
            return isValid;
        };

        checkoutForm.addEventListener('input', validateForm);
        validateForm(); // Initial check

        completeBtn.addEventListener('click', () => {
            if (!validateForm()) {
                showToast('Please complete all required fields.', 'fa-circle-exclamation');
                return;
            }

            const formData = new FormData(checkoutForm);
            // Add payment method from selected active state
            const activePayment = document.querySelector('.payment-method.active span').innerText.toLowerCase().includes('paypal') ? 'paypal' : 'card';
            formData.append('payment_method', activePayment);

            completeBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing Securely...';
            completeBtn.disabled = true;

            fetch('ajax/process_order.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Purchase completed!', 'fa-bag-shopping');
                    setTimeout(() => {
                        window.location.href = `order_success.php?id=${data.order_id}`;
                    }, 1500);
                } else {
                    showToast(data.message || 'Error processing order.', 'fa-circle-xmark');
                    completeBtn.innerHTML = 'Complete Purchase';
                    completeBtn.disabled = false;
                }
            })
            .catch(err => {
                console.error('Checkout Error:', err);
                showToast('A network error occurred.', 'fa-circle-exclamation');
                completeBtn.innerHTML = 'Complete Purchase';
                completeBtn.disabled = false;
            });
        });
    }

    // 7. Mobile Nav Toggle (Handled by Bootstrap 5)

    // 8. Smart Search Logic
    const searchInput = document.getElementById('smart-search');
    const searchResults = document.getElementById('search-results');
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            if (!query) {
                searchResults.style.display = 'none';
                return;
            }
            const filtered = (window.allProducts || []).filter(p => 
                p.name.toLowerCase().includes(query) || p.category.toLowerCase().includes(query)
            );
            if (filtered.length > 0) {
                searchResults.innerHTML = filtered.map(p => `
                    <a href="product_detail.php?id=${p.id}" class="search-item">
                        <img src="${p.image}" alt="${p.name}">
                        <div>
                            <div style="font-weight:700;">${p.name}</div>
                            <div style="font-size:0.8rem; color:var(--text-light);">$${p.price}</div>
                        </div>
                    </a>
                `).join('');
                searchResults.style.display = 'block';
            } else {
                searchResults.innerHTML = '<div style="padding:1rem; text-align:center;">No drops found.</div>';
                searchResults.style.display = 'block';
            }
        });
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    }

    // 9. Flash Sale Timer
    const timerDisplay = document.getElementById('timer-display');
    const timerBanner = document.getElementById('flash-sale-banner');
    if (timerDisplay && timerBanner) {
        timerBanner.style.display = 'block';
        let timeLeft = 3600 * 2.5; // 2.5 hours
        const updateTimer = () => {
            const h = Math.floor(timeLeft / 3600);
            const m = Math.floor((timeLeft % 3600) / 60);
            const s = timeLeft % 60;
            timerDisplay.innerText = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            if (timeLeft > 0) timeLeft--;
            else timerBanner.style.display = 'none';
        };
        setInterval(updateTimer, 1000);
        updateTimer();
    }

    // 10. Quick View Logic
    window.openQuickView = (productId) => {
        const product = (window.allProducts || []).find(p => p.id == productId);
        if (!product) return;
        const modal = document.getElementById('quick-view-modal');
        const body = document.getElementById('modal-body');
        body.innerHTML = `
            <div style="padding:2.5rem; display:flex; align-items:center; justify-content:center; background:var(--bg-main);">
                <img src="${product.image}" style="width:100%; border-radius:16px; object-fit:contain; max-height:450px; shadow: var(--shadow-md);">
            </div>
            <div style="padding:3.5rem;">
                <div class="p-cat">${product.category}</div>
                <h2 style="font-size:2.5rem; margin:1rem 0;">${product.name}</h2>
                <div class="rating">${renderStars(productId)}</div>
                <p style="color:var(--text-light); margin-bottom:2rem; line-height:1.6;">${product.description}</p>
                <div class="p-price-row" style="margin-bottom:2rem;">
                    <span class="p-price" style="font-size:2rem;">$${product.price}</span>
                    ${product.old_price ? `<span class="p-old-price">$${product.old_price}</span>` : ''}
                </div>
                <form method="POST" action="cart_action.php">
                    <input type="hidden" name="product_id" value="${product.id}">
                    <button type="submit" name="add_to_cart" class="btn-icon" style="width:100%; background:var(--primary); color:white; padding:1.25rem;">
                        <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                    </button>
                </form>
            </div>
        `;
        modal.style.display = 'flex';
    };

    const closeModal = document.getElementById('close-modal');
    if (closeModal) {
        closeModal.onclick = () => document.getElementById('quick-view-modal').style.display = 'none';
    }
    window.onclick = (e) => {
        if (e.target.id === 'quick-view-modal') e.target.style.display = 'none';
    };

    // 12. Promo & Bundle Logic (Server-side sync)
    const applyPromo = document.getElementById('apply-promo-btn');
    const promoInput = document.getElementById('promo-code-input');
    if (applyPromo && promoInput) {
        applyPromo.onclick = () => {
            const code = promoInput.value.trim().toUpperCase();
            if (code === 'SALE50') {
                const formData = new FormData();
                formData.append('apply_promo', '1');
                formData.append('promo_code', code);
                
                fetch('cart_action.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        localStorage.setItem('active_promo', 'SALE50');
                        showToast('Promo applied! 50% discount active.', 'fa-tags');
                        setTimeout(() => location.reload(), 800);
                    } else {
                        showToast(res.message || 'Error applying promo.', 'fa-circle-xmark');
                    }
                });
            } else {
                showToast('Invalid code.', 'fa-circle-xmark');
            }
        };
    }

    // Form Auto-save
    const checkoutInputs = document.querySelectorAll('#checkout-form input');
    if (checkoutInputs.length > 0) {
        checkoutInputs.forEach(input => {
            const savedValue = localStorage.getItem(`form_${input.name}`);
            if (savedValue) input.value = savedValue;
            input.oninput = () => localStorage.setItem(`form_${input.name}`, input.value);
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

/**
 * Fade Out Animation for JS
 */
const fadeStyle = document.createElement('style');
fadeStyle.innerHTML = `@keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: translateX(20px); } }`;
document.head.appendChild(fadeStyle);
