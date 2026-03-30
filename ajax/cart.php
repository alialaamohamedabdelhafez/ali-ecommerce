<?php
// ============================================================
// AJAX Cart Handler – No page reload
// Actions: add, remove, update, get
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
$qty        = max(1, (int)($_POST['qty'] ?? 1));

if (!$action) {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    exit;
}

// ── Helper: get product from DB ──
function fetchProduct(int $id): ?array {
    $db   = getDB();
    $stmt = $db->prepare("SELECT id, name, price, sale_price, image, category_id, stock FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

switch ($action) {

    // ── ADD to cart ──
    case 'add':
        if (!$product_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid product.']);
            exit;
        }
        $product = fetchProduct($product_id);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }
        if ($product['stock'] < 1) {
            echo json_encode(['success' => false, 'message' => 'This product is out of stock.']);
            exit;
        }

        // Use sale_price if available
        $price = (float)($product['sale_price'] ?: $product['price']);

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        if (isset($_SESSION['cart'][$product_id])) {
            // Increment quantity up to stock limit
            $newQty = min($_SESSION['cart'][$product_id]['quantity'] + $qty, $product['stock']);
            $_SESSION['cart'][$product_id]['quantity'] = $newQty;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id'           => $product_id,
                'name'         => $product['name'],
                'price'        => $price,
                'quantity'     => $qty,
                'image'        => $product['image'] ?? '',
                'category_id'  => $product['category_id'],
            ];
        }

        echo json_encode([
            'success'      => true,
            'product_name' => $product['name'],
            'cart_count'   => getCartCount(),
            'cart_total'   => getCartTotal(),
        ]);
        break;

    // ── REMOVE from cart ──
    case 'remove':
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount(),
            'cart_total' => getCartTotal(),
            'items'      => $_SESSION['cart'] ?? [],
        ]);
        break;

    // ── UPDATE quantity ──
    case 'update':
        if (isset($_SESSION['cart'][$product_id])) {
            if ($qty < 1) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $product = fetchProduct($product_id);
                $maxQty  = $product ? $product['stock'] : 99;
                $_SESSION['cart'][$product_id]['quantity'] = min($qty, $maxQty);
            }
        }
        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount(),
            'cart_total' => getCartTotal(),
            'items'      => $_SESSION['cart'] ?? [],
        ]);
        break;

    // ── GET cart summary ──
    case 'get':
        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount(),
            'cart_total' => getCartTotal(),
            'items'      => $_SESSION['cart'] ?? [],
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
