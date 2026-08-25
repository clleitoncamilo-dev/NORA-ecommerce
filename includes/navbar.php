<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);

?>

<nav class="navbar navbar-expand-lg nora-navbar sticky-top">

    <div class="container">

        <a
            class="navbar-brand nora-brand"
            href="/nora/"
        >
            NŌRA
        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#noraNavbar"
            aria-controls="noraNavbar"
            aria-expanded="false"
            aria-label="Abrir menu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>


        <div
            class="collapse navbar-collapse"
            id="noraNavbar"
        >

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a
                        class="nav-link nora-nav-link"
                        href="/nora/"
                    >
                        Início
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link nora-nav-link"
                        href="/nora/shop/products.php"
                    >
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link nora-nav-link"
                        href="/nora/about.php"
                    >
                        Sobre
                    </a>
                </li>

            </ul>


            <div class="d-flex align-items-center gap-3">

                <a
                    href="<?= $isLoggedIn
                        ? '/nora/account/profile.php'
                        : '/nora/auth/login.php'
                    ?>"
                >
                    Conta
                </a>

                <a href="/nora/cart/cart.php">
                    Carrinho
                </a>

            </div>

        </div>

    </div>

</nav>