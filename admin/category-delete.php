<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';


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
// OBTER ID
// =====================================================

$categoryId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$categoryId) {

    header('Location: categories.php');

    exit;
}


// =====================================================
// PROCURAR CATEGORIA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        nome,
        descricao
    FROM categories
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $categoryId
]);

$category = $stmt->fetch();


// =====================================================
// CATEGORIA NÃO EXISTE
// =====================================================

if (!$category) {

    $_SESSION['error'] =
        'A categoria não foi encontrada.';

    header('Location: categories.php');

    exit;
}


// =====================================================
// VERIFICAR PRODUTOS ASSOCIADOS
// =====================================================

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM products
    WHERE categoria_id = :categoria_id
");

$stmt->execute([
    'categoria_id' => $categoryId
]);

$productCount = (int) $stmt->fetchColumn();


// =====================================================
// PROCESSAR ELIMINAÇÃO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // -------------------------------------------------
    // VERIFICAR CSRF
    // -------------------------------------------------

    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($csrfToken)) {

        $_SESSION['error'] =
            'Pedido inválido. Atualize a página e tente novamente.';

        header(
            'Location: category-delete.php?id=' . $categoryId
        );

        exit;
    }


    // -------------------------------------------------
    // NÃO PERMITIR APAGAR CATEGORIA COM PRODUTOS
    // -------------------------------------------------

    if ($productCount > 0) {

        $_SESSION['error'] =
            'Não é possível eliminar esta categoria porque existem '
            . $productCount
            . ' produto(s) associado(s) a ela.';

        header('Location: categories.php');

        exit;
    }


    // -------------------------------------------------
    // ELIMINAR CATEGORIA
    // -------------------------------------------------

    $stmt = $pdo->prepare("
        DELETE FROM categories
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $categoryId
    ]);


    $_SESSION['success'] =
        'Categoria eliminada com sucesso.';

    header('Location: categories.php');

    exit;
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Eliminar categoria';


// =====================================================
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-8 col-lg-6">


                    <!-- CABEÇALHO -->

                    <div class="text-center mb-5">

                        <span class="nora-hero-eyebrow">
                            NŌRA
                        </span>

                        <h1 class="nora-section-title mt-2">
                            Eliminar categoria
                        </h1>

                    </div>


                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">


                        <?php if ($productCount > 0): ?>


                            <!-- CATEGORIA COM PRODUTOS -->

                            <div class="alert alert-warning">

                                <strong>
                                    Não é possível eliminar esta categoria.
                                </strong>

                                <p class="mb-0 mt-2">

                                    Existem

                                    <strong>
                                        <?= $productCount ?>
                                    </strong>

                                    produto(s) associado(s) a esta categoria.

                                </p>

                                <p class="mb-0 mt-2">

                                    Primeiro altere a categoria desses
                                    produtos e depois poderá eliminá-la.

                                </p>

                            </div>


                            <div class="mb-4">

                                <span class="text-muted">
                                    Categoria
                                </span>

                                <h2 class="h4 mt-1">

                                    <?= htmlspecialchars(
                                        $category['nome']
                                    ) ?>

                                </h2>

                            </div>


                            <a
                                href="categories.php"
                                class="btn-nora btn-nora-primary"
                            >
                                Voltar às categorias
                            </a>


                        <?php else: ?>


                            <!-- CATEGORIA SEM PRODUTOS -->

                            <div class="alert alert-warning">

                                <strong>
                                    Atenção
                                </strong>

                                <p class="mb-0 mt-2">

                                    Tem a certeza de que pretende
                                    eliminar esta categoria?

                                </p>

                            </div>


                            <div class="mb-4">

                                <span class="text-muted">
                                    Categoria
                                </span>

                                <h2 class="h4 mt-1">

                                    <?= htmlspecialchars(
                                        $category['nome']
                                    ) ?>

                                </h2>


                                <?php if (
                                    !empty($category['descricao'])
                                ): ?>

                                    <p class="text-muted mt-2 mb-0">

                                        <?= htmlspecialchars(
                                            $category['descricao']
                                        ) ?>

                                    </p>

                                <?php endif; ?>

                            </div>


                            <!-- FORMULÁRIO -->

                            <form
                                method="POST"
                                action="category-delete.php?id=<?= (int) $category['id'] ?>"
                            >

                                <!-- CSRF -->

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(
                                        csrfToken()
                                    ) ?>"
                                >


                                <div class="d-flex gap-2 flex-wrap">

                                    <a
                                        href="categories.php"
                                        class="btn-nora btn-nora-outline"
                                    >
                                        Cancelar
                                    </a>


                                    <button
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Sim, eliminar categoria
                                    </button>

                                </div>

                            </form>


                        <?php endif; ?>


                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>