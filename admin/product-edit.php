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
// OBTER ID DO PRODUTO
// =====================================================

$productId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$productId) {

    header('Location: products.php');

    exit;
}


// =====================================================
// OBTER PRODUTO
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        nome,
        descricao,
        preco,
        imagem,
        stock,
        animal,
        destaque,
        categoria_id
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $productId
]);

$product = $stmt->fetch();


// =====================================================
// VERIFICAR SE EXISTE
// =====================================================

if (!$product) {

    header('Location: products.php');

    exit;
}


// =====================================================
// OBTER CATEGORIAS
// =====================================================

$stmt = $pdo->query("
    SELECT
        id,
        nome
    FROM categories
    ORDER BY nome ASC
");

$categories = $stmt->fetchAll();


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');

    $descricao = trim($_POST['descricao'] ?? '');

    $preco = str_replace(
        ',',
        '.',
        trim($_POST['preco'] ?? '')
    );

    $stock = trim($_POST['stock'] ?? '');

    $animal = trim($_POST['animal'] ?? '');

    $categoriaId = filter_input(
        INPUT_POST,
        'categoria_id',
        FILTER_VALIDATE_INT
    );

    $destaque = isset($_POST['destaque']) ? 1 : 0;


    // =================================================
    // VALIDAÇÕES
    // =================================================

    if ($nome === '') {

        $errors[] =
            'O nome do produto é obrigatório.';
    }


    if ($preco === '' || !is_numeric($preco)) {

        $errors[] =
            'Indique um preço válido.';
    }


    if ($stock === '' || !filter_var(
        $stock,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    )) {

        $errors[] =
            'Indique um stock válido.';
    }


    if (!in_array(
        $animal,
        ['dog', 'cat', 'both'],
        true
    )) {

        $errors[] =
            'Selecione um animal válido.';
    }


    if (!$categoriaId) {

        $errors[] =
            'Selecione uma categoria.';
    }


    // =================================================
    // ATUALIZAR PRODUTO
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE products
            SET
                nome = :nome,
                descricao = :descricao,
                preco = :preco,
                stock = :stock,
                animal = :animal,
                destaque = :destaque,
                categoria_id = :categoria_id
            WHERE id = :id
        ");

        $stmt->execute([
            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => $preco,
            'stock' => $stock,
            'animal' => $animal,
            'destaque' => $destaque,
            'categoria_id' => $categoriaId,
            'id' => $productId
        ]);


        $_SESSION['success'] =
            'Produto atualizado com sucesso.';

        header('Location: products.php');

        exit;
    }


    // =================================================
    // MANTER VALORES NO FORMULÁRIO
    // =================================================

    $product['nome'] = $nome;
    $product['descricao'] = $descricao;
    $product['preco'] = $preco;
    $product['stock'] = $stock;
    $product['animal'] = $animal;
    $product['destaque'] = $destaque;
    $product['categoria_id'] = $categoriaId;
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Editar produto';


// =====================================================
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h1 class="nora-section-title mt-2 mb-2">
                        Editar produto
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Atualizar as informações do produto.
                    </p>

                </div>


                <a
                    href="products.php"
                    class="btn-nora btn-nora-outline"
                >
                    Voltar aos produtos
                </a>

            </div>


            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <strong>
                        Não foi possível atualizar o produto.
                    </strong>

                    <ul class="mb-0 mt-2">

                        <?php foreach ($errors as $error): ?>

                            <li>
                                <?= htmlspecialchars($error) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>


            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                <form
                    method="POST"
                    action="product-edit.php?id=<?= (int) $product['id'] ?>"
                >


                    <!-- NOME -->

                    <div class="mb-4">

                        <label
                            for="nome"
                            class="form-label"
                        >
                            Nome do produto
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            class="form-control nora-form-control"
                            value="<?= htmlspecialchars($product['nome']) ?>"
                            required
                        >

                    </div>


                    <!-- DESCRIÇÃO -->

                    <div class="mb-4">

                        <label
                            for="descricao"
                            class="form-label"
                        >
                            Descrição
                        </label>

                        <textarea
                            id="descricao"
                            name="descricao"
                            class="form-control nora-form-control"
                            rows="5"
                        ><?= htmlspecialchars($product['descricao'] ?? '') ?></textarea>

                    </div>


                    <div class="row g-4">


                        <!-- PREÇO -->

                        <div class="col-md-4">

                            <label
                                for="preco"
                                class="form-label"
                            >
                                Preço (€)
                            </label>

                            <input
                                type="text"
                                id="preco"
                                name="preco"
                                class="form-control nora-form-control"
                                value="<?= htmlspecialchars($product['preco']) ?>"
                                required
                            >

                        </div>


                        <!-- STOCK -->

                        <div class="col-md-4">

                            <label
                                for="stock"
                                class="form-label"
                            >
                                Stock
                            </label>

                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                class="form-control nora-form-control"
                                value="<?= (int) $product['stock'] ?>"
                                min="0"
                                required
                            >

                        </div>


                        <!-- ANIMAL -->

                        <div class="col-md-4">

                            <label
                                for="animal"
                                class="form-label"
                            >
                                Animal
                            </label>

                            <select
                                id="animal"
                                name="animal"
                                class="form-select nora-form-control"
                                required
                            >

                                <option
                                    value="dog"
                                    <?= $product['animal'] === 'dog' ? 'selected' : '' ?>
                                >
                                    Cães
                                </option>

                                <option
                                    value="cat"
                                    <?= $product['animal'] === 'cat' ? 'selected' : '' ?>
                                >
                                    Gatos
                                </option>

                                <option
                                    value="both"
                                    <?= $product['animal'] === 'both' ? 'selected' : '' ?>
                                >
                                    Cães e gatos
                                </option>

                            </select>

                        </div>


                    </div>


                    <!-- CATEGORIA -->

                    <div class="mb-4 mt-4">

                        <label
                            for="categoria_id"
                            class="form-label"
                        >
                            Categoria
                        </label>

                        <select
                            id="categoria_id"
                            name="categoria_id"
                            class="form-select nora-form-control"
                            required
                        >

                            <option value="">
                                Selecionar categoria
                            </option>

                            <?php foreach ($categories as $category): ?>

                                <option
                                    value="<?= (int) $category['id'] ?>"
                                    <?= (int) $product['categoria_id'] === (int) $category['id']
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= htmlspecialchars($category['nome']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- DESTAQUE -->

                    <div class="form-check mb-4">

                        <input
                            type="checkbox"
                            id="destaque"
                            name="destaque"
                            class="form-check-input"
                            <?= (int) $product['destaque'] === 1
                                ? 'checked'
                                : '' ?>
                        >

                        <label
                            for="destaque"
                            class="form-check-label"
                        >
                            Produto em destaque
                        </label>

                    </div>


                    <!-- BOTÕES -->

                    <div class="d-flex gap-2 flex-wrap">

                        <a
                            href="products.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="btn-nora btn-nora-primary"
                        >
                            Guardar alterações
                        </button>

                    </div>


                </form>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>