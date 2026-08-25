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
// VERIFICAR SE EXISTE
// =====================================================

if (!$user) {

    $_SESSION['error'] =
        'O utilizador não foi encontrado.';

    header('Location: users.php');

    exit;
}


// =====================================================
// VARIÁVEIS
// =====================================================

$errors = [];

$nome = $user['nome'];

$email = $user['email'];

$tipoUtilizador = $user['tipo_utilizador'];


// =====================================================
// PROCESSAR FORMULÁRIO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $tipoUtilizador = $_POST['tipo_utilizador'] ?? 'cliente';

    $password = $_POST['password'] ?? '';

    $passwordConfirm = $_POST['password_confirm'] ?? '';


    // =================================================
    // VALIDAR NOME
    // =================================================

    if ($nome === '') {

        $errors[] =
            'O nome é obrigatório.';

    } elseif (mb_strlen($nome) > 100) {

        $errors[] =
            'O nome não pode ter mais de 100 caracteres.';
    }


    // =================================================
    // VALIDAR EMAIL
    // =================================================

    if ($email === '') {

        $errors[] =
            'O email é obrigatório.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] =
            'Introduza um endereço de email válido.';
    }


    // =================================================
    // VALIDAR TIPO
    // =================================================

    if (!in_array(
        $tipoUtilizador,
        ['cliente', 'admin'],
        true
    )) {

        $errors[] =
            'Tipo de utilizador inválido.';
    }


    // =================================================
    // VALIDAR NOVA PASSWORD
    // =================================================

    if ($password !== '') {

        if (strlen($password) < 6) {

            $errors[] =
                'A nova password deve ter pelo menos 6 caracteres.';
        }

        if ($password !== $passwordConfirm) {

            $errors[] =
                'As passwords não coincidem.';
        }
    }


    // =================================================
    // VERIFICAR EMAIL DUPLICADO
    // =================================================

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = :email
              AND id <> :id
            LIMIT 1
        ");

        $stmt->execute([
            'email' => $email,
            'id' => $userId
        ]);

        if ($stmt->fetch()) {

            $errors[] =
                'Já existe outro utilizador com este email.';
        }
    }


    // =================================================
    // ATUALIZAR UTILIZADOR
    // =================================================

    if (empty($errors)) {

        if ($password !== '') {

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare("
                UPDATE users
                SET
                    nome = :nome,
                    email = :email,
                    password = :password,
                    tipo_utilizador = :tipo_utilizador
                WHERE id = :id
            ");

            $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'password' => $passwordHash,
                'tipo_utilizador' => $tipoUtilizador,
                'id' => $userId
            ]);

        } else {

            $stmt = $pdo->prepare("
                UPDATE users
                SET
                    nome = :nome,
                    email = :email,
                    tipo_utilizador = :tipo_utilizador
                WHERE id = :id
            ");

            $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'tipo_utilizador' => $tipoUtilizador,
                'id' => $userId
            ]);
        }


        // =================================================
        // ATUALIZAR SESSÃO SE FOR O PRÓPRIO UTILIZADOR
        // =================================================

        if ((int) $_SESSION['user_id'] === (int) $userId) {

            $_SESSION['user_name'] = $nome;

            $_SESSION['user_email'] = $email;

            $_SESSION['user_type'] = $tipoUtilizador;
        }


        $_SESSION['success'] =
            'Utilizador atualizado com sucesso.';

        header('Location: users.php');

        exit;
    }
}


// =====================================================
// TÍTULO
// =====================================================

$pageTitle = 'NŌRA — Editar utilizador';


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
                        Editar utilizador
                    </h1>

                    <p class="nora-section-subtitle mb-0">
                        Atualizar os dados da conta.
                    </p>

                </div>


                <a
                    href="users.php"
                    class="btn-nora btn-nora-outline"
                >
                    Voltar aos utilizadores
                </a>

            </div>


            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <strong>
                        Não foi possível atualizar o utilizador.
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
                    action="user-edit.php?id=<?= (int) $userId ?>"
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
                            required
                        >

                    </div>


                    <!-- TIPO -->

                    <div class="mb-4">

                        <label
                            for="tipo_utilizador"
                            class="form-label"
                        >
                            Tipo de utilizador
                        </label>

                        <select
                            id="tipo_utilizador"
                            name="tipo_utilizador"
                            class="form-select nora-form-control"
                            required
                        >

                            <option
                                value="cliente"
                                <?= $tipoUtilizador === 'cliente'
                                    ? 'selected'
                                    : '' ?>
                            >
                                Cliente
                            </option>

                            <option
                                value="admin"
                                <?= $tipoUtilizador === 'admin'
                                    ? 'selected'
                                    : '' ?>
                            >
                                Administrador
                            </option>

                        </select>

                    </div>


                    <!-- NOVA PASSWORD -->

                    <div class="mb-4">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Nova password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control nora-form-control"
                            autocomplete="new-password"
                            minlength="6"
                        >

                        <div class="form-text">
                            Deixe em branco para manter a password atual.
                        </div>

                    </div>


                    <!-- CONFIRMAR PASSWORD -->

                    <div class="mb-4">

                        <label
                            for="password_confirm"
                            class="form-label"
                        >
                            Confirmar nova password
                        </label>

                        <input
                            type="password"
                            id="password_confirm"
                            name="password_confirm"
                            class="form-control nora-form-control"
                            autocomplete="new-password"
                            minlength="6"
                        >

                    </div>


                    <!-- BOTÕES -->

                    <div class="d-flex gap-2 flex-wrap">

                        <a
                            href="users.php"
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