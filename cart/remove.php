<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /nora/cart/cart.php');
    exit;
}


$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);


if ($productId && $productId > 0) {

    unset($_SESSION['cart'][$productId]);

}


header('Location: /nora/cart/cart.php');

exit;