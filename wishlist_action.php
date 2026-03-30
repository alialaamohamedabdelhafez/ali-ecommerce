<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_wishlist'])) {
    $id = (int)$_POST['product_id'];
    toggle_wishlist($id);
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

header('Location: index.php');
?>
