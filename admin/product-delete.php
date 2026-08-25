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
// PROCURAR PRODUTO
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        nome
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $productId
]);

$product = $stmt->fetch();


// =====================================================
// PRODUTO NÃO EXISTE
// =====================================================

if (!$product) {

    $_SESSION['error'] =
        'O produto não foi encontrado.';

    header('Location: products.php');

    exit;
}


// =====================================================
// CONFIRMAÇÃO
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
            'Location: product-delete.php?id=' . $productId
        );

        exit;
    }


    // -------------------------------------------------
    // ELIMINAR PRODUTO
    // -------------------------------------------------

    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $productId
    ]);


    $_SESSION['success'] =
        'Produto eliminado com sucesso.';

    header('Location: products.php');

    exit;
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Eliminar produto';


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

                    <div class="text-center mb-5">

                        <span class="nora-hero-eyebrow">
                            NŌRA
                        </span>

                        <h1 class="nora-section-title mt-2">
                            Eliminar produto
                        </h1>

                    </div>


                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <div class="alert alert-warning">

                            <strong>
                                Atenção
                            </strong>

                            <p class="mb-0 mt-2">
                                Tem a certeza de que pretende eliminar
                                este produto?
                            </p>

                        </div>


                        <div class="mb-4">

                            <span class="text-muted">
                                Produto
                            </span>

                            <h2 class="h4 mt-1">
                                <?= htmlspecialchars(
                                    $product['nome']
                                ) ?>
                            </h2>

                        </div>


                        <form
                            method="POST"
                            action="product-delete.php?id=<?= (int) $product['id'] ?>"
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
                                    href="products.php"
                                    class="btn-nora btn-nora-outline"
                                >
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                >
                                    Sim, eliminar produto
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>