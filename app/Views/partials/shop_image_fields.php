<?php
// Champs d'images du formulaire de crèmerie (création et modification).
// Variables attendues :
// - $images     : liste des URL à réafficher (peut être vide)
// - $imageError : message d'erreur, ou null
$images = $images ?? [];
$imageError = $imageError ?? null;
?>
<repeatable-fields
    min="1"
    max="<?= ShopImage::MAX_IMAGES ?>"
    add-label="Ajouter une image"
    remove-label="Supprimer cette image"
    field-selector=".shop-form__field"
>
    <fieldset class="shop-form__group shop-form__group--images">
        <legend class="shop-form__legend">Images</legend>
        <p class="shop-form__hint">Pour chaque image, collez une URL ou choisissez un fichier (JPG, PNG ou WebP, 2 Mo maximum).</p>

        <?php for ($i = 1; $i <= ShopImage::MAX_IMAGES; $i++): ?>
            <div class="shop-form__field">
                <h2 class="shop-form__group-title">
                    Image <?= $i ?> <?= $i === 1 ? '(obligatoire)' : '(facultative)' ?>
                </h2>
                <image-preview class="shop-form__image-preview">
                <label class="shop-form__label" for="image<?= $i ?>_url">URL</label>
                    <input
                        class="shop-form__control"
                        type="text"
                        inputmode="url"
                        id="image<?= $i ?>_url"
                        name="images[]"
                        value="<?= e($images[$i - 1] ?? '') ?>"
                    >

                    <label class="shop-form__label" for="image<?= $i ?>_file">ou fichier</label>
                    <input
                        class="shop-form__control"
                        type="file"
                        id="image<?= $i ?>_file"
                        name="image_files[]"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <img class="shop-form__image-preview-image" alt="Aperçu de l'image <?= $i ?>" hidden>
                </image-preview>
            </div>
        <?php endfor; ?>

        <?php if ($imageError): ?>
            <p class="shop-form__error"><?= e($imageError) ?></p>
        <?php endif; ?>
    </fieldset>
</repeatable-fields>