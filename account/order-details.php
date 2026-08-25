<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Detalhes da encomenda — NŌRA';


// =====================================================
// ID DA ENCOMENDA
// =====================================================

$orderId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);


if (!$orderId) {

    header('Location: /nora/account/orders.php');

    exit;
}


// =====================================================
// UTILIZADOR
// =====================================================

$userId = (int) $_SESSION['user_id'];


// =====================================================
// OBTER ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        data,
        estado,
        nome_destinatario,
        morada,
        cidade,
        codigo_postal,
        pais,
        total
    FROM orders
    WHERE id = :order_id
      AND user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    'order_id' => $orderId,
    'user_id' => $userId
]);

$order = $stmt->fetch();


if (!$order) {

    header('Location: /nora/account/orders.php');

    exit;
}


// =====================================================
// OBTER ITENS DA ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        oi.id,
        oi.quantidade,
        oi.preco_unitario,
        oi.subtotal,
        p.nome,
        p.imagem
    FROM order_items oi
    INNER JOIN products p
        ON p.id = oi.product_id
    WHERE oi.order_id = :order_id
    ORDER BY oi.id ASC
");

$stmt->execute([
    'order_id' => $orderId
]);

$orderItems = $stmt->fetchAll();


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <!-- =================================================
         CABEÇALHO
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <a
                href="/nora/account/orders.php"
                class="text-decoration-none"
            >
                ← Voltar às minhas encomendas
            </a>

            <div class="mt-4">

                <span class="nora-hero-eyebrow">
                    Encomenda
                </span>

                <h1 class="nora-section-title mt-2">
                    #<?= (int) $order['id'] ?>
                </h1>

                <p class="nora-section-subtitle">
                    Detalhes da sua encomenda.
                </p>

            </div>

        </div>

    </section>


    <!-- =================================================
         DETALHES
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="row g-4">


                <!-- =================================================
                     PRODUTOS
                     ================================================= -->

                <div class="col-lg-8">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>

                                <span class="nora-hero-eyebrow">
                                    Produtos
                                </span>

                                <h2 class="h4 mt-2 mb-0">
                                    Itens da encomenda
                                </h2>

                            </div>

                            <span class="nora-badge nora-badge-success">
                                <?= htmlspecialchars(
                                    $order['estado']
                                ) ?>
                            </span>

                        </div>


                        <?php foreach ($orderItems as $item): ?>

                            <article
                                class="border-bottom pb-4 mb-4"
                            >

                                <div class="row align-items-center g-3">


                                    <!-- IMAGEM -->

                                    <div class="col-4 col-md-3">

                                        <?php if (!empty($item['imagem'])): ?>

                                            <img
                                                src="/nora/assets/images/<?= htmlspecialchars(
                                                    $item['imagem']
                                                ) ?>"
                                                alt="<?= htmlspecialchars(
                                                    $item['nome']
                                                ) ?>"
                                                class="img-fluid rounded-3"
                                            >

                                        <?php else: ?>

                                            <div
                                                class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                                style="aspect-ratio: 1;"
                                            >
                                                <small class="text-muted">
                                                    NŌRA
                                                </small>
                                            </div>

                                        <?php endif; ?>

                                    </div>


                                    <!-- PRODUTO -->

                                    <div class="col-8 col-md-5">

                                        <h3 class="h5 mb-2">
                                            <?= htmlspecialchars(
                                                $item['nome']
                                            ) ?>
                                        </h3>

                                        <p class="text-muted mb-1">

                                            <?= (int) $item['quantidade'] ?>
                                            ×
                                            € <?= number_format(
                                                $item['preco_unitario'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                        </p>

                                    </div>


                                    <!-- SUBTOTAL -->

                                    <div class="col-md-4 text-md-end">

                                        <small class="text-muted d-block mb-1">
                                            Subtotal
                                        </small>

                                        <strong class="nora-product-price">

                                            € <?= number_format(
                                                $item['subtotal'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                        </strong>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>


                        <?php if (empty($orderItems)): ?>

                            <p class="text-muted mb-0">
                                Não existem itens associados a esta encomenda.
                            </p>

                        <?php endif; ?>


                        <div class="d-flex justify-content-between pt-2">

                            <strong>
                                Total
                            </strong>

                            <strong class="nora-product-price">

                                € <?= number_format(
                                    $order['total'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>

                            </strong>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     INFORMAÇÕES
                     ================================================= -->

                <div class="col-lg-4">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <span class="nora-hero-eyebrow">
                            Entrega
                        </span>

                        <h2 class="h4 mt-2 mb-4">
                            Dados de envio
                        </h2>


                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Destinatário
                            </small>

                            <strong>
                                <?= htmlspecialchars(
                                    $order['nome_destinatario']
                                ) ?>
                            </strong>

                        </div>


                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Morada
                            </small>

                            <strong>
                                <?= htmlspecialchars(
                                    $order['morada']
                                ) ?>
                            </strong>

                        </div>


                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Cidade
                            </small>

                            <strong>
                                <?= htmlspecialchars(
                                    $order['cidade']
                                ) ?>
                            </strong>

                        </div>


                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Código postal
                            </small>

                            <strong>
                                <?= htmlspecialchars(
                                    $order['codigo_postal']
                                ) ?>
                            </strong>

                        </div>


                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                País
                            </small>

                            <strong>
                                <?= htmlspecialchars(
                                    $order['pais']
                                ) ?>
                            </strong>

                        </div>


                        <div class="border-top pt-4">

                            <small class="text-muted d-block mb-1">
                                Data da encomenda
                            </small>

                            <strong>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($order['data'])
                                ) ?>
                            </strong>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>