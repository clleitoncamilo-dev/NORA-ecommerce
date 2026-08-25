<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'As minhas encomendas — NŌRA';


// =====================================================
// UTILIZADOR
// =====================================================

$userId = (int) $_SESSION['user_id'];


// =====================================================
// OBTER ENCOMENDAS
// =====================================================

$stmt = $pdo->prepare("
    SELECT
    id,
    data,
    estado,
    total
    FROM orders
    WHERE user_id = :user_id
    ORDER BY id DESC
");

$stmt->execute([
    'user_id' => $userId
]);

$orders = $stmt->fetchAll();


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <!-- =================================================
         CABEÇALHO
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <span class="nora-hero-eyebrow">
                Compras
            </span>

            <h1 class="nora-section-title mt-2">
                As minhas encomendas
            </h1>

            <p class="nora-section-subtitle">
                Consulte o histórico das suas compras na NŌRA.
            </p>

        </div>

    </section>


    <!-- =================================================
         LISTA DE ENCOMENDAS
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <?php if (!empty($orders)): ?>

                <div class="row g-4">

                    <?php foreach ($orders as $order): ?>

                        <div class="col-12">

                            <article
                                class="bg-white rounded-4 shadow-sm p-4"
                            >

                                <div class="row align-items-center g-4">


                                    <!-- NÚMERO -->

                                    <div class="col-md-3">

                                        <span class="nora-hero-eyebrow">
                                            Encomenda
                                        </span>

                                        <h2 class="h5 mt-2 mb-0">
                                            #<?= (int) $order['id'] ?>
                                        </h2>

                                    </div>


                                    <!-- DATA -->

                                    <div class="col-md-3">

                                        <small class="text-muted d-block mb-1">
                                            Data
                                        </small>

                                        <strong>
                                            <?= date(
                                                'd/m/Y H:i',
                                                strtotime($order['data'])
                                            ) ?>
                                        </strong>

                                    </div>


                                    <!-- ESTADO -->

                                    <div class="col-md-3">

                                        <small class="text-muted d-block mb-1">
                                            Estado
                                        </small>

                                        <span class="nora-badge nora-badge-success">
                                            <?= htmlspecialchars(
                                                $order['estado']
                                            ) ?>
                                        </span>

                                    </div>


                                    <!-- TOTAL -->

                                    <div class="col-md-3">

                                        <small class="text-muted d-block mb-1">
                                            Total
                                        </small>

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


                                <!-- AÇÃO -->

                                <div class="border-top mt-4 pt-4">

                                    <a
                                        href="/nora/account/order-details.php?id=<?= (int) $order['id'] ?>"
                                        class="btn-nora btn-nora-outline"
                                    >
                                        Ver detalhes
                                    </a>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <!-- =================================================
                     SEM ENCOMENDAS
                     ================================================= -->

                <div class="bg-white rounded-4 shadow-sm p-5 text-center">

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h2 class="h4 mt-2">
                        Ainda não existem encomendas.
                    </h2>

                    <p class="text-muted mb-4">
                        Quando fizer uma compra, ela aparecerá aqui.
                    </p>

                    <a
                        href="/nora/shop/products.php"
                        class="btn-nora btn-nora-primary"
                    >
                        Explorar produtos
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>