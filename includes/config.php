<?php
// ============================================================
// Site Configuration
// ============================================================

define('SITE_NAME', 'PremiumShop');
define('SITE_TAGLINE', 'Premium Products, Unbeatable Prices');
define('SITE_URL', 'http://localhost/e-commerce');
define('SITE_EMAIL', 'info@premiumshop.com');
define('SITE_PHONE', '+1 (555) 123-4567');
define('SITE_ADDRESS', '123 Commerce Street, New York, NY 10001');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'premiumshop');
define('DB_USER', 'root');
define('DB_PASS', '');

// Pagination
define('PRODUCTS_PER_PAGE', 12);

// Placeholder image generator URL
define('PLACEHOLDER_URL', SITE_URL . '/placeholder.php');

// Category colors for placeholder images
define('CATEGORY_COLORS', [
    1 => '667eea', // Electronics - indigo
    2 => 'FF6B6B', // Clothing - coral
    3 => '10B981', // Home & Garden - emerald
    4 => 'F59E0B', // Sports - amber
    5 => '8B5CF6', // Books - violet
    6 => 'EC4899', // Beauty - pink
]);
