<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Checkout — NŌRA';



// =====================================================
// UTILIZADOR
// =====================================================

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT
        id,
        nome,
        email
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $userId
]);

$user = $stmt->fetch();


if (!$user) {

    $_SESSION = [];

    header('Location: /nora/auth/login.php');

    exit;
}


// =====================================================
// CARRINHO
// =====================================================

$cart = $_SESSION['cart'] ?? [];

$cartProducts = [];

$subtotal = 0;


if (!empty($cart)) {

    $productIds = array_keys($cart);

    $placeholders = implode(
        ',',
        array_fill(0, count($productIds), '?')
    );


    $stmt = $pdo->prepare("
        SELECT
            id,
            nome,
            preco,
            imagem,
            stock
        FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($productIds);

    $products = $stmt->fetchAll();


    foreach ($products as $product) {

        $productId = (int) $product['id'];

        $quantity = (int) ($cart[$productId] ?? 0);


        if ($quantity < 1) {
            continue;
        }


        // Garantir quantidade dentro do stock

        if ($quantity > (int) $product['stock']) {

            $quantity = (int) $product['stock'];
        }


        $price = (float) $product['preco'];

        $itemSubtotal = $price * $quantity;

        $subtotal += $itemSubtotal;


        $cartProducts[] = [
            'id' => $productId,
            'nome' => $product['nome'],
            'preco' => $price,
            'quantidade' => $quantity,
            'subtotal' => $itemSubtotal
        ];
    }
}


// =====================================================
// CARRINHO VAZIO
// =====================================================

if (empty($cartProducts)) {

    header('Location: /nora/cart/cart.php');

    exit;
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


    <!-- =================================================
         CABEÇALHO
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <span class="nora-hero-eyebrow">
                NŌRA
            </span>

            <h1 class="nora-section-title mt-2">
                Finalizar compra
            </h1>

            <p class="nora-section-subtitle">
                Falta pouco para concluir a sua encomenda.
            </p>

        </div>

    </section>


    <!-- =================================================
         CHECKOUT
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="row g-5">


                <!-- =================================================
                     DADOS DE ENVIO
                     ================================================= -->

                <div class="col-lg-7">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <span class="nora-hero-eyebrow">
                            Entrega
                        </span>

                        <h2 class="h4 mt-2 mb-4">
                            Dados de envio
                        </h2>


                        <form
                            action="/nora/checkout/process-order.php"
                            method="POST"
                        >


                            <!-- NOME -->

                            <div class="mb-4">

                                <label
                                    for="nome_destinatario"
                                    class="form-label"
                                >
                                    Nome do destinatário
                                </label>

                                <input
                                    type="text"
                                    id="nome_destinatario"
                                    name="nome_destinatario"
                                    class="form-control nora-form-control"
                                    value="<?= htmlspecialchars($user['nome']) ?>"
                                    maxlength="150"
                                    autocomplete="name"
                                    required
                                >

                            </div>


                            <!-- MORADA -->

                            <div class="mb-4">

                                <label
                                    for="morada"
                                    class="form-label"
                                >
                                    Morada
                                </label>

                                <input
                                    type="text"
                                    id="morada"
                                    name="morada"
                                    class="form-control nora-form-control"
                                    maxlength="255"
                                    autocomplete="street-address"
                                    required
                                >

                            </div>


                            <div class="row g-3">


                                <!-- CIDADE -->

                                <div class="col-md-7">

                                    <label
                                        for="cidade"
                                        class="form-label"
                                    >
                                        Cidade
                                    </label>

                                    <input
                                        type="text"
                                        id="cidade"
                                        name="cidade"
                                        class="form-control nora-form-control"
                                        maxlength="100"
                                        autocomplete="address-level2"
                                        required
                                    >

                                </div>


                                <!-- CÓDIGO POSTAL -->

                                <div class="col-md-5">

                                    <label
                                        for="codigo_postal"
                                        class="form-label"
                                    >
                                        Código postal
                                    </label>

                                    <input
                                        type="text"
                                        id="codigo_postal"
                                        name="codigo_postal"
                                        class="form-control nora-form-control"
                                        maxlength="20"
                                        autocomplete="postal-code"
                                        required
                                    >

                                </div>

                            </div>


                            <!-- PAÍS -->

                            <div class="mb-4 mt-3">

                                <label
                                    for="pais"
                                    class="form-label"
                                >
                                    País
                                </label>

                                <input
                                    type="text"
                                    id="pais"
                                    name="pais"
                                    class="form-control nora-form-control"
                                    value="Portugal"
                                    maxlength="100"
                                    autocomplete="country-name"
                                    required
                                >

                            </div>


                            <div class="border-top pt-4 mt-4">

                                <p class="small text-muted mb-0">
                                    O pagamento será apresentado
                                    numa etapa própria após a criação
                                    da encomenda.
                                </p>

                            </div>


                            <button
                                type="submit"
                                class="btn-nora btn-nora-primary w-100 mt-4"
                            >
                                Confirmar encomenda
                            </button>


                        </form>

                    </div>

                </div>


                <!-- =================================================
                     RESUMO
                     ================================================= -->

                <div class="col-lg-5">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <span class="nora-hero-eyebrow">
                            Resumo
                        </span>

                        <h2 class="h4 mt-2 mb-4">
                            A sua encomenda
                        </h2>


                        <?php foreach ($cartProducts as $item): ?>

                            <div class="d-flex justify-content-between gap-3 mb-3">

                                <div>

                                    <strong class="d-block">
                                        <?= htmlspecialchars($item['nome']) ?>
                                    </strong>

                                    <small class="text-muted">
                                        <?= $item['quantidade'] ?>
                                        ×
                                        € <?= number_format(
                                            $item['preco'],
                                            2,
                                            ',',
                                            '.'
                                        ) ?>
                                    </small>

                                </div>


                                <span class="text-nowrap">

                                    € <?= number_format(
                                        $item['subtotal'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>

                                </span>

                            </div>

                        <?php endforeach; ?>


                        <hr class="my-4">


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


                        <div class="d-flex justify-content-between mt-3">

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


                    </div>

                </div>


            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>