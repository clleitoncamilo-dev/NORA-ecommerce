<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Carrinho — NŌRA';


// =====================================================
// CARRINHO
// =====================================================

$cart = $_SESSION['cart'] ?? [];

$cartProducts = [];
$subtotal = 0;


// =====================================================
// OBTER PRODUTOS DO CARRINHO
// =====================================================

if (!empty($cart)) {

    $productIds = array_keys($cart);

    $placeholders = implode(
        ',',
        array_fill(0, count($productIds), '?')
    );

    $sql = "
        SELECT
            id,
            nome,
            preco,
            imagem,
            stock
        FROM products
        WHERE id IN ($placeholders)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($productIds);

    $products = $stmt->fetchAll();


    foreach ($products as $product) {

        $productId = (int) $product['id'];

        $quantity = (int) ($cart[$productId] ?? 0);

        if ($quantity < 1) {
            continue;
        }


        // Garantir que a quantidade não ultrapassa o stock

        if ($quantity > (int) $product['stock']) {

            $quantity = (int) $product['stock'];

            $_SESSION['cart'][$productId] = $quantity;
        }


        $itemSubtotal =
            (float) $product['preco'] * $quantity;


        $subtotal += $itemSubtotal;


        $cartProducts[] = [
            'id' => $productId,
            'nome' => $product['nome'],
            'preco' => (float) $product['preco'],
            'imagem' => $product['imagem'],
            'stock' => (int) $product['stock'],
            'quantidade' => $quantity,
            'subtotal' => $itemSubtotal
        ];
    }
}


// =====================================================
// ENVIO
// =====================================================

$shipping = 0;

if ($subtotal > 0 && $subtotal < 50) {
    $shipping = 4.90;
}


$total = $subtotal + $shipping;


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <section class="nora-section">

        <div class="container">

            <span class="nora-hero-eyebrow">
                NŌRA
            </span>

            <h1 class="nora-section-title mt-2 mb-5">
                O seu carrinho
            </h1>


            <?php if (!empty($cartProducts)): ?>

                <div class="row g-5">


                    <!-- PRODUTOS -->

                    <div class="col-lg-8">

                        <?php foreach ($cartProducts as $item): ?>

                            <article
                                class="bg-white rounded-4 shadow-sm p-3 mb-3"
                            >

                                <div class="row align-items-center g-3">


                                    <!-- IMAGEM -->

                                    <div class="col-4 col-md-3">

                                        <?php if (!empty($item['imagem'])): ?>

                                            <img
                                                src="/nora/assets/images/<?= htmlspecialchars($item['imagem']) ?>"
                                                alt="<?= htmlspecialchars($item['nome']) ?>"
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


                                    <!-- INFORMAÇÕES -->

                                    <div class="col-8 col-md-5">

                                        <h2 class="h5 mb-2">

                                            <?= htmlspecialchars($item['nome']) ?>

                                        </h2>

                                        <p class="text-muted mb-0">

                                            € <?= number_format(
                                                $item['preco'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                        </p>

                                    </div>


                                    <!-- QUANTIDADE -->

                                    <div class="col-md-4">

                                        <form
                                            action="/nora/cart/update.php"
                                            method="POST"
                                            class="d-flex gap-2 align-items-end"
                                        >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= $item['id'] ?>"
                                            >

                                            <div>

                                                <label
                                                    for="quantity-<?= $item['id'] ?>"
                                                    class="form-label small"
                                                >
                                                    Quantidade
                                                </label>

                                                <input
                                                    type="number"
                                                    id="quantity-<?= $item['id'] ?>"
                                                    name="quantity"
                                                    value="<?= $item['quantidade'] ?>"
                                                    min="1"
                                                    max="<?= $item['stock'] ?>"
                                                    class="form-control nora-form-control"
                                                    style="max-width: 90px;"
                                                >

                                            </div>


                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-secondary"
                                            >
                                                Atualizar
                                            </button>

                                        </form>


                                        <form
                                            action="/nora/cart/remove.php"
                                            method="POST"
                                            class="mt-2"
                                        >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= $item['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-link text-danger p-0"
                                            >
                                                Remover
                                            </button>

                                        </form>

                                    </div>

                                </div>


                                <div
                                    class="text-end border-top mt-3 pt-3"
                                >

                                    <strong>

                                        Subtotal:

                                        € <?= number_format(
                                            $item['subtotal'],
                                            2,
                                            ',',
                                            '.'
                                        ) ?>

                                    </strong>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>


                    <!-- RESUMO -->

                    <div class="col-lg-4">

                        <div class="bg-white rounded-4 shadow-sm p-4">

                            <h2 class="h4 mb-4">
                                Resumo
                            </h2>


                            <div class="d-flex justify-content-between mb-2">

                                <span>
                                    Subtotal
                                </span>

                                <span>
                                    € <?= number_format(
                                        $subtotal,
                                        2,
                                        ',',
                                        '.'
                                    ) ?>
                                </span>


                            </div>


                            <div class="d-flex justify-content-between mb-3">

                                <span>
                                    Envio
                                </span>

                                <span>

                                    <?php if ($shipping === 0): ?>

                                        Grátis

                                    <?php else: ?>

                                        € <?= number_format(
                                            $shipping,
                                            2,
                                            ',',
                                            '.'
                                        ) ?>

                                    <?php endif; ?>

                                </span>

                            </div>


                            <hr>


                            <div
                                class="d-flex justify-content-between mb-4"
                            >

                                <strong>
                                    Total
                                </strong>

                                <strong class="nora-product-price">

                                    € <?= number_format(
                                        $total,
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </strong>

                            </div>


                            <a
                                href="/nora/checkout/checkout.php"
                                class="btn-nora btn-nora-primary w-100"
                            >
                                Ir para checkout
                            </a>


                            <a
                                href="/nora/shop/products.php"
                                class="btn-nora btn-nora-outline w-100 mt-2"
                            >
                                Continuar a comprar
                            </a>

                           
                        </div>

                    </div>

                </div>

                       <?php else: ?>

                <div class="text-center py-5">

                    <h2 class="h4">
                        O seu carrinho está vazio.
                    </h2>

                    <p class="text-muted mb-4">
                        Ainda não escolheu nenhum produto.
                    </p>

                    <a
                        href="/nora/shop/products.php"
                        class="btn-nora btn-nora-primary"
                    >
                        Explorar produtos
                    </a>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 OLLIE
                 ================================================= -->

            <div class="mt-5">

                <?php require __DIR__ . '/../components/ollie.php'; ?>

            </div>
        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>