<?php
/**
 * Core Functions for Overhauled Premium E-Commerce
 */
require_once __DIR__ . '/db.php';


session_start();

// Initialize session variables
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
if (!isset($_SESSION['applied_promo'])) $_SESSION['applied_promo'] = null;
if (!isset($_SESSION['user_info'])) {
    $_SESSION['user_info'] = [
        'name' => '', 'email' => '', 'phone' => '', 
        'address' => '', 'city' => '', 'zip' => ''
    ];
}

// Sanitize cart data to prevent TypeError (array * float)
foreach ($_SESSION['cart'] as $id => $qty) {
    if (is_array($qty)) {
        $_SESSION['cart'][$id] = (int)array_sum($qty);
    } else {
        $_SESSION['cart'][$id] = (int)$qty;
    }
}

/**
 * Product Catalog Data
 */
function get_products() {
    return [
        [
            'id' => 1, 'name' => 'iPhone 15 Pro', 'price' => 999.00, 'old_price' => 1099.00,
            'image' => 'images/iphone-15.png', 'category' => 'Phones', 'badge' => 'Sale',
            'description' => 'Titanium design, A17 Pro chip, customizable Action button.'
        ],
        [
            'id' => 2, 'name' => 'MacBook Pro M3', 'price' => 1599.00, 'old_price' => null,
            'image' => 'images/macbook-pro.png', 'category' => 'Laptops', 'badge' => 'New',
            'description' => 'The most advanced chips ever built for a personal computer.'
        ],
        [
            'id' => 3, 'name' => 'Sony WH-1000XM5', 'price' => 349.99, 'old_price' => 399.99,
            'image' => 'images/sony-headphones.png', 'category' => 'Audio', 'badge' => '-15%',
            'description' => 'Industry-leading noise cancellation and magnificent sound quality.'
        ],
        [
            'id' => 4, 'name' => 'Apple Watch Ultra 2', 'price' => 799.00, 'old_price' => null,
            'image' => 'images/apple-watch.png', 'category' => 'Wearables', 'badge' => 'Hot',
            'description' => 'The most rugged and capable Apple Watch. Designed for endurance.'
        ],
        [
            'id' => 5, 'name' => 'iPad Pro M2', 'price' => 1099.00, 'old_price' => null,
            'image' => 'images/ipad-pro.png', 'category' => 'Tablets', 'badge' => null,
            'description' => 'Astonishing performance. Incredibly advanced displays.'
        ],
        [
            'id' => 6, 'name' => 'DJI Mini 4 Pro', 'price' => 759.00, 'old_price' => 849.00,
            'image' => 'images/dji-mini.png', 'category' => 'Drones', 'badge' => 'Sale',
            'description' => 'Mini to the Max. Our most advanced mini camera drone.'
        ],
        [
            'id' => 7, 'name' => 'AirPods Pro 2', 'price' => 249.00, 'old_price' => 299.00,
            'image' => 'images/airpods-pro.png', 'category' => 'Audio', 'badge' => 'Top',
            'description' => 'Rebuilt from the sound up. Now featuring the H2 chip.'
        ],
        [
            'id' => 8, 'name' => 'Nintendo Switch OLED', 'price' => 349.00, 'old_price' => null,
            'image' => 'images/nintendo-switch.png', 'category' => 'Gaming', 'badge' => null,
            'description' => 'Vivid OLED screen, enhanced audio, and versatile play modes.'
        ],
        [
            'id' => 9, 'name' => 'Bose QC Ultra', 'price' => 429.00, 'old_price' => null,
            'image' => 'images/bose-headphones.jpg', 'category' => 'Audio', 'badge' => 'New',
            'description' => 'Breakthrough spatialized audio and world-class noise cancellation.'
        ],
        [
            'id' => 10, 'name' => 'GoPro HERO12 Black', 'price' => 399.00, 'old_price' => null,
            'image' => 'images/gopro.jpg', 'category' => 'Cameras', 'badge' => 'Pro',
            'description' => 'Incredible image quality and better HyperSmooth stabilization.'
        ],
        [
            'id' => 11, 'name' => 'Kindle Paperwhite', 'price' => 149.00, 'old_price' => 179.00,
            'image' => 'images/kindle.jpg', 'category' => 'Reading', 'badge' => 'Sale',
            'description' => '6.8" display, adjustable warm light, up to 10 weeks battery.'
        ],
        [
            'id' => 12, 'name' => 'Galaxy Watch 6', 'price' => 299.00, 'old_price' => null,
            'image' => 'images/galaxy-watch.jpg', 'category' => 'Wearables', 'badge' => null,
            'description' => 'Advanced health sensing and a refined circular design.'
        ],
        [
            'id' => 13, 'name' => 'Razer DeathAdder V3', 'price' => 149.00, 'old_price' => null,
            'image' => 'images/razer-mouse.jpg', 'category' => 'Gaming', 'badge' => 'Pro',
            'description' => 'Refined ergonomic shape for ultralight gaming performance.'
        ],
        [
            'id' => 14, 'name' => 'Logi MX Master 3S', 'price' => 99.00, 'old_price' => null,
            'image' => 'images/logi-mouse.png', 'category' => 'Accessories', 'badge' => 'Best',
            'description' => 'Precise 8K DPI tracking and quiet clicks for focused work.'
        ],
        [
            'id' => 15, 'name' => 'ROG Zephyrus G14', 'price' => 1599.00, 'old_price' => 1799.00,
            'image' => 'images/rog-laptop.jpg', 'category' => 'Laptops', 'badge' => '-$200',
            'description' => 'Portable 14-inch powerhouse with stunning gaming visuals.'
        ],
        [
            'id' => 16, 'name' => 'Xbox Series X', 'price' => 499.00, 'old_price' => null,
            'image' => 'images/xbox.jpg', 'category' => 'Gaming', 'badge' => 'Popular',
            'description' => 'Faster, more powerful console for an immersive gaming world.'
        ]
    ];
}

