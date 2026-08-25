<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';


// =====================================================
// GARANTIR QUE O FORMULÁRIO FOI ENVIADO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: /nora/checkout/checkout.php');

    exit;
}


// =====================================================
// UTILIZADOR
// =====================================================

$userId = (int) $_SESSION['user_id'];


// =====================================================
// DADOS DO FORMULÁRIO
// =====================================================

$nomeDestinatario = trim(
    $_POST['nome_destinatario'] ?? ''
);

$morada = trim(
    $_POST['morada'] ?? ''
);

$cidade = trim(
    $_POST['cidade'] ?? ''
);

$codigoPostal = trim(
    $_POST['codigo_postal'] ?? ''
);

$pais = trim(
    $_POST['pais'] ?? ''
);


// =====================================================
// VALIDAÇÃO
// =====================================================

$errors = [];


if ($nomeDestinatario === '') {

    $errors[] =
        'Indique o nome do destinatário.';
}


if ($morada === '') {

    $errors[] =
        'Indique a morada de entrega.';
}


if ($cidade === '') {

    $errors[] =
        'Indique a cidade.';
}


if ($codigoPostal === '') {

    $errors[] =
        'Indique o código postal.';
}


if ($pais === '') {

    $errors[] =
        'Indique o país.';
}


if (!empty($errors)) {

    $_SESSION['checkout_errors'] = $errors;

    header('Location: /nora/checkout/checkout.php');

    exit;
}


// =====================================================
// CARRINHO
// =====================================================

$cart = $_SESSION['cart'] ?? [];


if (empty($cart)) {

    $_SESSION['checkout_errors'] = [
        'O seu carrinho está vazio.'
    ];

    header('Location: /nora/cart/cart.php');

    exit;
}


$productIds = array_keys($cart);

$placeholders = implode(
    ',',
    array_fill(0, count($productIds), '?')
);


// =====================================================
// TRANSACTION
// =====================================================

try {

    $pdo->beginTransaction();


    // =================================================
    // OBTER PRODUTOS ATUAIS
    // =================================================

    $stmt = $pdo->prepare("
        SELECT
            id,
            nome,
            preco,
            stock
        FROM products
        WHERE id IN ($placeholders)
        FOR UPDATE
    ");

    $stmt->execute($productIds);

    $products = $stmt->fetchAll();


    if (count($products) !== count($productIds)) {

        throw new Exception(
            'Um ou mais produtos já não estão disponíveis.'
        );
    }


    $subtotal = 0;

    $orderItems = [];


    // =================================================
    // VALIDAR STOCK E CALCULAR TOTAL
    // =================================================

    foreach ($products as $product) {

        $productId = (int) $product['id'];

        $quantity = (int) (
            $cart[$productId] ?? 0
        );


        if ($quantity < 1) {

            throw new Exception(
                'Quantidade de produto inválida.'
            );
        }


        $stock = (int) $product['stock'];


        if ($quantity > $stock) {

            throw new Exception(
                'O produto "' .
                $product['nome'] .
                '" não possui stock suficiente.'
            );
        }


        $unitPrice = (float) $product['preco'];

        $itemSubtotal =
            $unitPrice * $quantity;


        $subtotal += $itemSubtotal;


        $orderItems[] = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $itemSubtotal
        ];
    }


    // =================================================
    // ENVIO
    // =================================================

    $shipping = 0;

    if ($subtotal > 0 && $subtotal < 50) {

        $shipping = 4.90;
    }


    $total = $subtotal + $shipping;


    // =================================================
    // CRIAR ENCOMENDA
    // =================================================

    $stmt = $pdo->prepare("
            INSERT INTO orders (
                user_id,
                nome_destinatario,
                morada,
                cidade,
                codigo_postal,
                pais,
                total,
                estado
)
        VALUES (
            :user_id,
            :nome_destinatario,
            :morada,
            :cidade,
            :codigo_postal,
            :pais,
            :total,
            'Pendente'
        )
    ");


    $stmt->execute([
        'user_id' => $userId,
        'nome_destinatario' => $nomeDestinatario,
        'morada' => $morada,
        'cidade' => $cidade,
        'codigo_postal' => $codigoPostal,
        'pais' => $pais,
        'total' => $total
    ]);


    $orderId = (int) $pdo->lastInsertId();


    // =================================================
    // CRIAR ITENS DA ENCOMENDA
    // =================================================

    $stmtItem = $pdo->prepare("
    INSERT INTO order_items (
        order_id,
        product_id,
        quantidade,
        preco_unitario,
        subtotal
    )
    VALUES (
        :order_id,
        :product_id,
        :quantity,
        :unit_price,
        :subtotal
    )
");

    // =================================================
    // ATUALIZAR STOCK
    // =================================================

    $stmtStock = $pdo->prepare("
        UPDATE products
        SET stock = stock - :quantity
        WHERE id = :product_id
    ");


    foreach ($orderItems as $item) {

        $stmtItem->execute([
            'order_id' => $orderId,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'unit_price' => $item['unit_price'],
            'subtotal' => $item['subtotal']
        ]);


        $stmtStock->execute([
            'quantity' => $item['quantity'],
            'product_id' => $item['product_id']
        ]);
    }


    // =================================================
    // CONFIRMAR TRANSACTION
    // =================================================

    $pdo->commit();


    // =================================================
    // LIMPAR CARRINHO
    // =================================================

    unset($_SESSION['cart']);


    // =================================================
    // GUARDAR ID DA ENCOMENDA
    // =================================================

    $_SESSION['last_order_id'] = $orderId;


    header(
        'Location: /nora/checkout/payment.php'
    );
    
    exit;


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }

    $_SESSION['checkout_errors'] = [
        'Não foi possível concluir a encomenda. Tente novamente.'
    ];

    header(
        'Location: /nora/checkout/checkout.php'
    );

    exit;
}