<?php 
$in_wishlist = in_array($product['id'], $_SESSION['wishlist']);
$wishlist_icon = $in_wishlist ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
?>
<div class="product-card animate-fade">
    <div class="product-image-wrap">
        <?php if ($product['badge']): ?>
            <div class="product-tag"><?php echo $product['badge']; ?></div>
        <?php endif; ?>
        
        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image" loading="lazy">
        
        <div class="card-actions">
            <!-- Wishlist Button Form -->
            <form method="POST" action="wishlist_action.php" style="flex:1">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="toggle_wishlist" class="btn-icon" title="Add to Wishlist">
                    <i class="<?php echo $wishlist_icon; ?>" style="<?php echo $in_wishlist ? 'color: #ef4444;' : ''; ?>"></i>
                </button>
            </form>
            
            <!-- Quick View Button -->
            <button type="button" class="btn-icon" title="Quick View" onclick="openQuickView(<?php echo $product['id']; ?>)">
                <i class="fa-solid fa-eye"></i>
            </button>

            <!-- Add to Cart Form -->
            <form method="POST" action="cart_action.php" style="flex:1">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="add_to_cart" class="btn-icon" title="Add to Cart">
                    <i class="fa-solid fa-cart-plus"></i> Buy
                </button>
            </form>
        </div>
    </div>
    
    <div class="product-info">
        <div class="p-cat"><?php echo $product['category']; ?></div>
        <div class="rating" data-pid="<?php echo $product['id']; ?>">
            <script>document.write(renderStars(<?php echo $product['id']; ?>))</script>
        </div>
        <a href="product_detail.php?id=<?php echo $product['id']; ?>">
            <h3 class="p-name"><?php echo $product['name']; ?></h3>
        </a>
        <div class="p-price-row">
            <span class="p-price">$<?php echo number_format($product['price'], 2); ?></span>
            <?php if ($product['old_price']): ?>
                <span class="p-old-price">$<?php echo number_format($product['old_price'], 2); ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
