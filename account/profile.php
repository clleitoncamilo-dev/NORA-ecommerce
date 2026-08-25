<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

$successMessage = $_SESSION['success'] ?? null;

unset($_SESSION['success']);


// =====================================================
// OBTER UTILIZADOR AUTENTICADO
// =====================================================

$userId = (int) $_SESSION['user_id'];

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
// UTILIZADOR NÃO ENCONTRADO
// =====================================================

if (!$user) {

    $_SESSION = [];

    header('Location: /nora/auth/login.php');

    exit;
}


$pageTitle = 'A minha conta — NŌRA';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

?>

<main>

    <?php if ($successMessage): ?>

        <div class="container pt-4">

            <div
                class="alert alert-success"
                role="alert"
            >
                <?= htmlspecialchars($successMessage) ?>
            </div>

        </div>

    <?php endif; ?>

    <!-- =================================================
         CABEÇALHO
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <span class="nora-hero-eyebrow">
                NŌRA Account
            </span>

            <h1 class="nora-section-title mt-2 mb-3">
                Olá, <?= htmlspecialchars($user['nome']) ?>.
            </h1>

            <p class="nora-section-subtitle">
                Aqui pode gerir os seus dados e acompanhar
                a sua experiência de compra na NŌRA.
            </p>

        </div>

    </section>


    <!-- =================================================
         CONTEÚDO
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="row g-4">


                <!-- =================================================
                     DADOS PESSOAIS
                     ================================================= -->

                <div class="col-lg-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 h-100">

                        <div class="d-flex justify-content-between align-items-start mb-4">

                            <div>

                                <span class="nora-hero-eyebrow">
                                    Perfil
                                </span>

                                <h2 class="h4 mt-2 mb-0">
                                    Dados pessoais
                                </h2>

                            </div>


                            <span class="nora-badge nora-badge-success">
                                <?= htmlspecialchars($user['tipo_utilizador']) ?>
                            </span>

                        </div>


                        <!-- NOME -->

                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Nome
                            </small>

                            <strong>
                                <?= htmlspecialchars($user['nome']) ?>
                            </strong>

                        </div>


                        <!-- EMAIL -->

                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Email
                            </small>

                            <strong>
                                <?= htmlspecialchars($user['email']) ?>
                            </strong>

                        </div>


                        <!-- TIPO -->

                        <div class="mb-4">

                            <small class="text-muted d-block mb-1">
                                Tipo de conta
                            </small>

                            <strong>
                                Cliente NŌRA
                            </strong>

                        </div>


                        <a
                            href="/nora/account/edit-profile.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Editar perfil
                        </a>

                    </div>

                </div>


                <!-- =================================================
                     ENCOMENDAS
                     ================================================= -->

                <div class="col-lg-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 h-100">

                        <span class="nora-hero-eyebrow">
                            Compras
                        </span>

                        <h2 class="h4 mt-2 mb-3">
                            As minhas encomendas
                        </h2>

                        <p class="text-muted">
                            Consulte aqui as suas compras anteriores,
                            estados das encomendas e respetivos detalhes.
                        </p>


                        <div class="border-top pt-4 mt-4">

                            <p class="text-muted mb-3">
                                Ainda não existem encomendas associadas
                                à sua conta.
                            </p>

                            <a
                                href="/nora/shop/products.php"
                                class="btn-nora btn-nora-primary"
                            >
                                Explorar produtos
                            </a>

                        </div>

                    </div>

                </div>


            </div>


            <!-- =================================================
                 NAVEGAÇÃO DA CONTA
                 ================================================= -->

            <div class="mt-5">

                <div class="bg-white rounded-4 shadow-sm p-4">

                    <div class="row g-3">


                        <div class="col-md-4">

                            <a
                                href="/nora/account/profile.php"
                                class="text-decoration-none"
                            >

                                <div class="p-3 rounded-3 bg-light">

                                    <strong class="d-block">
                                        👤 Meu perfil
                                    </strong>

                                    <small class="text-muted">
                                        Gerir os meus dados
                                    </small>

                                </div>

                            </a>

                        </div>


                        <div class="col-md-4">

                            <a
                                href="/nora/account/orders.php"
                                class="text-decoration-none"
                            >

                                <div class="p-3 rounded-3 bg-light">

                                    <strong class="d-block">
                                        📦 Encomendas
                                    </strong>

                                    <small class="text-muted">
                                        Consultar histórico
                                    </small>

                                </div>

                            </a>

                        </div>


                        <div class="col-md-4">

                            <a
                                href="/nora/auth/logout.php"
                                class="text-decoration-none"
                            >

                                <div class="p-3 rounded-3 bg-light">

                                    <strong class="d-block">
                                        Sair
                                    </strong>

                                    <small class="text-muted">
                                        Terminar sessão
                                    </small>

                                </div>

                            </a>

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