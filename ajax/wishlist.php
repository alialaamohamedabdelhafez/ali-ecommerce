<?php
// ============================================================
// AJAX Wishlist Handler – No page reload
// Actions: toggle, get
// Returns: JSON
// ============================================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

$action     = clean($_POST['action'] ?? '');
$product_id = (int)($_POST['product_id'] ?? 0);

if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

switch ($action) {

    // ── TOGGLE (add or remove) ──
    case 'toggle':
        if (!$product_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid product.']);
            exit;
        }
        $key = array_search($product_id, $_SESSION['wishlist']);

        if ($key !== false) {
            // Remove from wishlist
            array_splice($_SESSION['wishlist'], $key, 1);
            $inWishlist = false;
        } else {
            // Add to wishlist
            $_SESSION['wishlist'][] = $product_id;
            $inWishlist = true;
        }

        echo json_encode([
            'success'        => true,
            'in_wishlist'    => $inWishlist,
            'wishlist_count' => getWishlistCount(),
        ]);
        break;

    // ── REMOVE specifically ──
    case 'remove':
        $key = array_search($product_id, $_SESSION['wishlist']);
        if ($key !== false) {
            array_splice($_SESSION['wishlist'], $key, 1);
        }
        echo json_encode([
            'success'        => true,
            'in_wishlist'    => false,
            'wishlist_count' => getWishlistCount(),
        ]);
        break;

    // ── GET wishlist ──
    case 'get':
        echo json_encode([
            'success'        => true,
            'wishlist'       => $_SESSION['wishlist'],
            'wishlist_count' => getWishlistCount(),
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
