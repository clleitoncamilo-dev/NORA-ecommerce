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

$pageTitle = 'NŌRA — Gestão de categorias';


// =====================================================
// LISTAR CATEGORIAS
// =====================================================

$sql = "
    SELECT
        id,
        nome,
        descricao,
        data_criacao
    FROM categories
    ORDER BY nome ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll();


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
                        Gestão de categorias
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Gerir as categorias disponíveis na loja.
                    </p>

                </div>


                <div class="d-flex gap-2 flex-wrap">

                    <a
                        href="index.php"
                        class="btn-nora btn-nora-outline"
                    >
                        Voltar ao painel
                    </a>

                    <a
                        href="category-create.php"
                        class="btn-nora btn-nora-primary"
                    >
                        Adicionar categoria
                    </a>

                </div>

            </div>


            <!-- TABELA -->

            <div class="bg-white rounded-4 shadow-sm p-4">

                <?php if (!empty($categories)): ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Categoria</th>

                                    <th>Descrição</th>

                                    <th>Ações</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($categories as $category): ?>

                                    <tr>

                                        <td>
                                            <?= (int) $category['id'] ?>
                                        </td>


                                        <td>

                                            <strong>
                                                <?= htmlspecialchars(
                                                    $category['nome']
                                                ) ?>
                                            </strong>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $category['descricao']
                                                    ?? ''
                                            ) ?>

                                        </td>


                                        <td>

                                            <div class="d-flex gap-2 flex-wrap">

                                                <a
                                                    href="category-edit.php?id=<?= (int) $category['id'] ?>"
                                                    class="btn btn-sm btn-outline-secondary"
                                                >
                                                    Editar
                                                </a>

                                                <a
                                                    href="category-delete.php?id=<?= (int) $category['id'] ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                >
                                                    Eliminar
                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                <?php else: ?>

                    <div class="alert alert-light mb-0">

                        Não existem categorias registadas.

                    </div>

                <?php endif; ?>

            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>