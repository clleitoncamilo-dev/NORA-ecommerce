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
// OBTER ID DO UTILIZADOR
// =====================================================

$userId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$userId) {

    header('Location: users.php');

    exit;
}


// =====================================================
// IMPEDIR ELIMINAÇÃO DA PRÓPRIA CONTA
// =====================================================

if ((int) $_SESSION['user_id'] === (int) $userId) {

    $_SESSION['error'] =
        'Não pode eliminar a sua própria conta enquanto está autenticado.';

    header('Location: users.php');

    exit;
}


// =====================================================
// PROCURAR UTILIZADOR
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        nome,
        email,
        tipo_utilizador
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $userId
]);

$user = $stmt->fetch();


// =====================================================
// UTILIZADOR NÃO EXISTE
// =====================================================

if (!$user) {

    $_SESSION['error'] =
        'O utilizador não foi encontrado.';

    header('Location: users.php');

    exit;
}


// =====================================================
// VERIFICAR ENCOMENDAS ASSOCIADAS
// =====================================================

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM orders
    WHERE user_id = :user_id
");

$stmt->execute([
    'user_id' => $userId
]);

$orderCount = (int) $stmt->fetchColumn();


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
            'Location: user-delete.php?id=' . $userId
        );

        exit;
    }


    // -------------------------------------------------
    // NÃO PERMITIR APAGAR UTILIZADOR COM ENCOMENDAS
    // -------------------------------------------------

    if ($orderCount > 0) {

        $_SESSION['error'] =
            'Não é possível eliminar este utilizador porque existem '
            . $orderCount
            . ' encomenda(s) associada(s) à sua conta.';

        header('Location: users.php');

        exit;
    }


    // -------------------------------------------------
    // ELIMINAR UTILIZADOR
    // -------------------------------------------------

    $stmt = $pdo->prepare("
        DELETE FROM users
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $userId
    ]);


    $_SESSION['success'] =
        'Utilizador eliminado com sucesso.';

    header('Location: users.php');

    exit;
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Eliminar utilizador';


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
                            Eliminar utilizador
                        </h1>

                    </div>


                    <!-- CARTÃO -->

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">


                        <?php if ($orderCount > 0): ?>


                            <!-- NÃO PODE ELIMINAR -->

                            <div class="alert alert-warning">

                                <strong>
                                    Não é possível eliminar este utilizador.
                                </strong>

                                <p class="mb-0 mt-2">

                                    Este utilizador tem

                                    <strong>
                                        <?= $orderCount ?>
                                    </strong>

                                    encomenda(s) associada(s).

                                </p>

                                <p class="mb-0 mt-2">

                                    As encomendas devem ser mantidas
                                    no histórico da loja. Por isso,
                                    a conta não pode ser eliminada.

                                </p>

                            </div>


                            <div class="mb-4">

                                <span class="text-muted">
                                    Utilizador
                                </span>

                                <h2 class="h4 mt-1">
                                    <?= htmlspecialchars(
                                        $user['nome']
                                    ) ?>
                                </h2>

                                <p class="mb-1">
                                    <?= htmlspecialchars(
                                        $user['email']
                                    ) ?>
                                </p>

                                <p class="text-muted mb-0">

                                    <?php if (
                                        $user['tipo_utilizador'] === 'admin'
                                    ): ?>

                                        Administrador

                                    <?php else: ?>

                                        Cliente

                                    <?php endif; ?>

                                </p>

                            </div>


                            <a
                                href="users.php"
                                class="btn-nora btn-nora-primary"
                            >
                                Voltar aos utilizadores
                            </a>


                        <?php else: ?>


                            <!-- PODE ELIMINAR -->

                            <div class="alert alert-warning">

                                <strong>
                                    Atenção
                                </strong>

                                <p class="mb-0 mt-2">

                                    Tem a certeza de que pretende
                                    eliminar este utilizador?

                                </p>

                            </div>


                            <div class="mb-4">

                                <span class="text-muted">
                                    Utilizador
                                </span>

                                <h2 class="h4 mt-1">
                                    <?= htmlspecialchars(
                                        $user['nome']
                                    ) ?>
                                </h2>


                                <p class="mb-1">

                                    <?= htmlspecialchars(
                                        $user['email']
                                    ) ?>

                                </p>


                                <p class="text-muted mb-0">

                                    <?php if (
                                        $user['tipo_utilizador'] === 'admin'
                                    ): ?>

                                        Administrador

                                    <?php else: ?>

                                        Cliente

                                    <?php endif; ?>

                                </p>

                            </div>


                            <!-- FORMULÁRIO -->

                            <form
                                method="POST"
                                action="user-delete.php?id=<?= (int) $user['id'] ?>"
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
                                        href="users.php"
                                        class="btn-nora btn-nora-outline"
                                    >
                                        Cancelar
                                    </a>


                                    <button
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Sim, eliminar utilizador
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