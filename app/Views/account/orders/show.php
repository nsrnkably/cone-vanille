<section class="account-card account-card--orders order-detail">

    <h1 class="account-card__title">Détail de la commande</h1>

    <header class="order-detail__header">

        <h2 class="order-list__number">
            <?= e($order['order_number']) ?>
        </h2>

        <p class="order-detail__status <?= $order['status'] === 'paid'
            ? 'order-detail__status--paid'
            : 'order-detail__status--cancelled' ?>">
            <?= $order['status'] === 'paid' ? 'Payée' : 'Annulée' ?>
        </p>

    </header>

    <p class="order-detail__date">
        Date de commande :
        <?= e(date('d/m/Y', strtotime($order['created_at']))) ?>
    </p>

    <h2 class="order-detail__subtitle">Articles commandés</h2>

    <?php if (empty($items)): ?>

        <p>Aucun article dans cette commande.</p>

    <?php else: ?>

        <div class="order-detail__table-container">

            <table class="order-detail__table">

                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Prix unitaire</th>
                        <th scope="col">Sous-total</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($items as $item): ?>

                        <tr>
                            <td><?= e($item['product_name']) ?></td>
                            <td><?= e($item['quantity']) ?></td>
                            <td><?= e(number_format((float) $item['unit_price'], 2, ',', ' ')) ?> $</td>
                            <td><?= e(number_format((float) $item['subtotal'], 2, ',', ' ')) ?> $</td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <div class="order-detail__total">

        <p>Montant total</p>

        <p class="order-list__total">
            <?= e(number_format((float) ($order['total_amount'] ?? 0), 2, ',', ' ')) ?> $
        </p>

    </div>

    <a class="account-card__button account-card__button--primary"
       href="/account/orders">
        Retour à mes commandes
    </a>

</section>