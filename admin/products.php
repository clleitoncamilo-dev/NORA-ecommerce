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

$pageTitle = 'NŌRA — Gestão de produtos';


// =====================================================
// LISTAR PRODUTOS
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
    LEFT JOIN categories c
        ON p.categoria_id = c.id
    ORDER BY p.data_criacao DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$products = $stmt->fetchAll();


// =====================================================
// MENSAGENS
// =====================================================

$successMessage = $_SESSION['success'] ?? null;

unset($_SESSION['success']);


$errorMessage = $_SESSION['error'] ?? null;

unset($_SESSION['error']);


// =====================================================
// HEADER
// =====================================================

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>


<main>

    <section class="nora-section">

        <div class="container">


            <!-- =================================================
                 MENSAGEM DE SUCESSO
                 ================================================= -->

            <?php if ($successMessage): ?>

                <div
                    class="alert alert-success mb-4"
                    role="alert"
                >
                    <?= htmlspecialchars($successMessage) ?>
                </div>

            <?php endif; ?>


            <!-- =================================================
                 MENSAGEM DE ERRO
                 ================================================= -->

            <?php if ($errorMessage): ?>

                <div
                    class="alert alert-danger mb-4"
                    role="alert"
                >
                    <?= htmlspecialchars($errorMessage) ?>
                </div>

            <?php endif; ?>


            <!-- =================================================
                 CABEÇALHO
                 ================================================= -->

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <span class="nora-hero-eyebrow">
                        NŌRA
                    </span>

                    <h1 class="nora-section-title mt-2 mb-2">
                        Gestão de produtos
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Gerir os produtos disponíveis na loja.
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
                        href="product-create.php"
                        class="btn-nora btn-nora-primary"
                    >
                        Adicionar produto
                    </a>

                </div>

            </div>


            <!-- =================================================
                 TABELA
                 ================================================= -->

            <div class="bg-white rounded-4 shadow-sm p-4">


                <?php if (!empty($products)): ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Produto</th>

                                    <th>Categoria</th>

                                    <th>Preço</th>

                                    <th>Stock</th>

                                    <th>Animal</th>

                                    <th>Destaque</th>

                                    <th>Ações</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($products as $product): ?>

                                    <tr>

                                        <!-- ID -->

                                        <td>
                                            <?= (int) $product['id'] ?>
                                        </td>


                                        <!-- PRODUTO -->

                                        <td>

                                            <strong>
                                                <?= htmlspecialchars(
                                                    $product['nome']
                                                ) ?>
                                            </strong>

                                        </td>


                                        <!-- CATEGORIA -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $product['categoria_nome']
                                                    ?? 'Sem categoria'
                                            ) ?>

                                        </td>


                                        <!-- PREÇO -->

                                        <td>

                                            <?= number_format(
                                                (float) $product['preco'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                            €

                                        </td>


                                        <!-- STOCK -->

                                        <td>

                                            <?= (int) $product['stock'] ?>

                                        </td>


                                        <!-- ANIMAL -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $product['animal']
                                            ) ?>

                                        </td>


                                        <!-- DESTAQUE -->

                                        <td>

                                            <?php if (
                                                (int) $product['destaque'] === 1
                                            ): ?>

                                                <span class="badge bg-success">
                                                    Sim
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">
                                                    Não
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- AÇÕES -->

                                        <td>

                                            <div class="d-flex gap-2">

                                                <a
                                                    href="product-edit.php?id=<?= (int) $product['id'] ?>"
                                                    class="btn btn-sm btn-outline-secondary"
                                                >
                                                    Editar
                                                </a>

                                                <a
                                                    href="product-delete.php?id=<?= (int) $product['id'] ?>"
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

                        Não existem produtos registados.

                    </div>

                <?php endif; ?>


            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>