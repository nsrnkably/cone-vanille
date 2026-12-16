<?php
/** @var array $shop */
/** @var bool $isFavorite */
$isFavorite = $isFavorite ?? false;
?>
<?php if (Auth::getRole() === 'client'): ?>
    <favorite-toggle>
        <form class="shop-detail__favorite-form" method="post"
              action="/shops/<?= (int) $shop['id'] ?>/favorites<?= $isFavorite ? '/delete' : '' ?>">
            <button class="shop-detail__favorite-button" type="submit">
                <?= $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>
            </button>
        </form>
    </favorite-toggle>
<?php elseif (!Auth::check()): ?>
    <p class="shop-detail__login-hint">
        <a href="/login">Connectez-vous</a> pour ajouter cette crèmerie à vos favoris.
    </p>
<?php endif; ?>