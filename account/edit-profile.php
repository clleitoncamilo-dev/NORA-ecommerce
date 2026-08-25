<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';


// =====================================================
// UTILIZADOR AUTENTICADO
// =====================================================

$userId = (int) $_SESSION['user_id'];


// =====================================================
// OBTER DADOS ATUAIS
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        nome,
        email
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $userId
]);

$user = $stmt->fetch();


if (!$user) {

    $_SESSION = [];

    header('Location: /nora/auth/login.php');

    exit;
}


$errors = [];

$successMessage = null;

$nome = $user['nome'];
$email = $user['email'];


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');


    // =================================================
    // VALIDAR NOME
    // =================================================

    if ($nome === '') {

        $errors[] =
            'Por favor, indique o seu nome.';

    } elseif (mb_strlen($nome) < 2) {

        $errors[] =
            'O nome deve ter pelo menos 2 caracteres.';

    } elseif (mb_strlen($nome) > 100) {

        $errors[] =
            'O nome não pode ultrapassar 100 caracteres.';
    }


    // =================================================
    // VALIDAR EMAIL
    // =================================================

    if ($email === '') {

        $errors[] =
            'Por favor, indique o seu email.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] =
            'Introduza um endereço de email válido.';
    }


    // =================================================
    // VERIFICAR EMAIL DUPLICADO
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = :email
              AND id != :id
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email,
            'id' => $userId
        ]);


        if ($stmt->fetch()) {

            $errors[] =
                'Este email já está associado a outra conta.';
        }
    }


    // =================================================
    // ATUALIZAR DADOS
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE users
            SET
                nome = :nome,
                email = :email
            WHERE id = :id
        ");

        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'id' => $userId
        ]);


        // Atualizar sessão

        $_SESSION['user_name'] = $nome;

        $_SESSION['user_email'] = $email;


        $_SESSION['success'] =
            'Os seus dados foram atualizados com sucesso.';


        header('Location: /nora/account/profile.php');

        exit;
    }
}


$pageTitle = 'Editar perfil — NŌRA';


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
                            NŌRA Account
                        </span>

                        <h1 class="nora-section-title mt-2">
                            Editar perfil
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Mantenha os seus dados atualizados
                            para uma experiência mais simples.
                        </p>

                    </div>


                    <!-- ERROS -->

                    <?php if (!empty($errors)): ?>

                        <div
                            class="alert alert-danger"
                            role="alert"
                        >

                            <strong>
                                Não foi possível guardar as alterações.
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


                    <!-- FORMULÁRIO -->

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <form
                            method="POST"
                            action="edit-profile.php"
                        >


                            <!-- NOME -->

                            <div class="mb-4">

                                <label
                                    for="nome"
                                    class="form-label"
                                >
                                    Nome
                                </label>

                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    class="form-control nora-form-control"
                                    value="<?= htmlspecialchars($nome) ?>"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                >

                            </div>


                            <!-- EMAIL -->

                            <div class="mb-4">

                                <label
                                    for="email"
                                    class="form-label"
                                >
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control nora-form-control"
                                    value="<?= htmlspecialchars($email) ?>"
                                    maxlength="150"
                                    autocomplete="email"
                                    required
                                >

                            </div>


                            <!-- PASSWORD -->

                            <div class="border-top pt-4 mt-4 mb-4">

                                <h2 class="h5">
                                    Password
                                </h2>

                                <p class="text-muted mb-0">

                                    A alteração da password será
                                    implementada numa etapa própria,
                                    com validação da password atual.

                                </p>

                            </div>


                            <!-- BOTÕES -->

                            <div class="d-flex flex-column flex-sm-row gap-2">

                                <button
                                    type="submit"
                                    class="btn-nora btn-nora-primary"
                                >
                                    Guardar alterações
                                </button>


                                <a
                                    href="/nora/account/profile.php"
                                    class="btn-nora btn-nora-outline"
                                >
                                    Cancelar
                                </a>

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