/**
 * Filter products
 */
function filter_products($category = null, $price_min = 0, $price_max = 5000, $search = '') {
    $products = get_products();
    $filtered = [];

    foreach ($products as $p) {
        $cat_match = !$category || $p['category'] === $category;
        $price_match = $p['price'] >= $price_min && $p['price'] <= $price_max;
        $search_match = !$search || stripos($p['name'], $search) !== false;

        if ($cat_match && $price_match && $search_match) {
            $filtered[] = $p;
        }
    }
    return $filtered;
}

/**
 * Get categories
 */
function get_categories() {
    $products = get_products();
    return array_unique(array_column($products, 'category'));
}

/**
 * Find a product by ID
 */
function get_product_by_id($id) {
    foreach (get_products() as $product) {
        if ($product['id'] == $id) return $product;
    }
    return null;
}

/**
 * Add product to cart
 */
function add_to_cart($product_id, $qty = 1) {
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
}

/**
 * Wishlist management
 */
function toggle_wishlist($product_id) {
    if (in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$product_id]);
        return 'removed';
    } else {
        $_SESSION['wishlist'][] = $product_id;
        return 'added';
    }
}

/**
 * Promo code validation
 */
function validate_promo($code) {
    $code = strtoupper($code);
    if ($code === 'FIRST10') {
        // Mock usage limit logic (would normally use a database)
        $promo_file = __DIR__ . '/../data/promo_count.txt';
        if (!file_exists(dirname($promo_file))) mkdir(dirname($promo_file), 0777, true);
        
        $count = file_exists($promo_file) ? (int)file_get_contents($promo_file) : 0;
        
        if ($count < 10) {
            $_SESSION['applied_promo'] = ['code' => 'FIRST10', 'discount' => 0.10]; // 10% off
            return true;
        }
    } elseif ($code === 'SALE50') {
        $_SESSION['applied_promo'] = ['code' => 'SALE50', 'discount' => 0.50]; // 50% off
        return true;
    }
    return false;
}

/**
 * Creates a new order in the database
 */
function create_order($order_data, $items) {
    $db = getDB();
    try {
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO orders (user_id, name, email, phone, address, city, payment_method, subtotal, discount, tax, total) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $order_data['user_id'] ?? null,
            $order_data['name'],
            $order_data['email'],
            $order_data['phone'],
            $order_data['address'],
            $order_data['city'],
            $order_data['payment_method'],
            $order_data['subtotal'],
            $order_data['discount'],
            $order_data['tax'],
            $order_data['total']
        ]);

        $order_id = $db->lastInsertId();

        $item_stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        foreach ($items as $item) {
            $item_stmt->execute([
                $order_id,
                $item['id'],
                $item['name'],
                $item['quantity'],
                $item['price']
            ]);
        }

        $db->commit();
        return $order_id;
    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();
        error_log("Order Creation Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Retrieves order details by ID
 */
function get_order_by_id($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch();

    if ($order) {
        $item_stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $item_stmt->execute([$id]);
        $order['items'] = $item_stmt->fetchAll();
    }

    return $order;
}

/**
 * Simulates sending an order confirmation email
 */
function send_order_confirmation_email($order_id) {
    $order = get_order_by_id($order_id);
    if (!$order) return false;

    $subject = "Order Confirmation #PS-" . str_pad($order['id'], 5, '0', STR_PAD_LEFT);
    $content = "Thank you for your acquisition, " . $order['name'] . "!\n\n";
    $content .= "Order Summary:\n";
    foreach ($order['items'] as $item) {
        $content .= "- " . $item['product_name'] . " x" . $item['quantity'] . " ($" . number_format($item['price'] * $item['quantity'], 2) . ")\n";
    }
    $content .= "\nSubtotal: $" . number_format($order['subtotal'], 2) . "\n";
    if ($order['discount'] > 0) $content .= "Discount: -$" . number_format($order['discount'], 2) . "\n";
    $content .= "Tax: $" . number_format($order['tax'], 2) . "\n";
    $content .= "Total: $" . number_format($order['total'], 2) . "\n\n";
    $content .= "Shipping to:\n" . $order['address'] . "\n" . $order['city'] . "\n" . $order['phone'] . "\n\n";
    $content .= "Status: Confirmed\n";

    // Simulate sending by writing to a file (for local development)
    $email_dir = __DIR__ . '/../data/emails';
    if (!file_exists($email_dir)) mkdir($email_dir, 0777, true);
    
    $filename = $email_dir . '/order_' . $order_id . '_' . time() . '.txt';
    file_put_contents($filename, "To: " . $order['email'] . "\nSubject: $subject\n\n" . $content);
    
    // Also try real mail() if configured
    @mail($order['email'], $subject, $content, "From: noreply@premiumshop.com");
    
    return true;
}
?>
