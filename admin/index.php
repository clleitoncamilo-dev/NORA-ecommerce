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

$pageTitle = 'NŌRA — Administração';


// =====================================================
// CONTADORES
// =====================================================

function getCount(PDO $pdo, string $table): int
{
    $allowedTables = [
        'products',
        'categories',
        'users',
        'orders'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM `$table`"
    );

    return (int) $stmt->fetchColumn();
}


$totalProducts =
    getCount($pdo, 'products');

$totalCategories =
    getCount($pdo, 'categories');

$totalUsers =
    getCount($pdo, 'users');

$totalOrders =
    getCount($pdo, 'orders');


// =====================================================
// ESTATÍSTICAS DE VENDAS
// =====================================================

// Total de vendas.
// Encomendas canceladas não entram no valor das vendas.

$stmt = $pdo->query("
    SELECT
        COALESCE(
            SUM(
                CASE
                    WHEN estado <> 'Cancelado'
                    THEN total
                    ELSE 0
                END
            ),
            0
        ) AS total_vendas,

        SUM(
            CASE
                WHEN estado IN (
                    'Pago',
                    'Em processamento',
                    'Enviado',
                    'Entregue'
                )
                THEN 1
                ELSE 0
            END
        ) AS encomendas_pagas,

        SUM(
            CASE
                WHEN estado = 'Pendente'
                THEN 1
                ELSE 0
            END
        ) AS encomendas_pendentes

    FROM orders
");

$salesStats = $stmt->fetch();


// =====================================================
// PRODUTOS VENDIDOS
// =====================================================

// Soma das quantidades dos produtos
// pertencentes a encomendas não canceladas.

$stmt = $pdo->query("
    SELECT
        COALESCE(
            SUM(oi.quantidade),
            0
        )
    FROM order_items oi

    INNER JOIN orders o
        ON oi.order_id = o.id

    WHERE o.estado <> 'Cancelado'
");

$totalProductsSold =
    (int) $stmt->fetchColumn();


$totalSales =
    (float) ($salesStats['total_vendas'] ?? 0);

$paidOrders =
    (int) ($salesStats['encomendas_pagas'] ?? 0);

$pendingOrders =
    (int) ($salesStats['encomendas_pendentes'] ?? 0);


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
                 CABEÇALHO
            ================================================== -->

            <div class="mb-5">

                <span class="nora-hero-eyebrow">
                    NŌRA
                </span>

                <h1 class="nora-section-title mt-2">
                    Painel de administração
                </h1>

                <p class="nora-section-subtitle">
                    Gestão da loja, produtos, utilizadores e encomendas.
                </p>

            </div>


            <!-- =================================================
                 CONTADORES PRINCIPAIS
            ================================================== -->

            <div class="row g-4">


                <!-- PRODUTOS -->

                <div class="col-md-6 col-xl-3">

                    <div class="nora-admin-card">

                        <span class="nora-admin-card-label">
                            Produtos
                        </span>

                        <strong class="nora-admin-card-number">
                            <?= $totalProducts ?>
                        </strong>

                        <p>
                            Produtos registados na loja.
                        </p>

                        <a
                            href="products.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Gerir produtos
                        </a>

                    </div>

                </div>


                <!-- CATEGORIAS -->

                <div class="col-md-6 col-xl-3">

                    <div class="nora-admin-card">

                        <span class="nora-admin-card-label">
                            Categorias
                        </span>

                        <strong class="nora-admin-card-number">
                            <?= $totalCategories ?>
                        </strong>

                        <p>
                            Categorias disponíveis.
                        </p>

                        <a
                            href="categories.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Gerir categorias
                        </a>

                    </div>

                </div>


                <!-- UTILIZADORES -->

                <div class="col-md-6 col-xl-3">

                    <div class="nora-admin-card">

                        <span class="nora-admin-card-label">
                            Utilizadores
                        </span>

                        <strong class="nora-admin-card-number">
                            <?= $totalUsers ?>
                        </strong>

                        <p>
                            Contas registadas.
                        </p>

                        <a
                            href="users.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Gerir utilizadores
                        </a>

                    </div>

                </div>


                <!-- ENCOMENDAS -->

                <div class="col-md-6 col-xl-3">

                    <div class="nora-admin-card">

                        <span class="nora-admin-card-label">
                            Encomendas
                        </span>

                        <strong class="nora-admin-card-number">
                            <?= $totalOrders ?>
                        </strong>

                        <p>
                            Encomendas registadas.
                        </p>

                        <a
                            href="orders.php"
                            class="btn-nora btn-nora-outline"
                        >
                            Gerir encomendas
                        </a>

                    </div>

                </div>


            </div>


            <!-- =================================================
                 ESTATÍSTICAS DE VENDAS
            ================================================== -->

            <div class="mt-5">

                <div class="mb-4">

                    <span class="nora-hero-eyebrow">
                        VENDAS
                    </span>

                    <h2 class="nora-section-title mt-2 mb-2">
                        Estatísticas de vendas
                    </h2>

                    <p class="nora-section-subtitle mb-0">
                        Resumo das vendas e encomendas da loja.
                    </p>

                </div>


                <div class="row g-4">


                    <!-- TOTAL DE VENDAS -->

                    <div class="col-md-6 col-xl-3">

                        <div class="nora-admin-card">

                            <span class="nora-admin-card-label">
                                Vendas totais
                            </span>

                            <strong class="nora-admin-card-number">

                                <?= number_format(
                                    $totalSales,
                                    2,
                                    ',',
                                    '.'
                                ) ?>

                                €

                            </strong>

                            <p>
                                Valor total das encomendas não canceladas.
                            </p>

                        </div>

                    </div>


                    <!-- PRODUTOS VENDIDOS -->

                    <div class="col-md-6 col-xl-3">

                        <div class="nora-admin-card">

                            <span class="nora-admin-card-label">
                                Produtos vendidos
                            </span>

                            <strong class="nora-admin-card-number">
                                <?= $totalProductsSold ?>
                            </strong>

                            <p>
                                Unidades incluídas nas encomendas.
                            </p>

                        </div>

                    </div>


                    <!-- ENCOMENDAS PAGAS -->

                    <div class="col-md-6 col-xl-3">

                        <div class="nora-admin-card">

                            <span class="nora-admin-card-label">
                                Encomendas pagas
                            </span>

                            <strong class="nora-admin-card-number">
                                <?= $paidOrders ?>
                            </strong>

                            <p>
                                Encomendas pagas ou em processamento.
                            </p>

                        </div>

                    </div>


                    <!-- ENCOMENDAS PENDENTES -->

                    <div class="col-md-6 col-xl-3">

                        <div class="nora-admin-card">

                            <span class="nora-admin-card-label">
                                Encomendas pendentes
                            </span>

                            <strong class="nora-admin-card-number">
                                <?= $pendingOrders ?>
                            </strong>

                            <p>
                                Encomendas que aguardam processamento.
                            </p>

                        </div>

                    </div>


                </div>

            </div>


            <!-- =================================================
                 MENSAGEM
            ================================================== -->

            <div class="nora-admin-welcome mt-5">

                <h2>
                    Área de administração NŌRA
                </h2>

                <p>
                    A partir deste painel poderá gerir os principais
                    conteúdos da loja, acompanhar as encomendas dos
                    clientes e consultar as estatísticas de vendas.
                </p>

            </div>


        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/../includes/footer.php';

?>