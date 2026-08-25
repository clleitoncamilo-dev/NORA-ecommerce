<?php

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Shop — NŌRA';


// =====================================================
// FILTROS
// =====================================================

$search = trim($_GET['search'] ?? '');
$animal = $_GET['animal'] ?? '';
$categoryId = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'recent';


// =====================================================
// CONSULTA BASE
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
        p.data_criacao,
        c.nome AS categoria_nome
    FROM products p
    INNER JOIN categories c
        ON p.categoria_id = c.id
    WHERE 1 = 1
";

$params = [];


// =====================================================
// PESQUISA
// =====================================================

if ($search !== '') {

    $sql .= "
        AND (
            p.nome LIKE :search
            OR p.descricao LIKE :search
        )
    ";

    $params['search'] = '%' . $search . '%';
}


// =====================================================
// FILTRO POR ANIMAL
// =====================================================

if (in_array($animal, ['dog', 'cat'], true)) {

    $sql .= "
        AND (
            p.animal = :animal
            OR p.animal = 'both'
        )
    ";

    $params['animal'] = $animal;
}


// =====================================================
// FILTRO POR CATEGORIA
// =====================================================

if ($categoryId !== '' && ctype_digit($categoryId)) {

    $sql .= "
        AND p.categoria_id = :category
    ";

    $params['category'] = (int) $categoryId;
}


// =====================================================
// ORDENAÇÃO
// =====================================================

switch ($sort) {

    case 'name_asc':
        $sql .= " ORDER BY p.nome ASC";
        break;

    case 'price_asc':
        $sql .= " ORDER BY p.preco ASC";
        break;

    case 'price_desc':
        $sql .= " ORDER BY p.preco DESC";
        break;

    case 'recent':
    default:
        $sql .= " ORDER BY p.data_criacao DESC";
        break;
}


// =====================================================
// EXECUTAR CONSULTA
// =====================================================

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll();


// =====================================================
// CATEGORIAS
// =====================================================

$categoryStmt = $pdo->query("
    SELECT id, nome
    FROM categories
    ORDER BY nome ASC
");

$categories = $categoryStmt->fetchAll();


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <!-- =================================================
         HEADER DA SHOP
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <span class="nora-hero-eyebrow">
                NŌRA Shop
            </span>

            <h1 class="nora-section-title mt-2 mb-3">
                Encontre algo especial.
            </h1>

            <p class="nora-section-subtitle">
                Produtos selecionados para o conforto,
                cuidado e felicidade do seu companheiro.
            </p>

        </div>

    </section>


    <!-- =================================================
         FILTROS
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <form
                method="GET"
                action="products.php"
                class="p-4 bg-white rounded-4 shadow-sm"
            >

                <div class="row g-3 align-items-end">

                    <!-- Pesquisa -->

                    <div class="col-lg-4">

                        <label
                            for="search"
                            class="form-label"
                        >
                            Pesquisar
                        </label>

                        <input
                            type="search"
                            class="form-control nora-form-control"
                            id="search"
                            name="search"
                            placeholder="Ex.: cama, brinquedo..."
                            value="<?= htmlspecialchars($search) ?>"
                        >

                    </div>


                    <!-- Animal -->

                    <div class="col-md-4 col-lg-2">

                        <label
                            for="animal"
                            class="form-label"
                        >
                            Animal
                        </label>

                        <select
                            class="form-select nora-form-control"
                            id="animal"
                            name="animal"
                        >

                            <option value="">
                                Todos
                            </option>

                            <option
                                value="dog"
                                <?= $animal === 'dog' ? 'selected' : '' ?>
                            >
                                Cães
                            </option>

                            <option
                                value="cat"
                                <?= $animal === 'cat' ? 'selected' : '' ?>
                            >
                                Gatos
                            </option>

                        </select>

                    </div>


                    <!-- Categoria -->

                    <div class="col-md-4 col-lg-3">

                        <label
                            for="category"
                            class="form-label"
                        >
                            Categoria
                        </label>

                        <select
                            class="form-select nora-form-control"
                            id="category"
                            name="category"
                        >

                            <option value="">
                                Todas
                            </option>

                            <?php foreach ($categories as $category): ?>

                                <option
                                    value="<?= (int) $category['id'] ?>"
                                    <?= (string) $categoryId === (string) $category['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($category['nome']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Ordenação -->

                    <div class="col-md-4 col-lg-2">

                        <label
                            for="sort"
                            class="form-label"
                        >
                            Ordenar
                        </label>

                        <select
                            class="form-select nora-form-control"
                            id="sort"
                            name="sort"
                        >

                            <option
                                value="recent"
                                <?= $sort === 'recent' ? 'selected' : '' ?>
                            >
                                Mais recentes
                            </option>

                            <option
                                value="name_asc"
                                <?= $sort === 'name_asc' ? 'selected' : '' ?>
                            >
                                Nome A-Z
                            </option>

                            <option
                                value="price_asc"
                                <?= $sort === 'price_asc' ? 'selected' : '' ?>
                            >
                                Preço: menor
                            </option>

                            <option
                                value="price_desc"
                                <?= $sort === 'price_desc' ? 'selected' : '' ?>
                            >
                                Preço: maior
                            </option>

                        </select>

                    </div>


                    <!-- Botão -->

                    <div class="col-lg-1">

                        <button
                            type="submit"
                            class="btn-nora btn-nora-primary w-100"
                        >
                            Filtrar
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </section>


    <!-- =================================================
         PRODUTOS
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <p class="mb-0 text-muted">

                    <?= count($products) ?>

                    <?= count($products) === 1 ? 'produto encontrado' : 'produtos encontrados' ?>

                </p>

            </div>


            <?php if (!empty($products)): ?>

                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

                    <?php foreach ($products as $product): ?>

                        <?php require __DIR__ . '/../components/product-card.php'; ?>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <h2 class="h4">
                        Não encontramos produtos.
                    </h2>

                    <p class="text-muted">
                        Experimente alterar os seus filtros.
                    </p>

                    <a
                        href="products.php"
                        class="btn-nora btn-nora-outline"
                    >
                        Limpar filtros
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>