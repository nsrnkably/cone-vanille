<?php
/** @var array $shop */
// Vérifie si l'utilisateur peut modifier la crèmerie.
$canEdit = Auth::getRole() === 'admin'
    || (Auth::getRole() === 'owner'
        && (int) $shop['owner_id'] === Auth::id());
?>

<article class="shop-detail">

    <header class="shop-detail__header">

        <h1 class="shop-detail__title">
            <?= e($shop['name']) ?>
        </h1>

        <?php if ($canEdit): ?>
            <a class="shop-detail__edit-link"
               href="/shops/<?= e($shop['id']) ?>/edit">
                Modifier la crèmerie
            </a>
        <?php endif; ?>

    </header>

    <section class="shop-detail__section shop-detail__address">

        <h2 class="shop-detail__section-title">Adresse</h2>

        <p>
            <?= e($shop['address']) ?><br>
            <?= e($shop['city']) ?>,
            <?= e($shop['province']) ?><br>
            <?= e($shop['postal_code']) ?>
        </p>

    </section>

    <?php if (!empty($shop['description'])): ?>

        <section class="shop-detail__section shop-detail__section--description">

            <h2 class="shop-detail__section-title">Description</h2>

            <p class="shop-detail__description">
                <?= e($shop['description']) ?>
            </p>

        </section>

    <?php endif; ?>

    <?php if (!empty($shop['categories'])): ?>

        <section class="shop-detail__section shop-detail__section--categories">

            <h2 class="shop-detail__section-title">Catégories</h2>

            <ul class="shop-detail__categories">

                <?php foreach ($shop['categories'] as $category): ?>

                    <li class="shop-detail__category">
                        <?= e($category['name']) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>

    <?php endif; ?>

    <?php if (!empty($shop['images'])): ?>

        <section class="shop-detail__section">

            <h2 class="shop-detail__section-title">Photos</h2>

            <ul class="shop-detail__gallery">

                <?php foreach ($shop['images'] as $image): ?>

                    <li>
                        <figure class="shop-detail__figure">

                            <img
                                class="shop-detail__image"
                                src="<?= e($image['image_url']) ?>"
                                alt="<?= e($shop['name']) ?>"
                                loading="lazy"
                            >

                        </figure>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>

    <?php endif; ?>

</article>