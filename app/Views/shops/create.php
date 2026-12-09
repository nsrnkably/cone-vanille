<div class="shop-page">

    <h1 class="shop-page__title">Ajouter une crèmerie</h1>

    <form class="shop-form" method="post" action="/shops/create">

        <div class="shop-form__field shop-form__field--full">
            <label class="shop-form__label" for="name">Nom</label>

            <input
                class="shop-form__control"
                type="text"
                id="name"
                name="name"
                required
            >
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
            ></textarea>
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
                required
            >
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
                required
            >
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
                    <option value="<?= e($province['id']) ?>">
                        <?= e($province['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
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
                    <option value="<?= e($city['id']) ?>">
                        <?= e($city['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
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
                    >

                    <label
                        class="shop-form__option-label"
                        for="category-<?= e($category['id']) ?>"
                    >
                        <?= e($category['name']) ?>
                    </label>

                </div>

            <?php endforeach; ?>

        </fieldset>

        <button
            class="shop-form__button shop-form__button--primary"
            type="submit"
        >
            Ajouter la crèmerie
        </button>

    </form>

</div>