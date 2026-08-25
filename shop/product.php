<?php

require_once __DIR__ . '/../config/database.php';


// =====================================================
// VALIDAR ID DO PRODUTO
// =====================================================

$productId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    http_response_code(404);
    exit('Produto não encontrado.');
}


// =====================================================
// OBTER PRODUTO
// =====================================================

$sql = "
    SELECT
        p.id,
        p.nome,
        p.descricao,
        p.preco,
        p.imagem,
        p.stock,
        p.animal,
        p.destaque,
        c.id AS categoria_id,
        c.nome AS categoria_nome
    FROM products p
    INNER JOIN categories c
        ON p.categoria_id = c.id
    WHERE p.id = :product_id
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
    http_response_code(404);

    $pageTitle = 'Produto não encontrado — NŌRA';

    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';

    ?>

    <main>

        <section class="nora-section">

            <div class="container text-center">

                <span class="nora-hero-eyebrow">
                    NŌRA Shop
                </span>

                <h1 class="nora-section-title mt-2">
                    Produto não encontrado.
                </h1>

                <p class="text-muted mb-4">
                    O produto que procura pode ter sido removido
                    ou já não está disponível.
                </p>

                <a
                    href="/nora/shop/products.php"
                    class="btn-nora btn-nora-primary"
                >
                    Voltar à loja
                </a>

            </div>

        </section>

    </main>

    <?php

    require_once __DIR__ . '/../includes/footer.php';

    exit;
}


// =====================================================
// DADOS PARA APRESENTAÇÃO
// =====================================================

$pageTitle = $product['nome'] . ' — NŌRA';

$productName = htmlspecialchars($product['nome']);
$productDescription = nl2br(
    htmlspecialchars($product['descricao'])
);

$productImage = htmlspecialchars(
    $product['imagem'] ?? ''
);

$productCategory = htmlspecialchars(
    $product['categoria_nome']
);

$productAnimal = $product['animal'];

$productPrice = number_format(
    $product['preco'],
    2,
    ',',
    '.'
);

$stock = (int) $product['stock'];


// Texto do animal

$animalLabel = match ($productAnimal) {

    'dog' => 'Cães',

    'cat' => 'Gatos',

    'both' => 'Cães & Gatos',

    default => 'Pets'

};


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <!-- =================================================
         PRODUTO
         ================================================= -->

    <section class="nora-section">

        <div class="container">

            <div class="row g-5 align-items-center">


                <!-- IMAGEM -->

                <div class="col-lg-6">

                    <?php if (!empty($productImage)): ?>

                        <div class="bg-white rounded-4 overflow-hidden shadow-sm">

                            <img
                                src="/nora/assets/images/<?= $productImage ?>"
                                alt="<?= $productName ?>"
                                class="img-fluid w-100"
                            >

                        </div>

                    <?php else: ?>

                        <div
                            class="d-flex align-items-center justify-content-center bg-white rounded-4 shadow-sm"
                            style="min-height: 500px;"
                        >

                            <span class="text-muted">
                                Imagem brevemente disponível
                            </span>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- INFORMAÇÕES -->

                <div class="col-lg-6">

                    <span class="nora-hero-eyebrow">
                        <?= $productCategory ?>
                    </span>


                    <h1 class="display-4 mt-3 mb-3">
                        <?= $productName ?>
                    </h1>


                    <div class="mb-4">

                        <span class="nora-product-price fs-3">
                            € <?= $productPrice ?>
                        </span>

                    </div>


                    <p class="text-muted mb-4">
                        <?= $productDescription ?>
                    </p>


                    <!-- ANIMAL -->

                    <div class="mb-3">

                        <span class="nora-badge nora-badge-success">
                            <?= $animalLabel ?>
                        </span>

                    </div>


                    <!-- STOCK -->

                    <?php if ($stock > 0): ?>

                        <div class="mb-4">

                            <span class="nora-badge nora-badge-success">
                                Disponível
                            </span>

                            <?php if ($stock <= 5): ?>

                                <small class="text-muted ms-2">
                                    Apenas <?= $stock ?> disponíveis
                                </small>

                            <?php endif; ?>

                        </div>

                    <?php else: ?>

                        <div class="mb-4">

                            <span class="nora-badge nora-badge-error">
                                Indisponível
                            </span>

                        </div>

                    <?php endif; ?>


                    <!-- AÇÕES -->

                    <?php if ($stock > 0): ?>

                        <form
                            action="/nora/cart/add.php"
                            method="POST"
                            class="mt-4"
                        >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= (int) $product['id'] ?>"
                            >


                            <div class="row g-3 align-items-end">

                                <div class="col-sm-4">

                                    <label
                                        for="quantity"
                                        class="form-label"
                                    >
                                        Quantidade
                                    </label>

                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        class="form-control nora-form-control"
                                        value="1"
                                        min="1"
                                        max="<?= $stock ?>"
                                        required
                                    >

                                    <small
                                        id="quantityFeedback"
                                        class="form-text"
                                    >
                                        1 unidade selecionada.
                                    </small>

                                </div>


                                <div class="col-sm-8">

                                    <button
                                        type="submit"
                                        class="btn-nora btn-nora-primary w-100"
                                    >
                                        Adicionar ao carrinho
                                    </button>

                                </div>

                            </div>

                        </form>

                    <?php else: ?>

                        <button
                            type="button"
                            class="btn-nora btn-nora-outline"
                            disabled
                        >
                            Produto indisponível
                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>