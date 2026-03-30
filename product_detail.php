<?php 
require_once 'includes/functions.php';
include 'includes/header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = get_product_by_id($product_id);

if (!$product) {
    echo "<div class='container' style='padding:12rem 0; text-align:center;'><h2>Product Not Found</h2><a href='products.php' class='btn-icon' style='width:auto; margin: 2rem auto; display:inline-flex; padding: 1rem 3rem; background: var(--primary); color:white;'>Back to Collections</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container animate-fade" style="padding-top: 6rem; padding-bottom: 8rem;">
    <div class="row g-5">
        <div class="col-lg-7">
            <div style="position: relative; border-radius: 2rem; overflow: hidden; height: auto; aspect-ratio: 1/1; box-shadow: var(--shadow-lg);">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
            <?php if ($product['badge']): ?>
                <div class="product-tag" style="top: 2rem; left: 2rem; font-size: 1rem;"><?php echo $product['badge']; ?></div>
            <?php endif; ?>
        </div>

        <div class="col-lg-5 mt-5 mt-lg-0">
            <div style="display: flex; flex-direction: column; justify-content: center; height: 100%;">
                <div class="p-cat" style="font-size: 1rem; margin-bottom: 1rem;"><?php echo $product['category']; ?></div>
            <h1 style="font-size: 3.5rem; font-weight: 900; margin-bottom: 1.5rem; line-height: 1.1;"><?php echo $product['name']; ?></h1>
            
            <div class="p-price-row" style="margin-bottom: 2rem;">
                <span class="p-price" style="font-size: 2.5rem;">$<?php echo number_format($product['price'], 2); ?></span>
                <?php if ($product['old_price']): ?>
                    <span class="p-old-price" style="font-size: 1.5rem;">$<?php echo number_format($product['old_price'], 2); ?></span>
                <?php endif; ?>
                <div class="rating interactive" style="font-size: 1.5rem; margin-left: auto;" data-pid="<?php echo $product['id']; ?>">
                    <script>document.write(renderStars(<?php echo $product['id']; ?>))</script>
                </div>
            </div>

            <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 3rem; line-height: 1.8;">
                <?php echo $product['description']; ?>
            </p>

            <div class="stack-on-mobile" style="gap: 1.5rem; margin-bottom: 4rem;">
                <form method="POST" action="cart_action.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" name="add_to_cart" class="btn-icon" style="width: 100%; height: 64px; background: var(--primary); color: white; font-size: 1.1rem;">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
                
                <form method="POST" action="wishlist_action.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" name="toggle_wishlist" class="btn-icon" style="width: 100%; height: 64px; border: 1px solid var(--border); font-size: 1.1rem;">
                        <i class="fa-regular fa-heart"></i> Add to Wishlist
                    </button>
                </form>
            </div>

            <div class="row g-4" style="padding-top: 2rem; border-top: 1px solid var(--border);">
                <div class="col-sm-6">
                    <div style="display: flex; gap: 1rem; align-items: center;">
                    <i class="fa-solid fa-truck-fast" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <div>
                        <div style="font-weight: 800; font-size: 0.9rem;">Global Expedited</div>
                        <div style="font-size: 0.8rem; color: var(--text-light);">Free on all masters</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div style="display: flex; gap: 1rem; align-items: center;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <div>
                        <div style="font-weight: 800; font-size: 0.9rem;">2Y Collective Warranty</div>
                        <div style="font-size: 0.8rem; color: var(--text-light);">Direct swap protection</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    <div style="margin-top: 8rem;">
        <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 3rem;">You may also like</h2>
        <div class="row g-4">
            <?php 
            $all = get_products();
            $recs = array_filter($all, function($p) use ($product) {
                return $p['category'] === $product['category'] && $p['id'] !== $product['id'];
            });
            if (empty($recs)) $recs = array_slice($all, 0, 4);
            else $recs = array_slice($recs, 0, 4);
            
            foreach ($recs as $product): 
                echo '<div class="col-6 col-md-4 col-lg-3">';
                include 'includes/product_card.php';
                echo '</div>';
            endforeach; 
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
