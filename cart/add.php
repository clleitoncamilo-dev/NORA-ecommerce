<?php

session_start();

require_once __DIR__ . '/../config/database.php';


// =====================================================
// VALIDAR PEDIDO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /nora/shop/products.php');
    exit;
}


// =====================================================
// OBTER DADOS
// =====================================================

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
    header('Location: /nora/shop/products.php');
    exit;
}

if (!$quantity || $quantity < 1) {
    $quantity = 1;
}


// =====================================================
// OBTER PRODUTO DA BASE DE DADOS
// =====================================================

$sql = "
    SELECT
        id,
        nome,
        preco,
        imagem,
        stock
    FROM products
    WHERE id = :product_id
    LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'product_id' => $productId
]);

$product = $stmt->fetch();


// =====================================================
// PRODUTO NÃO EXISTE
// =====================================================

if (!$product) {
    header('Location: /nora/shop/products.php');
    exit;
}


// =====================================================
// PRODUTO SEM STOCK
// =====================================================

if ((int) $product['stock'] <= 0) {
    header(
        'Location: /nora/shop/product.php?id='
        . $productId
        . '&error=out_of_stock'
    );

    exit;
}


// =====================================================
// LIMITAR À QUANTIDADE DISPONÍVEL
// =====================================================

if ($quantity > (int) $product['stock']) {
    $quantity = (int) $product['stock'];
}


// =====================================================
// INICIALIZAR CARRINHO
// =====================================================

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


// =====================================================
// ADICIONAR / ATUALIZAR PRODUTO
// =====================================================

if (isset($_SESSION['cart'][$productId])) {

    $_SESSION['cart'][$productId] += $quantity;

} else {

    $_SESSION['cart'][$productId] = $quantity;

}


// =====================================================
// NÃO ULTRAPASSAR STOCK
// =====================================================

if (
    $_SESSION['cart'][$productId]
    > (int) $product['stock']
) {

    $_SESSION['cart'][$productId]
        = (int) $product['stock'];
}


// =====================================================
// REDIRECIONAR PARA O CARRINHO
// =====================================================

header('Location: /nora/cart/cart.php');

exit;