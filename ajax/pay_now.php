<?php
/**
 * AJAX Pay Now Handler - Processes checkout and sends confirmation email
 * Triggered by "Pay Now" button on cart.php?checkout=1
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// 1. Gather data from form
$email = trim($_POST['email'] ?? '');
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'card';

if (empty($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty. Cannot process order.']);
    exit;
}

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required to process your order.']);
    exit;
}

// 2. Server-side cart/total calculation (secure)
$all_products = get_products();
$subtotal = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $qty) {
    $product = null;
    foreach ($all_products as $p) {
        if ($p['id'] == $id) {
            $product = $p;
            break;
        }
    }
    
    if ($product) {
        $q = (int)$qty;
        $item_total = $product['price'] * $q;
        $subtotal += $item_total;
        
        $items[] = [
            'id' => $id,
            'name' => $product['name'],
            'quantity' => $q,
            'price' => $product['price']
        ];
    }
}

// 3. Calculate discounts server-side
$discount = 0;

// Bundle: Buy 2 Get 1 Free
foreach ($items as $item) {
    if ($item['quantity'] >= 3) {
        $free_count = floor($item['quantity'] / 3);
        $discount += $item['price'] * $free_count;
    }
}

// Promo
if (isset($_SESSION['applied_promo'])) {
    $promo_discount = ($subtotal - $discount) * $_SESSION['applied_promo']['discount'];
    $discount += $promo_discount;
}

$tax = ($subtotal - $discount) * 0.08;
$total = $subtotal - $discount + $tax;

// 4. Create order in DB
$order_data = [
    'user_id' => $_SESSION['user_id'] ?? null,
    'name' => $name ?: 'Customer',
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
    'city' => $city,
    'payment_method' => $payment_method,
    'subtotal' => $subtotal,
    'discount' => $discount,
    'tax' => $tax,
    'total' => $total
];

$order_id = create_order($order_data, $items);

if ($order_id) {
    // Clear cart and promo
    $_SESSION['cart'] = [];
    unset($_SESSION['applied_promo']);
    
    // Send confirmation email
    send_order_confirmation_email($order_id);
    
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order placed successfully! Check your email for confirmation.',
        'redirect' => "order_success.php?id=" . $order_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to process order. Please try again or contact support.']);
}
?>

