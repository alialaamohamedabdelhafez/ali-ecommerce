<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $id = (int)$_POST['product_id'];
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
        add_to_cart($id, $qty);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    if (isset($_POST['update_cart'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][(int)$id] = (int)$qty;
            }
        }

        // Handle AJAX response
        if (isset($_POST['ajax'])) {
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty) {
                $product = get_product_by_id($id);
                if ($product) {
                    $q = is_array($qty) ? (int)array_sum($qty) : (int)$qty;
                    $total += $product['price'] * $q;
                }
            }
            $discount = 0;
            if (isset($_SESSION['applied_promo'])) {
                $discount = $total * $_SESSION['applied_promo']['discount'];
            }
            $tax = ($total - $discount) * 0.08;
            $final_total = $total - $discount + $tax;

            echo json_encode([
                'success' => true,
                'total' => number_format($total, 2),
                'discount' => number_format($discount, 2),
                'tax' => number_format($tax, 2),
                'final_total' => number_format($final_total, 2),
                'item_count' => array_sum($_SESSION['cart'])
            ]);
            exit;
        }

        header('Location: cart.php');
        exit;
    }

    if (isset($_POST['apply_promo'])) {
        $code = $_POST['promo_code'];
        $success = validate_promo($code);
        
        if (isset($_POST['ajax']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false)) {
            // Since we use fetch with FormData, we can return JSON
            echo json_encode([
                'success' => $success,
                'message' => $success ? 'Promo applied successfully!' : 'Invalid or expired promo code.'
            ]);
            exit;
        }
        
        header('Location: cart.php');
        exit;
    }

    if (isset($_POST['restore_cart'])) {
        $data = json_decode($_POST['cart_data'], true);
        if ($data) {
            $_SESSION['cart'] = $data;
            echo json_encode(['success' => true]);
            exit;
        }
    }
}

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove_promo'])) {
    $_SESSION['applied_promo'] = null;
    header('Location: cart.php');
    exit;
}

header('Location: index.php');
?>
