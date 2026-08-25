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
// OBTER ID DA CATEGORIA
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
// VERIFICAR SE EXISTE
// =====================================================

if (!$category) {

    $_SESSION['error'] =
        'A categoria não foi encontrada.';

    header('Location: categories.php');

    exit;
}


// =====================================================
// VARIÁVEIS
// =====================================================

$errors = [];

$nome = $category['nome'];

$descricao = $category['descricao'] ?? '';


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');

    $descricao = trim($_POST['descricao'] ?? '');


    // =================================================
    // VALIDAR NOME
    // =================================================

    if ($nome === '') {

        $errors[] =
            'O nome da categoria é obrigatório.';

    } elseif (mb_strlen($nome) > 100) {

        $errors[] =
            'O nome da categoria não pode ter mais de 100 caracteres.';
    }


    // =================================================
    // VERIFICAR DUPLICADO
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT id
            FROM categories
            WHERE nome = :nome
              AND id <> :id
            LIMIT 1
        ");

        $stmt->execute([
            'nome' => $nome,
            'id' => $categoryId
        ]);

        if ($stmt->fetch()) {

            $errors[] =
                'Já existe outra categoria com esse nome.';
        }
    }


    // =================================================
    // ATUALIZAR CATEGORIA
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE categories
            SET
                nome = :nome,
                descricao = :descricao
            WHERE id = :id
        ");

        $stmt->execute([
            'nome' => $nome,
            'descricao' => $descricao,
            'id' => $categoryId
        ]);


        $_SESSION['success'] =
            'Categoria atualizada com sucesso.';

        header('Location: categories.php');

        exit;
    }
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Editar categoria';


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
                        Editar categoria
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Atualizar as informações da categoria.
                    </p>

                </div>


                <a
                    href="categories.php"
                    class="btn-nora btn-nora-outline"
                >
                    Voltar às categorias
                </a>

            </div>


            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <strong>
                        Não foi possível atualizar a categoria.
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
                    action="category-edit.php?id=<?= (int) $categoryId ?>"
                >


                    <!-- NOME -->

                    <div class="mb-4">

                        <label
                            for="nome"
                            class="form-label"
                        >
                            Nome da categoria
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            class="form-control nora-form-control"
                            value="<?= htmlspecialchars($nome) ?>"
                            maxlength="100"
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
                        ><?= htmlspecialchars($descricao) ?></textarea>

                    </div>


                    <!-- BOTÕES -->

                    <div class="d-flex gap-2 flex-wrap">

                        <a
                            href="categories.php"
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