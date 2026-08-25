<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Entrar — NŌRA';

$errors = [];

$email = '';


// =====================================================
// PROCESSAR LOGIN
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    // =================================================
    // VALIDAÇÃO
    // =================================================

    if ($email === '') {

        $errors[] = 'Por favor, indique o seu email.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = 'Introduza um endereço de email válido.';
    }


    if ($password === '') {

        $errors[] = 'Por favor, indique a sua password.';
    }


    // =================================================
    // PROCURAR UTILIZADOR
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT
                id,
                nome,
                email,
                password,
                tipo_utilizador
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email
        ]);

        $user = $stmt->fetch();


        // =================================================
        // VERIFICAR CREDENCIAIS
        // =================================================

        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {

            $errors[] =
                'Email ou password incorretos.';

        } else {

            // =================================================
            // REGENERAR ID DA SESSÃO
            // =================================================

            session_regenerate_id(true);


            // =================================================
            // GUARDAR UTILIZADOR NA SESSÃO
            // =================================================

            $_SESSION['user_id'] =
                (int) $user['id'];

            $_SESSION['user_name'] =
                $user['nome'];

            $_SESSION['user_email'] =
                $user['email'];

            $_SESSION['user_type'] =
                $user['tipo_utilizador'];


            // =================================================
            // REDIRECIONAMENTO
            // =================================================

            if ($user['tipo_utilizador'] === 'admin') {

                header(
                    'Location: /nora/admin/index.php'
                );

            } else {

                header(
                    'Location: /nora/index.php'
                );
            }

            exit;
        }
    }
}


// =====================================================
// MENSAGEM DE REGISTO
// =====================================================

$successMessage = $_SESSION['success'] ?? null;

unset($_SESSION['success']);

$authError = $_SESSION['auth_error'] ?? null;

unset($_SESSION['auth_error']);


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
                            Bem-vindo de volta.
                        </h1>

                        <p class="nora-section-subtitle mx-auto">
                            Entre na sua conta para acompanhar
                            os seus pedidos e continuar a sua
                            experiência NŌRA.
                        </p>

                    </div>


                    <?php if ($successMessage): ?>

                        <div
                            class="alert alert-success"
                            role="alert"
                        >

                            <?= htmlspecialchars($successMessage) ?>

                        </div>

                    <?php endif; ?>

                    <?php if ($authError): ?>

                        <div
                            class="alert alert-warning"
                            role="alert"
                        >

                            <?= htmlspecialchars($authError) ?>

                        </div>

                    <?php endif; ?>


                    <?php if (!empty($errors)): ?>

                        <div
                            class="alert alert-danger"
                            role="alert"
                        >

                            <strong>
                                Não foi possível iniciar sessão.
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
                            action="login.php"
                        >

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
                                    autocomplete="current-password"
                                    required
                                >

                            </div>


                            <button
                                type="submit"
                                class="btn-nora btn-nora-primary w-100"
                            >
                                Entrar
                            </button>

                        </form>


                        <div class="text-center mt-4">

                            <p class="mb-0 text-muted">

                                Ainda não tem uma conta?

                                <a
                                    href="/nora/auth/register.php"
                                    class="fw-semibold"
                                >
                                    Criar conta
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