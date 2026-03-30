<?php
require_once 'includes/functions.php';
include 'includes/header.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = get_order_by_id($order_id);

if (!$order) {
    echo '<section class="container" style="padding-top: 10rem; text-align: center;">
            <h2>Order Not Found</h2>
            <p>Invalid order reference. Please contact support.</p>
            <a href="index.php" class="btn-icon" style="display:inline-block; width:auto; margin-top:2rem;">Return Home</a>
          </section>';
    include 'includes/footer.php';
    exit;
}
?>

<section class="container animate-fade" style="padding-top: 6rem; padding-bottom: 8rem; max-width: 800px;">
    <div style="text-align: center; margin-bottom: 4rem;">
        <div style="width: 80px; height: 80px; background: rgba(16, 185, 129, 0.1); color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 2rem;">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 style="font-size: 3rem; font-weight: 900; margin-bottom: 1rem;">Protocol Complete</h1>
        <p style="font-size: 1.1rem; color: var(--text-light);">Thank you for your acquisition. Your order has been registered in the collective.</p>
    </div>

    <!-- Order Card -->
    <div class="bg-card p-5 rounded-4 border shadow-lg">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
            <div>
                <div style="font-size: 0.8rem; font-weight: 800; color: var(--primary);">ORDER NUMBER</div>
                <div style="font-size: 1.5rem; font-weight: 900;">#PS-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 0.8rem; font-weight: 800; color: var(--text-light);">DATE</div>
                <div style="font-weight: 700;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
            </div>
        </div>

        <div style="margin-bottom: 3rem;">
            <h4 style="font-weight: 800; margin-bottom: 1.5rem;">Acquisition Details</h4>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($order['items'] as $item): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 600;"><?php echo $item['product_name']; ?> <small style="color:var(--text-light);">x<?php echo $item['quantity']; ?></small></span>
                        <span style="font-weight: 700;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="background: var(--bg-main); padding: 2rem; border-radius: 16px; margin-bottom: 3rem;">
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-light);">Subtotal</span>
                    <span>$<?php echo number_format($order['subtotal'], 2); ?></span>
                </div>
                <?php if ($order['discount'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; color: #10b981;">
                        <span>Discount Applied</span>
                        <span>-$<?php echo number_format($order['discount'], 2); ?></span>
                    </div>
                <?php endif; ?>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-light);">Protocol Tax (8%)</span>
                    <span>$<?php echo number_format($order['tax'], 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--border); margin-top: 1rem; padding-top: 1rem; font-size: 1.5rem; font-weight: 900;">
                    <span>Total Acquisition</span>
                    <span style="color: var(--primary);">$<?php echo number_format($order['total'], 2); ?></span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h5 style="font-weight: 800; margin-bottom: 1rem;"><i class="fa-solid fa-truck-fast"></i> Shipping To</h5>
                <p style="color: var(--text-light); line-height: 1.5; font-size: 0.9rem;">
                    <strong><?php echo $order['name']; ?></strong><br>
                    <?php echo $order['address']; ?><br>
                    <?php echo $order['city']; ?><br>
                    <?php echo $order['phone']; ?>
                </p>
            </div>
            <div class="col-md-6">
                <h5 style="font-weight: 800; margin-bottom: 1rem;"><i class="fa-solid fa-wallet"></i> Payment</h5>
                <p style="color: var(--text-light); line-height: 1.5; font-size: 0.9rem;">
                    Method: <strong><?php echo ucfirst($order['payment_method']); ?></strong><br>
                    Status: <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 0.75rem;">CONFIRMED</span>
                </p>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 4rem; display: flex; gap: 1rem; justify-content: center;">
        <a href="products.php" class="btn-icon" style="background: var(--bg-card); border: 1px solid var(--border); width: auto; padding: 1rem 2rem;">Continue Exploring</a>
        <a href="index.php" class="btn-icon" style="background: var(--primary); color: white; width: auto; padding: 1rem 2rem;">Return to Main Protocol</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
