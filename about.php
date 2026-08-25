<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Sobre nós — NŌRA';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

?>


<main>


    <!-- =================================================
         CABEÇALHO
         ================================================= -->

    <section class="nora-section pb-4">

        <div class="container">

            <span class="nora-hero-eyebrow">
                NŌRA
            </span>

            <h1 class="nora-section-title mt-2">
                Sobre nós
            </h1>

            <p class="nora-section-subtitle">
                Uma loja criada para cuidar de quem faz parte da família.
            </p>

        </div>

    </section>


    <!-- =================================================
         INTRODUÇÃO
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="row g-5 align-items-center">


                <div class="col-lg-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <span class="nora-hero-eyebrow">
                            A NŌRA
                        </span>

                        <h2 class="h3 mt-2 mb-4">
                            Cuidar começa nos pequenos detalhes.
                        </h2>

                        <p class="text-muted">

                            A NŌRA nasceu com uma ideia simples:
                            criar uma loja online dedicada ao bem-estar
                            e ao cuidado dos animais de companhia.

                        </p>

                        <p class="text-muted mb-0">

                            Procuramos reunir produtos úteis, funcionais
                            e pensados para tornar o dia a dia dos animais
                            e dos seus tutores mais simples e agradável.

                        </p>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                        <span class="nora-hero-eyebrow">
                            A NOSSA VISÃO
                        </span>

                        <h2 class="h3 mt-2 mb-4">
                            Mais do que uma loja.
                        </h2>

                        <p class="text-muted">

                            Queremos construir uma experiência de compra
                            simples, clara e confiável, onde encontrar
                            produtos para cães e gatos seja fácil.

                        </p>

                        <p class="text-muted mb-0">

                            Acreditamos que os animais fazem parte da
                            família e merecem produtos escolhidos com
                            atenção e responsabilidade.

                        </p>

                    </div>

                </div>


            </div>

        </div>

    </section>


    <!-- =================================================
         VALORES
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="text-center mb-5">

                <span class="nora-hero-eyebrow">
                    OS NOSSOS VALORES
                </span>

                <h2 class="nora-section-title mt-2">
                    O que representa a NŌRA
                </h2>

                <p class="nora-section-subtitle mx-auto">
                    Princípios que queremos levar para cada compra.
                </p>

            </div>


            <div class="row g-4">


                <!-- QUALIDADE -->

                <div class="col-md-4">

                    <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                        <span class="nora-hero-eyebrow">
                            01
                        </span>

                        <h3 class="h4 mt-2 mb-3">
                            Qualidade
                        </h3>

                        <p class="text-muted mb-0">

                            Procuramos disponibilizar produtos que
                            correspondam às necessidades dos animais
                            e dos seus tutores.

                        </p>

                    </div>

                </div>


                <!-- CUIDADO -->

                <div class="col-md-4">

                    <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                        <span class="nora-hero-eyebrow">
                            02
                        </span>

                        <h3 class="h4 mt-2 mb-3">
                            Cuidado
                        </h3>

                        <p class="text-muted mb-0">

                            Cada detalhe da experiência NŌRA é pensado
                            com atenção ao conforto e bem-estar dos
                            animais.

                        </p>

                    </div>

                </div>


                <!-- SIMPLICIDADE -->

                <div class="col-md-4">

                    <div class="bg-white rounded-4 shadow-sm p-4 h-100">

                        <span class="nora-hero-eyebrow">
                            03
                        </span>

                        <h3 class="h4 mt-2 mb-3">
                            Simplicidade
                        </h3>

                        <p class="text-muted mb-0">

                            Queremos tornar a compra online simples,
                            intuitiva e agradável, desde a escolha
                            do produto até à entrega.

                        </p>

                    </div>

                </div>


            </div>

        </div>

    </section>


    <!-- =================================================
         CÃES E GATOS
         ================================================= -->

    <section class="pb-5">

        <div class="container">

            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                <div class="row align-items-center g-4">


                    <div class="col-lg-8">

                        <span class="nora-hero-eyebrow">
                            PARA ELES
                        </span>

                        <h2 class="h3 mt-2 mb-3">
                            Pensada para cães e gatos.
                        </h2>

                        <p class="text-muted mb-0">

                            Na NŌRA encontrarás uma seleção de produtos
                            pensados para diferentes necessidades,
                            momentos e rotinas dos animais de companhia.

                        </p>

                    </div>


                    <div class="col-lg-4 text-lg-end">

                        <a
                            href="/nora/shop/products.php"
                            class="btn-nora btn-nora-primary"
                        >
                            Explorar a loja
                        </a>

                    </div>


                </div>

            </div>

        </div>

    </section>


    <!-- =================================================
         CTA FINAL
         ================================================= -->

    <section class="nora-section pt-0">

        <div class="container">

            <div class="text-center">

                <span class="nora-hero-eyebrow">
                    NŌRA
                </span>

                <h2 class="nora-section-title mt-2">
                    Faça parte da nossa história.
                </h2>

                <p class="nora-section-subtitle mx-auto">
                    Descubra os produtos disponíveis na nossa loja.
                </p>

                <a
                    href="/nora/shop/products.php"
                    class="btn-nora btn-nora-primary mt-3"
                >
                    Ver produtos
                </a>

            </div>

        </div>

    </section>


</main>


<?php

require_once __DIR__ . '/includes/footer.php';

?>