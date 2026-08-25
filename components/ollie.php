<?php

if (!isset($subtotal)) {
    $subtotal = 0;
}

$freeShippingThreshold = 50;

$amountUntilFreeShipping = max(
    0,
    $freeShippingThreshold - $subtotal
);

?>

<div
    class="nora-companion nora-ollie"
    id="noraOllie"
    aria-live="polite"
>

    <div class="nora-companion-avatar">

        <span
            class="nora-ollie-face"
            aria-hidden="true"
        >
            🐶
        </span>

    </div>


    <div class="nora-companion-content">

        <strong class="nora-companion-name">
            Ollie
        </strong>


        <?php if ($subtotal >= $freeShippingThreshold): ?>

            <p class="mb-0">
                Boa escolha! O seu pedido já tem
                <strong>envio gratuito</strong>.
            </p>

        <?php elseif ($subtotal > 0): ?>

            <p class="mb-0">

                Está quase!

                Adicione mais
                <strong>
                    € <?= number_format(
                        $amountUntilFreeShipping,
                        2,
                        ',',
                        '.'
                    ) ?>
                </strong>

                e o envio fica por nossa conta.

            </p>

        <?php else: ?>

            <p class="mb-0">
                Vamos encontrar algo especial
                para o seu companheiro?
            </p>

        <?php endif; ?>

    </div>

</div>