<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<section class="hero animate-fade">
    <div class="container">
        <div style="background: var(--primary); color: white; padding: 0.5rem 1.5rem; border-radius: 999px; display: inline-block; font-size: 0.8rem; font-weight: 800; margin-bottom: 2rem;">
            <i class="fa-solid fa-gift"></i> USE CODE: <strong>FIRST10</strong> FOR 10% OFF
        </div>
        <h1 class="logo" style="font-size: 5rem; margin-bottom: 2rem;">The Master Collective</h1>
        <p style="font-size: 1.25rem; color: var(--text-light); max-width: 700px; margin: 0 auto 3rem;">
            A curated sanctuary of high-tech essentials, where performance meets pure minimalist aesthetic.
        </p>
        <div class="stack-on-mobile" style="gap: 1.5rem; justify-content: center;">
            <a href="products.php" class="btn-icon" style="background: var(--primary); color: white; padding: 1.25rem 3rem;">Enter Shop</a>
            <a href="about.php" class="btn-icon" style="border: 1px solid var(--border); padding: 1.25rem 3rem;">Our Story</a>
        </div>
    </div>
</section>

<section class="container" style="padding-top: 4rem;">
    <div class="stack-on-mobile" style="justify-content:space-between; align-items:flex-end; margin-bottom: 3rem; gap: 1rem;">
        <h2 style="font-size: 2.5rem; font-weight: 800;">Featured Drops</h2>
        <a href="products.php" style="font-weight:700; color:var(--primary);">View All Collections <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    
    <div class="row g-4">
        <?php 
        $products = array_slice(get_products(), 0, 4);
        foreach ($products as $product): 
            echo '<div class="col-6 col-md-4 col-lg-3">';
            include 'includes/product_card.php';
            echo '</div>';
        endforeach; 
        ?>
    </div>
</section>

<!-- Most Viewed Drops -->
<section class="container" style="padding-top: 6rem;">
    <div style="margin-bottom: 3rem;">
        <h2 style="font-size: 2.5rem; font-weight: 800;">Most Viewed</h2>
        <p style="color:var(--text-light);">Drops that the collective is currently watching.</p>
    </div>
    
    <div class="row g-4">
        <?php 
        $products = array_slice(get_products(), 4, 4);
        foreach ($products as $product): 
            echo '<div class="col-6 col-md-4 col-lg-3">';
            include 'includes/product_card.php';
            echo '</div>';
        endforeach; 
        ?>
    </div>
</section>

<!-- Best Sellers -->
<section class="container" style="padding-top: 6rem;">
    <div style="margin-bottom: 3rem;">
        <h2 style="font-size: 2.5rem; font-weight: 800;">Best Sellers</h2>
        <p style="color:var(--text-light);">The most coveted gear in our collection.</p>
    </div>
    
    <div class="row g-4">
        <?php 
        $products = array_slice(get_products(), 8, 4);
        foreach ($products as $product): 
            echo '<div class="col-6 col-md-4 col-lg-3">';
            include 'includes/product_card.php';
            echo '</div>';
        endforeach; 
        ?>
    </div>
</section>

<section class="container" style="padding-top: 8rem; padding-bottom: 8rem;">
    <div class="newsletter-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 2rem; padding: 4rem 2rem; text-align: center; box-shadow: var(--shadow-lg);">
        <h2 style="font-size: 3rem; font-weight: 900; margin-bottom: 1.5rem;">Join the Elite</h2>
        <p style="color: var(--text-light); margin-bottom: 3rem; font-size: 1.1rem;">Subscribe for exclusive access to upcoming drops and member-only collectives.</p>
        <div class="stack-on-mobile" style="max-width: 500px; margin: 0 auto; gap: 0.5rem;">
            <input type="email" placeholder="Your coordinates (email)" 
                   style="flex:1; padding:1.25rem; border-radius:12px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-main);">
            <button class="btn-icon" style="background:var(--text-main); color:var(--bg-main); padding:1rem 2rem;">Access</button>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
