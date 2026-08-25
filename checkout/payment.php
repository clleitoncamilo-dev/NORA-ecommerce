<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Pagamento — NŌRA';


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
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-7">


                    <!-- CABEÇALHO -->

                    <div class="text-center mb-5">

                        <span class="nora-hero-eyebrow">
                            NŌRA
                        </span>

                        <h1 class="nora-section-title mt-2">
                            Pagamento
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Conclua o pagamento da sua encomenda.
                        </p>

                    </div>


                    <!-- PAGAMENTO -->

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">


                        <div class="text-center mb-4">

                            <span class="text-muted">
                                Encomenda
                            </span>

                            <h2 class="h3 mt-1">
                                #<?= (int) $order['id'] ?>
                            </h2>

                        </div>


                        <div class="border-top border-bottom py-4 mb-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="fs-5">
                                    Total a pagar
                                </span>

                                <strong class="fs-3 nora-product-price">

                                    € <?= number_format(
                                        (float) $order['total'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </strong>

                            </div>

                        </div>


                        <div class="alert alert-light">

                            <strong>
                                Pagamento de teste
                            </strong>

                            <p class="mb-0 mt-2">
                                Esta é uma etapa de pagamento
                                simulada para testar o funcionamento
                                da loja.
                            </p>

                        </div>


                        <form
                            action="/nora/checkout/process-payment.php"
                            method="POST"
                        >

                            <button
                                type="submit"
                                class="btn-nora btn-nora-primary w-100"
                            >
                                Pagar encomenda
                            </button>

                        </form>


                        <div class="text-center mt-3">

                            <a
                                href="/nora/account/orders.php"
                                class="btn-nora btn-nora-outline"
                            >
                                Voltar às minhas encomendas
                            </a>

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