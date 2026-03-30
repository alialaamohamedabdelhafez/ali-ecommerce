        <?php 
require_once 'includes/functions.php';
include 'includes/header.php';

// Get filter parameters
$cat = isset($_GET['category']) ? $_GET['category'] : null;
$min = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 5000;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$is_wishlist = isset($_GET['wishlist']) ? true : false;

$products = filter_products($cat, $min, $max, $search);

// Post-filter for wishlist if needed
if ($is_wishlist) {
    $products = array_filter($products, function($p) {
        return in_array($p['id'], $_SESSION['wishlist']);
    });
}
$categories = get_categories();
?>

<div class="container animate-fade" style="padding-top: 4rem;">
    <div class="row">
        <!-- Sidebar Filters -->
        <aside class="col-lg-3 mb-4">
        <form action="products.php" method="GET">
            <div class="filter-group">
                <label class="filter-label">Search</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Product name..." 
                       style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-main);">
            </div>

            <div class="filter-group">
                <label class="filter-label">Category</label>
                <select name="category" style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-main);">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c; ?>" <?php echo $cat === $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label class="filter-label">Price Range</label>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                    <input type="number" name="min_price" value="<?php echo $min; ?>" placeholder="Min" style="width:100%; padding:0.5rem; border-radius:8px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-main);">
                    <span>-</span>
                    <input type="number" name="max_price" value="<?php echo $max; ?>" placeholder="Max" style="width:100%; padding:0.5rem; border-radius:8px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-main);">
                </div>
            </div>

            <button type="submit" class="btn-icon" style="width:100%; background:var(--primary); color:white; border-radius:8px; padding:0.75rem;">
                Apply Filters
            </button>
            <a href="products.php" style="display:block; text-align:center; margin-top:1rem; font-size:0.8rem; color:var(--text-light);">Clear All</a>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="col-lg-9">
        <h2 style="margin-bottom: 2rem; font-weight: 800;">
            <?php echo $cat ? $cat : 'All Collections'; ?>
            <span style="font-weight: 400; color: var(--text-light); font-size: 1rem; margin-left: 1rem;">
                (<?php echo count($products); ?> items found)
            </span>
        </h2>

        <?php if (empty($products)): ?>
            <div style="padding: 4rem; text-align: center; background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border);">
                <i class="fa-solid fa-face-frown" style="font-size: 3rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <h3>No items match your criteria</h3>
                <p>Try adjusting your filters or search keywords.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4 col-lg-4">
                        <?php include 'includes/product_card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
