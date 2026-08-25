<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Criar conta — NŌRA';

$errors = [];

$nome = '';
$email = '';


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';


    // =================================================
    // VALIDAÇÃO DO NOME
    // =================================================

    if ($nome === '') {

        $errors[] = 'Por favor, indique o seu nome.';

    } elseif (mb_strlen($nome) < 2) {

        $errors[] = 'O nome deve ter pelo menos 2 caracteres.';

    } elseif (mb_strlen($nome) > 100) {

        $errors[] = 'O nome não pode ultrapassar 100 caracteres.';
    }


    // =================================================
    // VALIDAÇÃO DO EMAIL
    // =================================================

    if ($email === '') {

        $errors[] = 'Por favor, indique o seu email.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = 'Introduza um endereço de email válido.';

    }


    // =================================================
    // VALIDAÇÃO DA PASSWORD
    // =================================================

    if ($password === '') {

        $errors[] = 'Por favor, indique uma password.';

    } elseif (strlen($password) < 8) {

        $errors[] = 'A password deve ter pelo menos 8 caracteres.';

    }


    // =================================================
    // CONFIRMAÇÃO DA PASSWORD
    // =================================================

    if ($password !== $passwordConfirm) {

        $errors[] = 'As passwords não coincidem.';
    }


    // =================================================
    // VERIFICAR EMAIL EXISTENTE
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email
        ]);

        if ($stmt->fetch()) {

            $errors[] =
                'Já existe uma conta associada a este email.';
        }
    }


    // =================================================
    // CRIAR UTILIZADOR
    // =================================================

    if (empty($errors)) {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $stmt = $pdo->prepare("
            INSERT INTO users (
                nome,
                email,
                password,
                tipo_utilizador
            )
            VALUES (
                :nome,
                :email,
                :password,
                'cliente'
            )
        ");


        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'password' => $passwordHash
        ]);


        $_SESSION['success'] =
            'Conta criada com sucesso! Já pode iniciar sessão.';


        header('Location: /nora/auth/login.php');

        exit;
    }
}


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
                            Criar conta
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Crie a sua conta para acompanhar
                            os seus pedidos e tornar as suas
                            próximas compras ainda mais simples.
                        </p>

                    </div>


                    <?php if (!empty($errors)): ?>

                        <div
                            class="alert alert-danger"
                            role="alert"
                        >

                            <strong>
                                Não foi possível criar a conta.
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
                            action="register.php"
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
                                    autocomplete="name"
                                    maxlength="100"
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
                                    autocomplete="email"
                                    maxlength="150"
                                    required
                                >

                            </div>


                            <!-- PASSWORD -->

                            <div class="mb-4">

                                <label
                                    for="password"
                                    class="form-label"
                                >
                                    Password
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control nora-form-control"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >

                                <div class="form-text">
                                    Mínimo de 8 caracteres.
                                </div>

                            </div>


                            <!-- CONFIRMAÇÃO -->

                            <div class="mb-4">

                                <label
                                    for="password_confirm"
                                    class="form-label"
                                >
                                    Confirmar password
                                </label>

                                <input
                                    type="password"
                                    id="password_confirm"
                                    name="password_confirm"
                                    class="form-control nora-form-control"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >

                            </div>


                            <button
                                type="submit"
                                class="btn-nora btn-nora-primary w-100"
                            >
                                Criar conta
                            </button>

                        </form>


                        <div class="text-center mt-4">

                            <p class="mb-0 text-muted">

                                Já tem uma conta?

                                <a
                                    href="/nora/auth/login.php"
                                    class="fw-semibold"
                                >
                                    Entrar
                                </a>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>