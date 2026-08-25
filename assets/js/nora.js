document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // OLLIE
    // =====================================================

    const ollie = document.getElementById('noraOllie');

    if (ollie) {

        // =================================================
        // MOSTRAR OLLIE
        // =================================================

        function showOllie() {

            ollie.classList.add('is-visible');

        }


        // =================================================
        // ESCONDER OLLIE
        // =================================================

        function hideOllie() {

            ollie.classList.remove('is-visible');

        }


        // =================================================
        // CICLO INICIAL
        // =================================================

        setTimeout(function () {

            showOllie();

        }, 300);


        // =================================================
        // SAÍDA
        // =================================================

        setTimeout(function () {

            hideOllie();

        }, 7000);

    }


    // =====================================================
    // QUANTIDADE DO PRODUTO
    // =====================================================

    const quantityInput =
        document.getElementById('quantity');

    const quantityFeedback =
        document.getElementById('quantityFeedback');


    if (quantityInput && quantityFeedback) {

        function updateQuantityFeedback() {

            let quantity =
                parseInt(quantityInput.value, 10);

            const min =
                parseInt(quantityInput.min, 10) || 1;

            const max =
                parseInt(quantityInput.max, 10) || 1;


            // ---------------------------------------------
            // CORRIGIR VALOR ABAIXO DO MÍNIMO
            // ---------------------------------------------

            if (isNaN(quantity) || quantity < min) {

                quantity = min;

                quantityInput.value = quantity;

            }


            // ---------------------------------------------
            // CORRIGIR VALOR ACIMA DO STOCK
            // ---------------------------------------------

            if (quantity > max) {

                quantity = max;

                quantityInput.value = quantity;

            }


            // ---------------------------------------------
            // ATUALIZAR MENSAGEM
            // ---------------------------------------------

            if (quantity === 1) {

                quantityFeedback.textContent =
                    '1 unidade selecionada.';

            } else {

                quantityFeedback.textContent =
                    quantity + ' unidades selecionadas.';

            }

        }


        // Atualizar enquanto escreve/altera
        quantityInput.addEventListener(
            'input',
            updateQuantityFeedback
        );


        // Atualizar quando termina a alteração
        quantityInput.addEventListener(
            'change',
            updateQuantityFeedback
        );


        // Executar imediatamente ao carregar
        updateQuantityFeedback();

    }

});