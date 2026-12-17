<?php
$errors = $errors ?? [];

// Initialise le formulaire avec les données de la crèmerie.
if (!isset($old)) {
    $old = $shop;

    // Récupère les identifiants des catégories associées.
    $old['category_ids'] = [];

    foreach ($shop['categories'] as $category) {
        $old['category_ids'][] = $category['id'];
    }

    // Récupère les URL des images existantes.
    $old['images'] = [];

    foreach ($shop['images'] as $image) {
        $old['images'][] = $image['image_url'];
    }
}

$images = $old['images'] ?? [];
$imageError = $errors['images'] ?? null;
?>

<div class="shop-page">

    <h1 class="shop-page__title">Modifier une crèmerie</h1>

    <form class="shop-form" method="post" action="/shops/<?= e($shop['id']) ?>/edit" enctype="multipart/form-data" data-validate data-error-class="shop-form__error">
        <?php if (isset($errors['general'])): ?>
            <p class="shop-form__error"><?= e($errors['general']) ?></p>
        <?php endif; ?>

        <div class="shop-form__field shop-form__field--full">
            <label class="shop-form__label" for="name">Nom</label>

            <input
                class="shop-form__control"
                type="text"
                id="name"
                name="name"
                value="<?= e($old['name'] ?? '') ?>"
                maxlength="150"
                required
            >

            <?php if (isset($errors['name'])): ?>
                <p id="name-error" class="shop-form__error"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="shop-form__field shop-form__field--full">
            <label class="shop-form__label" for="description">
                Description
            </label>

            <textarea
                class="shop-form__control shop-form__control--textarea"
                id="description"
                name="description"
                rows="8"
            ><?= e($old['description'] ?? '') ?></textarea>
        </div>

        <div class="shop-form__field shop-form__field--full">
            <label class="shop-form__label" for="address">
                Adresse
            </label>

            <input
                class="shop-form__control"
                type="text"
                id="address"
                name="address"
                value="<?= e($old['address'] ?? '') ?>"
                maxlength="255"
                required
            >

            <?php if (isset($errors['address'])): ?>
                <p id="address-error" class="shop-form__error"><?= e($errors['address']) ?></p>
            <?php endif; ?>
        </div>

        <div class="shop-form__field shop-form__field--full">
            <label class="shop-form__label" for="postal_code">
                Code postal
            </label>

            <input
                class="shop-form__control"
                type="text"
                id="postal_code"
                name="postal_code"
                value="<?= e($old['postal_code'] ?? '') ?>"
                required
            >

            <?php if (isset($errors['postal_code'])): ?>
                <p id="postal_code-error" class="shop-form__error"><?= e($errors['postal_code']) ?></p>
            <?php endif; ?>
        </div>

        <div class="shop-form__field">
            <label class="shop-form__label" for="province">
                Province
            </label>

            <select
                class="shop-form__control"
                id="province"
                name="province_id"
                required
            >
                <option value="">Choisir une province</option>

                <?php foreach ($provinces as $province): ?>
                    <option
                        value="<?= e($province['id']) ?>"
                        <?= ($old['province_id'] ?? '') == $province['id'] ? 'selected' : '' ?>
                    >
                        <?= e($province['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors['province_id'])): ?>
                <p id="province-error" class="shop-form__error"><?= e($errors['province_id']) ?></p>
            <?php endif; ?>
        </div>

        <div class="shop-form__field">
            <label class="shop-form__label" for="city">
                Ville
            </label>

            <select
                class="shop-form__control"
                id="city"
                name="city_id"
                required
            >
                <option value="">Choisir une ville</option>

                <?php foreach ($cities as $city): ?>
                    <option
                        value="<?= e($city['id']) ?>"
                        <?= ($old['city_id'] ?? '') == $city['id'] ? 'selected' : '' ?>
                    >
                        <?= e($city['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors['city_id'])): ?>
                <p id="city-error" class="shop-form__error"><?= e($errors['city_id']) ?></p>
            <?php endif; ?>
        </div>

        <?php require __DIR__ . '/../partials/shop_image_fields.php'; ?>

        <fieldset class="shop-form__group shop-form__group--categories">

            <legend class="shop-form__legend">
                Catégories (au moins une)
            </legend>

            <?php foreach ($categories as $category): ?>
                <div class="shop-form__option">
                    <input
                        class="shop-form__checkbox"
                        type="checkbox"
                        id="category-<?= e($category['id']) ?>"
                        name="category_ids[]"
                        value="<?= e($category['id']) ?>"
                        <?= in_array($category['id'], $old['category_ids'] ?? []) ? 'checked' : '' ?>
                    >

                    <label
                        class="shop-form__option-label"
                        for="category-<?= e($category['id']) ?>"
                    >
                        <?= e($category['name']) ?>
                    </label>
                </div>
            <?php endforeach; ?>

            <?php if (isset($errors['category_ids'])): ?>
                <p class="shop-form__error"><?= e($errors['category_ids']) ?></p>
            <?php endif; ?>

        </fieldset>

        <button
            class="shop-form__button shop-form__button--primary"
            type="submit"
        >
            Modifier la crèmerie
        </button>

    </form>

    <section class="shop-page__delete">

        <h2>Supprimer la crèmerie</h2>

        <p>Cette action supprimera définitivement la crèmerie.</p>

        <form method="post"
            action="/shops/<?= e($shop['id']) ?>/delete"
            onsubmit="return confirm('Voulez-vous vraiment supprimer cette crèmerie ?');">

            <button class="shop-page__delete-button" type="submit">
                Supprimer la crèmerie
            </button>

        </form>

    </section>

</div>