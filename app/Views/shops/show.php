<?php
/** @var array $shop */
/** @var array $reviews */
/** @var bool $canReview */
/** @var bool $isFavorite */

// Charge le script de publication des avis.
$scripts = [
    '/assets/js/reviews.js',
    '/assets/js/components/favorite-toggle.js',
];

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

        <?php require __DIR__ . '/../partials/favorite_button.php'; ?>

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

<section class="shop-reviews">

    <h2 class="shop-reviews__title">Avis</h2>

    <?php if ($shop['average_rating'] !== null): ?>

        <p class="shop-reviews__summary">
            Note moyenne : <?= e($shop['average_rating']) ?>/5
        </p>

    <?php endif; ?>

    <?php if (empty($reviews)): ?>

        <p class="shop-reviews__empty">
            Aucun avis pour le moment.
        </p>

    <?php else: ?>

        <ul class="shop-reviews__list">

            <?php foreach ($reviews as $review): ?>

                <li class="shop-reviews__item">

                    <header class="shop-reviews__header">

                        <p class="shop-reviews__author">
                            <?= e($review['first_name']) ?>
                            <?= e($review['last_name']) ?>
                        </p>

                        <p class="shop-reviews__rating">
                            <?= e($review['rating']) ?>/5
                        </p>

                        <time
                            class="shop-reviews__date"
                            datetime="<?= e(substr($review['created_at'], 0, 10)) ?>"
                        >
                            <?= e(date('d/m/Y', strtotime($review['created_at']))) ?>
                        </time>

                    </header>

                    <p class="shop-reviews__text">
                        <?= e($review['comment']) ?>
                    </p>

                </li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <?php if ($showReviewForm ?? false): ?>

            <?php require __DIR__ . '/../reviews/create.php'; ?>

        <?php elseif ($canReview): ?>

            <a class="shop-reviews__create-link"
            href="/shops/<?= e($shop['id']) ?>/reviews/create">
                Écrire un avis
            </a>

        <?php endif; ?>

</section>
