<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
    exit;
}

// 1. Get Form Data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'card';

if (!$name || !$email || !$phone || !$address || !$city) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required billing fields.']);
    exit;
}

// 2. Calculate Totals (Server-side validation)
$all_products = get_products();
$subtotal = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $qty) {
    $product = null;
    foreach ($all_products as $p) { if ($p['id'] == $id) { $product = $p; break; } }
    
    if ($product) {
        $q = is_array($qty) ? (int)array_sum($qty) : (int)$qty;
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

// 3. Apply Discounts (Bundle logic & Promo)
$discount = 0;

// Bundle Logic: Buy 2 Get 1 Free (Simplified for the same product)
foreach ($items as &$item) {
    if ($item['quantity'] >= 3) {
        $freeCount = floor($item['quantity'] / 3);
        $discount += $item['price'] * $freeCount;
    }
}

// Promo Logic
if (isset($_SESSION['applied_promo'])) {
    // Note: Promo applies to subtotal AFTER bundle discount in our cart.php logic
    $discount += ($subtotal - $discount) * $_SESSION['applied_promo']['discount'];
}

$tax = ($subtotal - $discount) * 0.08;
$total = $subtotal - $discount + $tax;

// 4. Create Order
$order_data = [
    'user_id' => $_SESSION['user_id'] ?? null,
    'name' => $name,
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
    // Success: Clear cart and promo
    $_SESSION['cart'] = [];
    $_SESSION['applied_promo'] = null;
    
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Purchase completed successfully!'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to process order. Please try again.']);
}
?>
