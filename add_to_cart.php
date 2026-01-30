<?php
session_start();

$id = $_GET['id'];
$name = $_GET['name'];
$price = (float)$_GET['price'];
$quantity = (int)($_GET['quantity'] ?? 1);

$item = [
    'id' => $id,
    'name' => $name,
    'price' => $price,
    'quantity' => $quantity
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$found = false;
foreach ($_SESSION['cart'] as &$cartItem) {
    if ($cartItem['id'] == $id) {
        $cartItem['quantity'] += $quantity;
        $found = true;
        break;
    }
}
unset($cartItem);

if (!$found) {
    $_SESSION['cart'][] = $item;
}

// Save confirmation message
$_SESSION['message'] = "$quantity × \"$name\" added to cart.";

// Redirect back to services page
header("Location: services.php");
exit;
