<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';


// =====================================================
// GARANTIR QUE O FORMULÁRIO FOI ENVIADO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: /nora/checkout/payment.php');

    exit;
}


// =====================================================
// OBTER ID DA ENCOMENDA
// =====================================================

$orderId = $_SESSION['last_order_id'] ?? null;

if (!$orderId) {

    header('Location: /nora/index.php');

    exit;
}


// =====================================================
// PROCURAR ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        total,
        estado
    FROM orders
    WHERE id = :id
      AND user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    'id' => $orderId,
    'user_id' => $_SESSION['user_id']
]);

$order = $stmt->fetch();


if (!$order) {

    header('Location: /nora/index.php');

    exit;
}


// =====================================================
// VERIFICAR ESTADO
// =====================================================

if ($order['estado'] !== 'Pendente') {

    header('Location: /nora/checkout/success.php');

    exit;
}


// =====================================================
// ATUALIZAR PAGAMENTO
// =====================================================

try {

    $stmt = $pdo->prepare("
        UPDATE orders
        SET estado = 'Pago'
        WHERE id = :id
          AND user_id = :user_id
          AND estado = 'Pendente'
    ");

    $stmt->execute([
        'id' => $orderId,
        'user_id' => $_SESSION['user_id']
    ]);

    if ($stmt->rowCount() !== 1) {

        throw new Exception(
            'Não foi possível confirmar o pagamento.'
        );
    }


    // =================================================
    // IR PARA CONFIRMAÇÃO
    // =================================================

    header(
        'Location: /nora/checkout/success.php'
    );

    exit;


} catch (Throwable $e) {

    $_SESSION['checkout_errors'] = [
        'Não foi possível processar o pagamento.'
    ];

    header(
        'Location: /nora/checkout/payment.php'
    );

    exit;
}