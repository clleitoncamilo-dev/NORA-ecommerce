<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Encomenda confirmada — NŌRA';

$orderId = $_SESSION['last_order_id'] ?? null;


// =====================================================
// VERIFICAR ENCOMENDA
// =====================================================

if (!$orderId) {

    header('Location: /nora/index.php');

    exit;
}


// =====================================================
// OBTER ENCOMENDA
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


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <section class="nora-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-7">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 text-center">

                        <span class="nora-hero-eyebrow">
                            NŌRA
                        </span>

                        <h1 class="nora-section-title mt-2">
                            Encomenda confirmada.
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Obrigado pela sua compra.
                            A sua encomenda foi registada com sucesso.
                        </p>


                        <div class="border-top border-bottom py-4 my-4">

                            <p class="mb-2">

                                Número da encomenda:

                                <strong>
                                    #<?= (int) $order['id'] ?>
                                </strong>

                            </p>


                            <p class="mb-2">

                                Estado:

                                <strong>
                                    <?= htmlspecialchars($order['estado']) ?>
                                </strong>

                            </p>


                            <p class="mb-0">

                                Total:

                                <strong class="nora-product-price">

                                    € <?= number_format(
                                        $order['total'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </strong>

                            </p>

                        </div>


                        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">

                            <a
                                href="/nora/account/orders.php"
                                class="btn-nora btn-nora-primary"
                            >
                                Ver minhas encomendas
                            </a>


                            <a
                                href="/nora/shop/products.php"
                                class="btn-nora btn-nora-outline"
                            >
                                Continuar a comprar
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