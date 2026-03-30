<?php 
require_once 'includes/functions.php';
include 'includes/header.php';

$checkout_mode = isset($_GET['checkout']) && !empty($_SESSION['cart']);

$all_products = get_products();
$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    $product = null;
    foreach ($all_products as $p) { if ($p['id'] == $id) { $product = $p; break; } }
    if ($product) {
        $q = is_array($qty) ? (int)array_sum($qty) : (int)$qty;
        $total += $product['price'] * $q;
    }
}

$discount = 0;
if (isset($_SESSION['applied_promo'])) {
    $discount = $total * $_SESSION['applied_promo']['discount'];
}

$tax = ($total - $discount) * 0.08;
$final_total = $total - $discount + $tax;

$user = $_SESSION['user_info'];
?>

<section class="container animate-fade" style="padding-top: 4rem; padding-bottom: 8rem;">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 3rem;">
        <h2 style="font-size: 2.5rem; font-weight: 900;"><?php echo $checkout_mode ? 'Secure Checkout' : 'Your Shopping Collective'; ?></h2>
        <?php if ($checkout_mode): ?>
            <a href="cart.php" style="font-weight: 700; color: var(--text-light); transition: var(--transition);" class="hover-primary">
                <i class="fa-solid fa-arrow-left"></i> Return to Cart
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
        <div style="text-align: center; padding: 6rem 0; background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border);">
            <i class="fa-solid fa-basket-shopping" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1.5rem;"></i>
            <h3>Your cart is currently empty</h3>
            <p style="margin-bottom: 2rem;">Discover curated tech to fill it up.</p>
            <a href="products.php" class="btn-icon" style="display:inline-flex; width:auto; padding: 1rem 3rem; background: var(--primary); color: white;">Start Exploring</a>
        </div>
    <?php elseif (!$checkout_mode): ?>
        <!-- Standard Cart View -->
        <form action="cart_action.php" method="POST">
            <div class="row g-4">
                <div class="col-lg-8">
                    <?php foreach ($_SESSION['cart'] as $id => $qty): 
                        $product = get_product_by_id($id);
                        if (!$product) continue;
                        $q = is_array($qty) ? (int)array_sum($qty) : (int)$qty;
                    ?>
                        <div class="cart-item d-flex flex-column flex-md-row gap-3 align-items-center bg-card p-4 rounded-4 border shadow-sm mb-3">
                            <img src="<?php echo $product['image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 12px;" loading="lazy">
                            <div class="flex-grow-1 text-center text-md-start">
                                <div style="font-size: 0.8rem; color: var(--text-light); font-weight: 600;"><?php echo $product['category']; ?></div>
                                <h4 style="font-size: 1.25rem; font-weight: 800;"><?php echo $product['name']; ?></h4>
                                <div style="color: var(--primary); font-weight: 700; font-size: 1.1rem;">$<?php echo number_format($product['price'], 2); ?></div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $q; ?>" min="1" class="cart-qty-input" 
                                       style="width: 70px; padding: 0.75rem; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-main); color: var(--text-main); font-weight: 700;">
                                <a href="cart_action.php?remove=<?php echo $id; ?>" style="color: #ef4444; font-size: 1.25rem;"><i class="fa-solid fa-trash-can"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" name="update_cart" class="btn-icon" style="width:fit-content; border: 1px solid var(--border);">Update Collective</button>
                </div>

                <aside class="col-lg-4">
                    <div class="bg-card p-4 rounded-4 border shadow-md h-fit">
                    <h3 style="margin-bottom: 2rem; font-weight: 800;">Order Summary</h3>
                    <div style="display:flex; justify-content:space-between; margin-bottom:1rem;">
                        <span>Subtotal</span>
                        <span id="cart-subtotal" style="font-weight:700;">$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                        <div style="display:flex; justify-content:space-between; margin-bottom:1rem; color:#10b981;">
                            <span>Discount</span>
                            <span id="cart-discount" style="font-weight:700;">-$<?php echo number_format($discount, 2); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Promo Code -->
                    <div class="promo-wrap">
                        <div style="font-size: 0.8rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--primary);">HAVE A CODE?</div>
                        
                        <?php if (isset($_SESSION['applied_promo'])): ?>
                            <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 0.75rem; border-radius: 8px; font-weight: 700; font-size: 0.85rem; margin-bottom: 1rem; border: 1px dashed #10b981; display:flex; justify-content:space-between; align-items:center;">
                                <span><i class="fa-solid fa-tag"></i> PROMO: <?php echo $_SESSION['applied_promo']['code']; ?> (-<?php echo $_SESSION['applied_promo']['discount']*100; ?>%)</span>
                                <a href="cart_action.php?remove_promo=1" style="color:#ef4444;"><i class="fa-solid fa-circle-xmark"></i></a>
                            </div>
                        <?php endif; ?>

                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" id="promo-code-input" placeholder="e.g. SALE50" 
                                   style="flex: 1; padding: 0.75rem; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-main); color: var(--text-main);">
                            <button type="button" id="apply-promo-btn" class="btn-icon" style="background: var(--text-main); color: var(--bg-main); padding: 0.5rem 1rem; border-radius: 8px;">Apply</button>
                        </div>
                    </div>

                    <!-- Bundle Offer Notice -->
                    <div id="bundle-offer-notice" style="margin-top: 1.5rem; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: 12px; border: 1px solid #10b981; display: none;">
                        <div style="color: #10b981; font-weight: 800; font-size: 0.8rem;">
                            <i class="fa-solid fa-gift"></i> BUNDLE APPLIED: Buy 2 Get 1 Free!
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; margin-top:1.5rem; font-size:1.5rem; font-weight:900;">
                        <span>Total</span>
                        <span id="cart-final-total" style="color:var(--primary);">$<?php echo number_format($final_total, 2); ?></span>
                    </div>

                    <button type="button" class="btn-icon" style="width:100%; margin-top:1.5rem; background:var(--primary); color:white; padding:1.25rem;"
                            onclick="location.href='cart.php?checkout=1'">
                        Proceed to Protocol
                    </button>
                </aside>
            </div>
        </form>
    <?php else: ?>
        <!-- Checkout View -->
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Billing Info -->
                <div class="checkout-section">
                    <h3 class="checkout-title"><i class="fa-solid fa-address-card" style="color:var(--primary);"></i> Billing Information</h3>
                    <form id="checkout-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-input" placeholder="Enter full name" required value="<?php echo $user['name']; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-input" placeholder="name@example.com" required value="<?php echo $user['email']; ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-input" placeholder="+1 (555) 000-0000" required value="<?php echo $user['phone']; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-input" placeholder="New York" required value="<?php echo $user['city']; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Shipping Address</label>
                            <input type="text" name="address" class="form-input" placeholder="123 tech Street" required value="<?php echo $user['address']; ?>">
                        </div>
                        </div>
                        <!-- Form continues through payment sections -->
                </div>

                <!-- Payment Method -->
                <div class="checkout-section">
                    <h3 class="checkout-title"><i class="fa-solid fa-credit-card" style="color:var(--primary);"></i> Payment Method</h3>
                        <div class="payment-methods">
                            <div class="payment-method active" data-method="card" onclick="selectPayment('card', this)">
                                <i class="fa-solid fa-credit-card"></i>
                                <span style="font-weight: 800;">Credit/Debit Card</span>
                            </div>
                            <div class="payment-method" data-method="paypal" onclick="selectPayment('paypal', this)">
                                <i class="fa-brands fa-paypal"></i>
                                <span style="font-weight: 800;">PayPal</span>
                            </div>
                        </div>

                        <script>
                        function selectPayment(method, element) {
                            document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('active'));
                            element.classList.add('active');
                        }
                        </script>

                    <div id="card-details" style="margin-top: 2rem;">
                        <div class="form-group">
                            <label class="form-label">Card Number</label>
                            <input type="text" class="form-input" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Expiry Date</label>
                                <input type="text" class="form-input" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label class="form-label">CVC</label>
                                <input type="text" class="form-input" placeholder="000" maxlength="3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Order Summary -->
            <aside class="col-lg-4">
                <div class="sticky-top" style="top: 100px;">
                    <div class="bg-card p-4 rounded-4 border shadow-md h-fit">
                    <h3 style="margin-bottom: 2rem; font-weight: 800;">Order Summary</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; max-height: 200px; overflow-y: auto; padding-right: 0.5rem; scrollbar-width: thin;">
                        <?php foreach ($_SESSION['cart'] as $id => $qty): 
                            $product = get_product_by_id($id);
                            if ($product):
                                $q = is_array($qty) ? (int)array_sum($qty) : (int)$qty;
                        ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem;">
                                <span style="font-weight: 600;"><?php echo $product['name']; ?> <small style="color:var(--text-light);">x<?php echo $q; ?></small></span>
                                <span>$<?php echo number_format($product['price'] * $q, 2); ?></span>
                            </div>
                        <?php endif; endforeach; ?>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                        <div style="display:flex; justify-content:space-between;">
                            <span>Subtotal</span>
                            <span style="font-weight:700;">$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                            <div style="display:flex; justify-content:space-between; color:#10b981;">
                                <span>Discount</span>
                                <span style="font-weight:700;">-$<?php echo number_format($discount, 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div style="display:flex; justify-content:space-between;">
                            <span>Tax (8%)</span>
                            <span style="font-weight:700;">$<?php echo number_format($tax, 2); ?></span>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span>Shipping</span>
                            <span style="font-weight:800; color:#10b981;">FREE</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-top:1.5rem; font-size:1.5rem; font-weight:900;">
                            <span>Total</span>
                            <span id="checkout-final-total" style="color:var(--primary);">$<?php echo number_format($final_total, 2); ?></span>
                        </div>
                    </div>

                    <script>
                        // Sync totals with Promo and Bundle Logic
                        document.addEventListener('DOMContentLoaded', () => {
                            const subtotal = <?php echo $total; ?>;
                            const taxRate = 0.08;
                            let discount = <?php echo $discount; ?>;
                            let activePromo = localStorage.getItem('active_promo');
                            
                            // 1. Bundle Logic: Buy 2 Get 1 Free
                            let cartItems = <?php echo json_encode($_SESSION['cart']); ?>;
                            let bundleDiscount = 0;
                            let hasBundle = false;
                            
                            Object.keys(cartItems).forEach(id => {
                                let qty = cartItems[id];
                                if (qty >= 3) {
                                    const product = window.allProducts.find(p => p.id == id);
                                    if (product) {
                                        const freeCount = Math.floor(qty / 3);
                                        bundleDiscount += product.price * freeCount;
                                        hasBundle = true;
                                    }
                                }
                            });

                            if (hasBundle) {
                                const notice = document.getElementById('bundle-offer-notice');
                                if (notice) notice.style.display = 'block';
                            }

                            // 2. Promo Logic: SALE50
                            if (activePromo === 'SALE50') {
                                discount += (subtotal - bundleDiscount) * 0.5;
                            }

                            const finalTotal = (subtotal - bundleDiscount - discount) * (1 + taxRate);
                            
                            const finalTotalEl = document.getElementById('cart-final-total') || document.getElementById('checkout-final-total');
                            if (finalTotalEl) {
                                finalTotalEl.innerText = '$' + finalTotal.toFixed(2);
                            }
                        });
                    </script>

                    <div style="margin-top: 2rem;">
                        <button type="button" id="complete-purchase" class="btn-icon" style="width:100%; background:var(--primary); color:white; padding:1.5rem; font-size:1.1rem;">
                            <strong>Pay Now</strong>
                        </button>

                        <script>
                        // Fallback toast if main.js showToast not loaded
                        window.showToast = window.showToast || function(message, type = 'info', duration = 4000) {
                            const toast = document.createElement('div');
                            toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;padding:1rem 1.5rem;border-radius:8px;color:white;font-family:sans-serif;max-width:350px;box-shadow:0 4px 12px rgba(0,0,0,0.15);transform:translateX(400px);transition:all .3s ease;';
                            toast.style.background = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6';
                            toast.innerHTML = message + '<button onclick="this.parentElement.remove()" style="margin-left:1rem;background:none;border:none;color:white;font-size:1.2rem;cursor:pointer;">×</button>';
                            document.body.appendChild(toast);
                            setTimeout(() => toast.style.transform = 'translateX(0)', 100);
                            setTimeout(() => {
                                toast.style.transform = 'translateX(400px)';
                                setTimeout(() => toast.remove(), 300);
                            }, duration);
                        };

                        document.addEventListener('DOMContentLoaded', function() {
                            const payBtn = document.getElementById('complete-purchase');
                            const form = document.getElementById('checkout-form');
                            
                            if (payBtn && form) {
                                console.log('Pay Now handler attached');
                                payBtn.addEventListener('click', async function(e) {
                                    e.preventDefault();
                                    console.log('Pay Now clicked');
                                    
                                    if (!form.checkValidity()) {
                                        form.classList.add('was-validated');
                                        showToast('Please fill all fields marked required (name, email, phone, etc.)', 'error');
                                        return;
                                    }
                                    
                                    const originalText = payBtn.innerHTML;
                                    payBtn.disabled = true;
                                    payBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i><span>Processing Secure Payment...</span>';
                                    
                                    const formData = new FormData(form);
                                    const data = Object.fromEntries(formData);
                                    data.payment_method = document.querySelector('.payment-method.active')?.dataset.method || 'card';
                                    
                                    console.log('Sending data:', data);
                                    
                                    try {
                                        const response = await fetch('ajax/pay_now.php', {
                                            method: 'POST',
                                            headers: {'X-Requested-With': 'XMLHttpRequest'},
                                            body: new URLSearchParams(data)
                                        });
                                        
                                        const result = await response.json();
                                        console.log('Server response:', result);
                                        
                                        if (result.success) {
                                            showToast(result.message, 'success');
                                            setTimeout(() => {
                                                window.location.href = result.redirect;
                                            }, 1500);
                                        } else {
                                            showToast(result.message || 'Order processing failed. Please try again.', 'error');
                                        }
                                    } catch (error) {
                                        console.error('Pay Now error:', error);
                                        showToast('Connection error. Please refresh and try again.', 'error');
                                    } finally {
                                        payBtn.disabled = false;
                                        payBtn.innerHTML = originalText;
                                    }
                                });
                            } else {
                                console.error('Pay form elements missing');
                            }
                        });
                        </script>
                    </div>

                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const payBtn = document.getElementById('complete-purchase');
                        const form = document.getElementById('checkout-form');
                        
                        if (payBtn && form) {
                            payBtn.addEventListener('click', async function(e) {
                                e.preventDefault();
                                
                                // Validate form
                                if (!form.checkValidity()) {
                                    form.classList.add('was-validated');
                                    showToast('Please fill in all required fields.', 'error');
                                    return;
                                }
                                
                                // Show loading
                                const originalText = payBtn.innerHTML;
                                payBtn.disabled = true;
                                payBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Processing...';
                                
                                // Gather form data
                                const formData = new FormData(form);
                                const data = Object.fromEntries(formData);
                                data.payment_method = document.querySelector('.payment-method.active')?.dataset.method || 'card';
                                
                                try {
                                    const response = await fetch('ajax/pay_now.php', {
                                        method: 'POST',
                                        headers: {
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        body: new URLSearchParams(data)
                                    });
                                    
                                    const result = await response.json();
                                    
                                    if (result.success) {
                                        showToast(result.message, 'success');
                                        // Redirect to success page
                                        window.location.href = result.redirect;
                                    } else {
                                        showToast(result.message || 'Payment failed. Please try again.', 'error');
                                    }
                                } catch (error) {
                                    console.error('Pay Now error:', error);
                                    showToast('Network error. Please check your connection and try again.', 'error');
                                } finally {
                                    // Reset button
                                    payBtn.disabled = false;
                                    payBtn.innerHTML = originalText;
                                }
                            });
                        }
                    });
                    </script>
                    </form>

                    <div class="trust-badges">
                        <div class="trust-item"><i class="fa-solid fa-shield-halved"></i> <span>Secure</span></div>
                        <div class="trust-item"><i class="fa-solid fa-lock"></i> <span>SSL</span></div>
                        <div class="trust-item"><i class="fa-solid fa-check-double"></i> <span>Verified</span></div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.75rem; color: var(--text-light);">
                        <i class="fa-brands fa-cc-visa"></i> &nbsp; <i class="fa-brands fa-cc-mastercard"></i> &nbsp; <i class="fa-brands fa-cc-paypal"></i> &nbsp; <i class="fa-brands fa-cc-apple-pay"></i>
                    </div>
                    </div>
                </div>
            </aside>
        </div>
    <?php endif; ?>
    <script>
        console.log('Checkout View Loaded. Status:', <?php echo json_encode($checkout_mode); ?>);
        if (document.getElementById('complete-purchase')) {
            console.log('Complete Purchase button found in DOM.');
        } else {
            console.warn('Complete Purchase button NOT found in DOM.');
        }
    </script>
</section>

<?php include 'includes/footer.php'; ?>
