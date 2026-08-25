<?php

if (!isset($product)) {
    return;
}

$productName = htmlspecialchars($product['nome']);
$productDescription = htmlspecialchars($product['descricao']);
$productPrice = number_format($product['preco'], 2, ',', '.');
$productImage = htmlspecialchars($product['imagem'] ?? '');
$productCategory = htmlspecialchars($product['categoria_nome'] ?? '');
$productAnimal = htmlspecialchars($product['animal']);

?>

<div class="col">

    <article class="nora-product-card">

        <a
            href="/nora/shop/product.php?id=<?= (int) $product['id'] ?>"
            class="d-block"
        >

            <?php if (!empty($productImage)): ?>

                <img
                    src="/nora/assets/images/<?= $productImage ?>"
                    alt="<?= $productName ?>"
                    class="nora-product-image"
                >

            <?php else: ?>

                <div class="nora-product-image d-flex align-items-center justify-content-center">
                    <span class="text-muted">
                        Imagem brevemente disponível
                    </span>
                </div>

            <?php endif; ?>

        </a>


        <div class="nora-product-content">

            <span class="nora-product-category">
                <?= $productCategory ?>
            </span>

            <h3 class="nora-product-name">
                <a
                    href="/nora/shop/product.php?id=<?= (int) $product['id'] ?>"
                >
                    <?= $productName ?>
                </a>
            </h3>

            <p class="small text-muted mb-3">
                <?= mb_strimwidth($productDescription, 0, 90, '...') ?>
            </p>

            <div class="d-flex justify-content-between align-items-center">

                <span class="nora-product-price">
                    € <?= $productPrice ?>
                </span>

                <span class="nora-badge nora-badge-success">
                    <?= $productAnimal === 'both' ? 'Cães & Gatos' : ($productAnimal === 'dog' ? 'Cães' : 'Gatos') ?>
                </span>

            </div>

        </div>

    </article>

</div>