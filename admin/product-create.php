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
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Adicionar produto';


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
// VALORES DO FORMULÁRIO
// =====================================================

$nome = '';
$descricao = '';
$preco = '';
$imagem = '';
$stock = '0';
$categoriaId = '';
$animal = 'ambos';
$destaque = 0;

$errors = [];


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $imagem = trim($_POST['imagem'] ?? '');
    $stock = trim($_POST['stock'] ?? '0');
    $categoriaId = $_POST['categoria_id'] ?? '';
    $animal = $_POST['animal'] ?? 'ambos';
    $destaque = isset($_POST['destaque']) ? 1 : 0;


    // =================================================
    // VALIDAÇÕES
    // =================================================

    if ($nome === '') {
        $errors[] = 'Indique o nome do produto.';
    }

    if ($descricao === '') {
        $errors[] = 'Indique uma descrição para o produto.';
    }

    if ($preco === '' || !is_numeric($preco) || (float) $preco < 0) {
        $errors[] = 'Indique um preço válido.';
    }

    if ($stock === '' || !ctype_digit($stock)) {
        $errors[] = 'Indique uma quantidade de stock válida.';
    }

    if ($categoriaId === '' || !ctype_digit((string) $categoriaId)) {
        $errors[] = 'Selecione uma categoria.';
    }

    if (!in_array($animal, ['cachorro', 'gato', 'ambos'], true)) {
        $errors[] = 'Selecione um animal válido.';
    }


    // =================================================
    // CRIAR PRODUTO
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO products
            (
                nome,
                descricao,
                preco,
                imagem,
                stock,
                categoria_id,
                animal,
                destaque
            )
            VALUES
            (
                :nome,
                :descricao,
                :preco,
                :imagem,
                :stock,
                :categoria_id,
                :animal,
                :destaque
            )
        ");

        $stmt->execute([
            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => (float) $preco,
            'imagem' => $imagem !== '' ? $imagem : null,
            'stock' => (int) $stock,
            'categoria_id' => (int) $categoriaId,
            'animal' => $animal,
            'destaque' => $destaque
        ]);


        $_SESSION['success'] =
            'Produto criado com sucesso.';

        header('Location: /nora/admin/products.php');

        exit;
    }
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

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h1 class="nora-section-title mt-2 mb-2">
                        Adicionar produto
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Adicione um novo produto à loja.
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
                        Não foi possível criar o produto.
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
                    action="product-create.php"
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
                            value="<?= htmlspecialchars($nome) ?>"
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
                            required
                        ><?= htmlspecialchars($descricao) ?></textarea>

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
                                type="number"
                                id="preco"
                                name="preco"
                                class="form-control nora-form-control"
                                value="<?= htmlspecialchars($preco) ?>"
                                min="0"
                                step="0.01"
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
                                value="<?= htmlspecialchars($stock) ?>"
                                min="0"
                                step="1"
                                required
                            >

                        </div>


                        <!-- CATEGORIA -->

                        <div class="col-md-4">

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
                                        <?= (string) $categoriaId === (string) $category['id']
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        <?= htmlspecialchars($category['nome']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>


                    <div class="row g-4 mt-1">


                        <!-- ANIMAL -->

                        <div class="col-md-6">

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
                                    value="ambos"
                                    <?= $animal === 'ambos' ? 'selected' : '' ?>
                                >
                                    Cães e gatos
                                </option>

                                <option
                                    value="cachorro"
                                    <?= $animal === 'cachorro' ? 'selected' : '' ?>
                                >
                                    Cães
                                </option>

                                <option
                                    value="gato"
                                    <?= $animal === 'gato' ? 'selected' : '' ?>
                                >
                                    Gatos
                                </option>

                            </select>

                        </div>


                        <!-- IMAGEM -->

                        <div class="col-md-6">

                            <label
                                for="imagem"
                                class="form-label"
                            >
                                Imagem
                            </label>

                            <input
                                type="text"
                                id="imagem"
                                name="imagem"
                                class="form-control nora-form-control"
                                value="<?= htmlspecialchars($imagem) ?>"
                                placeholder="ex: assets/images/produto.jpg"
                            >

                        </div>

                    </div>


                    <!-- DESTAQUE -->

                    <div class="form-check mt-4 mb-4">

                        <input
                            type="checkbox"
                            id="destaque"
                            name="destaque"
                            class="form-check-input"
                            <?= $destaque ? 'checked' : '' ?>
                        >

                        <label
                            for="destaque"
                            class="form-check-label"
                        >
                            Mostrar este produto em destaque
                        </label>

                    </div>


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
                            Criar produto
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