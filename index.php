<?php

require_once __DIR__ . '/config/database.php';

$pageTitle = 'NŌRA — Better care. Happier pets.';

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
        c.nome AS categoria_nome
    FROM products p
    INNER JOIN categories c
        ON p.categoria_id = c.id
    WHERE p.destaque = 1
      AND p.stock > 0
    ORDER BY p.data_criacao DESC
    LIMIT 4
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$featuredProducts = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

?>

<main>

    <section class="nora-hero">

        <div class="container">

            <div class="nora-hero-content">

                <span class="nora-hero-eyebrow">
                    Pet Care Premium
                </span>

                <h1 class="nora-hero-title">
                    Better care.<br>
                    Happier pets.
                </h1>

                <p class="nora-hero-text">
                    Produtos cuidadosamente selecionados
                    para tornar cada momento com o seu
                    companheiro ainda melhor.
                </p>

                <div class="d-flex gap-3 flex-wrap mt-4">

                    <a
                        href="/nora/shop/products.php"
                        class="btn-nora btn-nora-primary"
                    >
                        Explorar produtos
                    </a>

                    <a
                        href="#universos"
                        class="btn-nora btn-nora-outline"
                    >
                        Descobrir NŌRA
                    </a>

                </div>

            </div>

        </div>

    </section>


    <section
        id="universos"
        class="nora-section"
    >

        <div class="container">

            <div class="text-center mb-5">

                <span class="nora-hero-eyebrow">
                    NŌRA
                </span>

                <h2 class="nora-section-title mt-2">
                    Encontre o universo do seu companheiro.
                </h2>

                <p class="nora-section-subtitle mx-auto">
                    Cuidados, conforto e acessórios selecionados
                    para cães e gatos.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6">

                    <div
                        class="nora-category-card"
                        style="background-image: url('/nora/assets/images/nora-dogs.jpg');"
                    >

                        <div class="nora-category-content">

                            <h3>
                                Para cães
                            </h3>

                            <p>
                                Passeio, conforto, brincadeira
                                e muito mais.
                            </p>

                            <a
                                href="/nora/shop/products.php?animal=dog"
                                class="btn-nora btn-nora-outline"
                            >
                                Explorar cães
                            </a>

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div
                        class="nora-category-card"
                        style="background-image: url('/nora/assets/images/nora-cats.jpg');"
                    >

                        <div class="nora-category-content">

                            <h3>
                                Para gatos
                            </h3>

                            <p>
                                Conforto, diversão e cuidados
                                para os pequenos exploradores.
                            </p>

                            <a
                                href="/nora/shop/products.php?animal=cat"
                                class="btn-nora btn-nora-outline"
                            >
                                Explorar gatos
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="nora-section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-end mb-5">

            <div>

                <span class="nora-hero-eyebrow">
                    Seleção NŌRA
                </span>

                <h2 class="nora-section-title mt-2 mb-2">
                    Produtos em destaque
                </h2>

                <p class="nora-section-subtitle mb-0">
                    Alguns dos favoritos da nossa coleção.
                </p>

            </div>

            <a
                href="/nora/shop/products.php"
                class="btn-nora btn-nora-outline d-none d-md-inline-flex"
            >
                Ver todos
            </a>

        </div>


        <?php if (!empty($featuredProducts)): ?>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

                <?php foreach ($featuredProducts as $product): ?>

                    <?php require __DIR__ . '/components/product-card.php'; ?>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="alert alert-light">
                De momento não existem produtos em destaque.
            </div>

        <?php endif; ?>


        <div class="text-center mt-4 d-md-none">

            <a
                href="/nora/shop/products.php"
                class="btn-nora btn-nora-outline"
            >
                Ver todos os produtos
            </a>

        </div>

    </div>

</section>

</main>


<?php

require_once __DIR__ . '/includes/footer.php';

?>