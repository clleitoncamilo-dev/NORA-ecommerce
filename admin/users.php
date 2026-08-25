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

$pageTitle = 'NŌRA — Gestão de utilizadores';


// =====================================================
// LISTAR UTILIZADORES
// =====================================================

$sql = "
    SELECT
        id,
        nome,
        email,
        tipo_utilizador,
        data_criacao
    FROM users
    ORDER BY data_criacao DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll();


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
                        Gestão de utilizadores
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Consultar as contas registadas na NŌRA.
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

                <?php if (!empty($users)): ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Nome</th>

                                    <th>Email</th>

                                    <th>Tipo</th>

                                    <th>Registado em</th>

                                    <th>Ações</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($users as $user): ?>

                                    <tr>

                                        <td>
                                            <?= (int) $user['id'] ?>
                                        </td>


                                        <td>

                                            <strong>
                                                <?= htmlspecialchars(
                                                    $user['nome']
                                                ) ?>
                                            </strong>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $user['email']
                                            ) ?>

                                        </td>


                                        <td>

                                            <?php if (
                                                $user['tipo_utilizador']
                                                === 'admin'
                                            ): ?>

                                                <span class="badge bg-dark">
                                                    Administrador
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">
                                                    Cliente
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <td>

                                            <?php if (
                                                !empty($user['data_criacao'])
                                            ): ?>

                                                <?= date(
                                                    'd/m/Y H:i',
                                                    strtotime(
                                                        $user['data_criacao']
                                                    )
                                                ) ?>

                                            <?php else: ?>

                                                —

                                            <?php endif; ?>

                                        </td>

                                        <td>

                                            <a
                                                href="user-edit.php?id=<?= (int) $user['id'] ?>"
                                                class="btn btn-sm btn-outline-secondary"
                                            >
                                                Editar
                                            </a>

                                            <a
                                                href="user-delete.php?id=<?= (int) $user['id'] ?>"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                Eliminar
                                            </a>

                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                <?php else: ?>

                    <div class="alert alert-light mb-0">

                        Não existem utilizadores registados.

                    </div>

                <?php endif; ?>

            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>