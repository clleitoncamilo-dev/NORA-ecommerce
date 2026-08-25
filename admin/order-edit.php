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

$orderId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$orderId) {

    header('Location: orders.php');

    exit;
}


// =====================================================
// ESTADOS PERMITIDOS
// =====================================================

$allowedStatuses = [
    'Pendente',
    'Pago',
    'Em processamento',
    'Enviado',
    'Entregue',
    'Cancelado'
];


// =====================================================
// PROCESSAR ALTERAÇÃO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!verifyCsrfToken($csrfToken)) {

        $_SESSION['order_error'] =
            'Pedido inválido. Atualize a página e tente novamente.';

        header(
            'Location: order-edit.php?id=' . $orderId
        );

        exit;
    }


    $status = $_POST['estado'] ?? '';

   if (!in_array($status, $allowedStatuses, true)) {

    $_SESSION['order_error'] =
        'Estado da encomenda inválido.';
    
        } else {

        $stmt = $pdo->prepare("
            UPDATE orders
            SET estado = :estado
            WHERE id = :id
        ");

        $stmt->execute([
            'estado' => $status,
            'id' => $orderId
        ]);

        $_SESSION['order_success'] =
            'Estado da encomenda atualizado com sucesso.';

        header(
            'Location: order-edit.php?id=' . $orderId
        );

        exit;
    }
}


// =====================================================
// PROCURAR ENCOMENDA
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        o.id,
        o.estado,
        o.total,
        o.data,
        o.nome_destinatario,
        u.nome AS utilizador_nome,
        u.email AS utilizador_email
    FROM orders o
    LEFT JOIN users u
        ON o.user_id = u.id
    WHERE o.id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $orderId
]);

$order = $stmt->fetch();


// =====================================================
// VERIFICAR SE EXISTE
// =====================================================

if (!$order) {

    $_SESSION['order_error'] =
        'A encomenda não foi encontrada.';

    header('Location: orders.php');

    exit;
}


// =====================================================
// MENSAGENS
// =====================================================

$successMessage = $_SESSION['order_success'] ?? null;

unset($_SESSION['order_success']);

$errorMessage = $_SESSION['order_error'] ?? null;

unset($_SESSION['order_error']);


// =====================================================
// TÍTULO
// =====================================================

$pageTitle =
    'NŌRA — Editar encomenda #' . $orderId;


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
                            Editar encomenda
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Encomenda #<?= (int) $order['id'] ?>
                        </p>

                    </div>


                    <!-- MENSAGENS -->

                    <?php if ($successMessage): ?>

                        <div
                            class="alert alert-success"
                            role="alert"
                        >

                            <?= htmlspecialchars($successMessage) ?>

                        </div>

                    <?php endif; ?>


                    <?php if ($errorMessage): ?>

                        <div
                            class="alert alert-danger"
                            role="alert"
                        >

                            <?= htmlspecialchars($errorMessage) ?>

                        </div>

                    <?php endif; ?>


                    <!-- FORMULÁRIO -->

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">


                        <div class="mb-4">

                            <span class="text-muted">
                                Cliente
                            </span>

                            <h2 class="h4 mt-1 mb-1">

                                <?= htmlspecialchars(
                                    $order['utilizador_nome']
                                    ?? $order['nome_destinatario']
                                ) ?>

                            </h2>

                            <?php if (!empty($order['utilizador_email'])): ?>

                                <p class="text-muted mb-0">

                                    <?= htmlspecialchars(
                                        $order['utilizador_email']
                                    ) ?>

                                </p>

                            <?php endif; ?>

                        </div>


                        <div class="mb-4">

                            <span class="text-muted">
                                Total
                            </span>

                            <div class="fs-4 fw-semibold">

                                <?= number_format(
                                    (float) $order['total'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>

                                €

                            </div>

                        </div>


                        <form
                            method="POST"
                            action="order-edit.php?id=<?= (int) $order['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >


                            <div class="mb-4">

                                <label
                                    for="estado"
                                    class="form-label"
                                >
                                    Estado da encomenda
                                </label>

                                <select
                                    id="estado"
                                    name="estado"
                                    class="form-select nora-form-control"
                                    required
                                >

                                    <?php foreach (
                                        $allowedStatuses
                                        as $status
                                    ): ?>

                                        <option
                                            value="<?= htmlspecialchars($status) ?>"
                                            <?= $order['estado'] === $status
                                                ? 'selected'
                                                : '' ?>
                                        >

                                            <?= htmlspecialchars($status) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <div class="d-flex gap-2 flex-wrap">

                                <a
                                    href="order-view.php?id=<?= (int) $order['id'] ?>"
                                    class="btn-nora btn-nora-outline"
                                >
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    class="btn-nora btn-nora-primary"
                                >
                                    Guardar estado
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