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

$pageTitle = 'NŌRA — Gestão de encomendas';


// =====================================================
// LISTAR ENCOMENDAS
// =====================================================

$sql = "
    SELECT
        o.id,
        o.user_id,
        o.data,
        o.estado,
        o.nome_destinatario,
        o.cidade,
        o.total,
        u.nome AS utilizador_nome,
        u.email AS utilizador_email
    FROM orders o
    LEFT JOIN users u
        ON o.user_id = u.id
    ORDER BY o.data DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$orders = $stmt->fetchAll();


// =====================================================
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">


            <!-- CABEÇALHO -->

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h1 class="nora-section-title mt-2 mb-2">
                        Gestão de encomendas
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Consultar e acompanhar as encomendas dos clientes.
                    </p>

                </div>


                <a
                    href="index.php"
                    class="btn-nora btn-nora-outline"
                >
                    Voltar ao painel
                </a>

            </div>


            <!-- TABELA -->

            <div class="bg-white rounded-4 shadow-sm p-4">


                <?php if (!empty($orders)): ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Cliente</th>

                                    <th>Data</th>

                                    <th>Estado</th>

                                    <th>Total</th>

                                    <th>Ações</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($orders as $order): ?>

                                    <tr>


                                        <!-- ID -->

                                        <td>
                                            <?= (int) $order['id'] ?>
                                        </td>


                                        <!-- CLIENTE -->

                                        <td>

                                            <?php if (
                                                !empty($order['utilizador_nome'])
                                            ): ?>

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $order['utilizador_nome']
                                                    ) ?>
                                                </strong>

                                                <br>

                                                <small class="text-muted">

                                                    <?= htmlspecialchars(
                                                        $order['utilizador_email']
                                                    ) ?>

                                                </small>

                                            <?php else: ?>

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $order['nome_destinatario']
                                                    ) ?>
                                                </strong>

                                                <br>

                                                <small class="text-muted">
                                                    Cliente não encontrado
                                                </small>

                                            <?php endif; ?>

                                        </td>


                                        <!-- DATA -->

                                        <td>

                                            <?php if (
                                                !empty($order['data'])
                                            ): ?>

                                                <?= date(
                                                    'd/m/Y H:i',
                                                    strtotime($order['data'])
                                                ) ?>

                                            <?php else: ?>

                                                —

                                            <?php endif; ?>

                                        </td>


                                        <!-- ESTADO -->

                                        <td>

                                            <?php

                                            $statusClass = 'bg-secondary';

                                            switch ($order['estado']) {

                                                case 'Pendente':
                                                    $statusClass = 'bg-warning text-dark';
                                                    break;

                                                case 'Pago':
                                                    $statusClass = 'bg-info text-dark';
                                                    break;

                                                case 'Em processamento':
                                                    $statusClass = 'bg-primary';
                                                    break;

                                                case 'Enviado':
                                                    $statusClass = 'bg-dark';
                                                    break;

                                                case 'Entregue':
                                                    $statusClass = 'bg-success';
                                                    break;

                                                case 'Cancelado':
                                                    $statusClass = 'bg-danger';
                                                    break;
                                            }

                                            ?>

                                            <span
                                                class="badge <?= $statusClass ?>"
                                            >
                                                <?= htmlspecialchars(
                                                    $order['estado']
                                                ) ?>
                                            </span>

                                        </td>


                                        <!-- TOTAL -->

                                        <td>

                                            <strong>

                                                <?= number_format(
                                                    (float) $order['total'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>

                                                €

                                            </strong>

                                        </td>

                                        <td>

                                            <a
                                                href="order-view.php?id=<?= (int) $order['id'] ?>"
                                                class="btn btn-sm btn-outline-secondary"
                                            >
                                                Ver
                                            </a>

                                            <a
                                                href="order-edit.php?id=<?= (int) $order['id'] ?>"
                                                class="btn btn-sm btn-outline-primary"
                                            >
                                                Editar
                                            </a>

                                        </td>


                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                <?php else: ?>

                    <div class="alert alert-light mb-0">

                        Não existem encomendas registadas.

                    </div>

                <?php endif; ?>


            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>