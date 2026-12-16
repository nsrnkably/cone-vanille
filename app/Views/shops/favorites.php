<?php /** @var array $shops */ ?>
<div class="shops-page layout-container">

    <h2 class="shops-page__title">Mes favoris</h2>

    <?php if ($shops): ?>
        <?php require __DIR__ . '/../partials/shop_list.php'; ?>
    <?php else: ?>
        <p>Vous n'avez pas encore de crèmerie favorite. <a href="/">Découvrir les crèmeries</a></p>
    <?php endif; ?>

</div>