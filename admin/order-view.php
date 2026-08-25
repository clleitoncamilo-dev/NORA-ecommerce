<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';


// =====================================================
// VERIFICAR AUTENTICAÇÃO
// =====================================================

if (!isset($_SESSION['user_id'])) {

    $_SESSION['auth_error'] =
        'É necessário iniciar sessão para aceder a esta área.';

    header('Location: /nora/auth/login.php');

    exit;
}


// =====================================================
// VERIFICAR ADMINISTRADOR
// =====================================================

if (
    !isset($_SESSION['user_type']) ||
    $_SESSION['user_type'] !== 'admin'
) {

    header('Location: /nora/index.php');

    exit;
}


// =====================================================
// OBTER ID DA ENCOMENDA
// =====================================================

$orderId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$orderId) {

    header('Location: orders.php');

    exit;
}


// =====================================================
// PROCURAR ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        oi.id,
        oi.order_id,
        oi.product_id,
        oi.quantidade,
        oi.preco_unitario,
        oi.subtotal,
        p.nome AS produto_nome
    FROM order_items oi
    LEFT JOIN products p
        ON oi.product_id = p.id
    WHERE oi.order_id = :order_id
    ORDER BY oi.id ASC
");

$stmt->execute([
    'order_id' => $orderId
]);

$orderItems = $stmt->fetchAll();

// =====================================================
// VERIFICAR SE EXISTE
// =====================================================

if (!$order) {

    $_SESSION['error'] =
        'A encomenda não foi encontrada.';

    header('Location: orders.php');

    exit;
}


// =====================================================
// PRODUTOS DA ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        oi.id,
        oi.id_do_pedido,
        oi.id_do_produto,
        oi.quantidade,
        oi.preco_unitario,
        oi.subtotal,
        p.nome AS produto_nome
    FROM order_items oi
    LEFT JOIN products p
        ON oi.id_do_produto = p.id
    WHERE oi.id_do_pedido = :order_id
    ORDER BY oi.id ASC
");

$stmt->execute([
    'order_id' => $orderId
]);

$orderItems = $stmt->fetchAll();


// =====================================================
// TÍTULO
// =====================================================

$pageTitle =
    'NŌRA — Encomenda #' . $orderId;


// =====================================================
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">


            <!-- CABEÇALHO -->

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h1 class="nora-section-title mt-2 mb-2">
                        Encomenda #<?= (int) $order['id'] ?>
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Detalhes da encomenda.
                    </p>

                </div>


                <a
                    href="orders.php"
                    class="btn-nora btn-nora-outline"
                >
                    Voltar às encomendas
                </a>

            </div>


            <!-- INFORMAÇÕES DA ENCOMENDA -->

            <div class="row g-4 mb-4">


                <!-- CLIENTE -->

                <div class="col-md-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                        <h2 class="h4 mb-4">
                            Cliente
                        </h2>


                        <?php if (
                            !empty($order['utilizador_nome'])
                        ): ?>

                            <p class="mb-2">

                                <strong>
                                    Nome:
                                </strong>

                                <?= htmlspecialchars(
                                    $order['utilizador_nome']
                                ) ?>

                            </p>


                            <p class="mb-0">

                                <strong>
                                    Email:
                                </strong>

                                <?= htmlspecialchars(
                                    $order['utilizador_email']
                                ) ?>

                            </p>

                        <?php else: ?>

                            <p class="mb-0">

                                <strong>
                                    <?= htmlspecialchars(
                                        $order['nome_destinatario']
                                    ) ?>
                                </strong>

                            </p>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- ESTADO -->

                <div class="col-md-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                        <h2 class="h4 mb-4">
                            Estado da encomenda
                        </h2>


                        <?php

                        $statusClass = 'bg-secondary';

                        switch ($order['estado']) {

                            case 'Pendente':
                                $statusClass = 'bg-warning text-dark';
                                break;

                            case 'Pago':
                                $statusClass = 'bg-info text-dark';
                                break;

                            case 'Em processamento':
                                $statusClass = 'bg-primary';
                                break;

                            case 'Enviado':
                                $statusClass = 'bg-dark';
                                break;

                            case 'Entregue':
                                $statusClass = 'bg-success';
                                break;

                            case 'Cancelado':
                                $statusClass = 'bg-danger';
                                break;
                        }

                        ?>

                        <span
                            class="badge <?= $statusClass ?>"
                        >
                            <?= htmlspecialchars(
                                $order['estado']
                            ) ?>
                        </span>


                        <p class="mt-3 mb-0">

                            <strong>
                                Data:
                            </strong>

                            <?= date(
                                'd/m/Y H:i',
                                strtotime($order['data'])
                            ) ?>

                        </p>

                    </div>

                </div>


            </div>


            <!-- MORADA -->

            <div class="bg-white rounded-4 shadow-sm p-4 mb-4">

                <h2 class="h4 mb-4">
                    Morada de entrega
                </h2>


                <p class="mb-1">

                    <strong>
                        <?= htmlspecialchars(
                            $order['nome_destinatario']
                        ) ?>
                    </strong>

                </p>


                <p class="mb-1">

                    <?= htmlspecialchars(
                        $order['morada']
                    ) ?>

                </p>


                <p class="mb-1">

                    <?= htmlspecialchars(
                        $order['codigo_postal']
                    ) ?>

                    <?= htmlspecialchars(
                        $order['cidade']
                    ) ?>

                </p>


                <p class="mb-0">

                    <?= htmlspecialchars(
                        $order['pais']
                    ) ?>

                </p>

            </div>


            <!-- PRODUTOS -->

            <div class="bg-white rounded-4 shadow-sm p-4">

                <h2 class="h4 mb-4">
                    Produtos da encomenda
                </h2>


                <?php if (!empty($orderItems)): ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>
                                        Produto
                                    </th>

                                    <th>
                                        Quantidade
                                    </th>

                                    <th>
                                        Preço unitário
                                    </th>

                                    <th>
                                        Subtotal
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach (
                                    $orderItems as $item
                                ): ?>

                                    <tr>

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $item['produto_nome']
                                                        ?? 'Produto removido'
                                                ) ?>

                                            </strong>

                                        </td>


                                        <td>

                                            <?= (int) $item['quantidade'] ?>

                                        </td>


                                        <td>

                                            <?= number_format(
                                                (float) $item['preco_unitario'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                            €

                                        </td>


                                        <td>

                                            <strong>

                                                <?= number_format(
                                                    (float) $item['subtotal'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                                €

                                            </strong>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                <?php else: ?>

                    <div class="alert alert-light mb-0">

                        Não existem produtos associados
                        a esta encomenda.

                    </div>

                <?php endif; ?>


                <!-- TOTAL -->

                <div class="border-top mt-4 pt-4 text-end">

                    <span class="fs-5">
                        Total:
                    </span>

                    <strong class="fs-4 ms-2">

                        <?= number_format(
                            (float) $order['total'],
                            2,
                            ',',
                            '.'
                        ) ?>

                        €

                    </strong>

                </div>


Erro fatal : Exceção PDOException não capturada: SQLSTATE[42S22]: Coluna não encontrada: 1054 Coluna desconhecida 'o.nome_destinatário' na lista de campos em C:\xampp\htdocs\nora\admin\order-view.php:83 Rastreamento da pilha: #0 C:\xampp\htdocs\nora\admin\order-view.php(83): PDOStatement->execute(Array) #1 {main} lançado em C:\xampp\htdocs\nora\admin\order-view.php na linha 83
            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>