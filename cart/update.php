<?php

session_start();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /nora/cart/cart.php');
    exit;
}

$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

$quantity = filter_input(
    INPUT_POST,
    'quantity',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    header('Location: /nora/cart/cart.php');
    exit;
}

if (!$quantity || $quantity < 1) {
    unset($_SESSION['cart'][$productId]);

    header('Location: /nora/cart/cart.php');
    exit;
}


$stmt = $pdo->prepare("
    SELECT stock
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $productId
]);

$product = $stmt->fetch();


if (!$product) {

    unset($_SESSION['cart'][$productId]);

    header('Location: /nora/cart/cart.php');
    exit;
}


$stock = (int) $product['stock'];

if ($stock <= 0) {

    unset($_SESSION['cart'][$productId]);

} else {

    $_SESSION['cart'][$productId] =
        min($quantity, $stock);
}


header('Location: /nora/cart/cart.php');

exit;