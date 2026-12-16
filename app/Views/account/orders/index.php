<section class="account-card account-card--orders">

    <h1 class="account-card__title">Mes commandes</h1>

    <?php if (empty($orders)): ?>

        <p class="account-card__text">
            Vous n'avez encore aucune commande.
        </p>

    <?php else: ?>

        <p class="account-card__text">
            Consultez l'historique de vos commandes.
        </p>

        <div class="order-list">

            <?php foreach ($orders as $order): ?>

                <article class="order-list__item">

                    <header class="order-list__header">

                        <h2 class="order-list__number">
                            <?= e($order['order_number']) ?>
                        </h2>

                        <p class="order-list__status <?= $order['status'] === 'paid'
                            ? 'order-detail__status--paid'
                            : 'order-detail__status--cancelled' ?>">
                            <?= $order['status'] === 'paid' ? 'Payée' : 'Annulée' ?>
                        </p>

                    </header>

                    <div class="order-list__details">

                        <div>
                            <p class="account-card__label">
                                Date de commande
                            </p>

                            <p class="account-card__value">
                                <?= e(date('d/m/Y', strtotime($order['created_at']))) ?>
                            </p>
                        </div>

                        <div>
                            <p class="account-card__label">
                                Montant total
                            </p>

                            <p class="order-list__total">
                                <?= e(number_format((float) ($order['total_amount'] ?? 0), 2, ',', ' ')) ?> $
                            </p>
                        </div>

                        <a class="account-card__button account-card__button--primary"
                           href="/account/orders/<?= e($order['id']) ?>"
                           aria-label="Voir la commande <?= e($order['order_number']) ?>">
                            Voir la commande
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <a class="account-card__link" href="/account">
        Retour à mon compte
    </a>

</section>