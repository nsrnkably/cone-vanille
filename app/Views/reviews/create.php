<?php
/** @var array $shop */
/** @var bool $alreadyReviewed */

$errors = $errors ?? [];
$old = $old ?? [];
?>

<?php if (isset($errors['general'])): ?>

    <p role="alert">
        <?= e($errors['general']) ?>
    </p>

<?php endif; ?>

<?php if ($alreadyReviewed): ?>

    <?php if (!isset($errors['general'])): ?>

        <p>Vous avez déjà publié un avis pour cette crèmerie.</p>

    <?php endif; ?>

<?php else: ?>

    <form method="post" action="/shops/<?= e($shop['id']) ?>/reviews">

        <div>

            <label for="review-rating">Note</label>

            <select id="review-rating" name="rating" required>

                <option value="">Choisir une note</option>

                <?php for ($rating = 1; $rating <= 5; $rating++): ?>

                    <option
                        value="<?= $rating ?>"
                        <?= ($old['rating'] ?? '') === (string) $rating ? 'selected' : '' ?>
                    >
                        <?= $rating ?>/5
                    </option>

                <?php endfor; ?>

            </select>

            <?php if (isset($errors['rating'])): ?>

                <p role="alert">
                    <?= e($errors['rating']) ?>
                </p>

            <?php endif; ?>

        </div>

        <div>

            <label for="review-text">Avis</label>

            <textarea
                id="review-text"
                name="text"
                rows="8"
                maxlength="400"
                required
            ><?= e($old['text'] ?? '') ?></textarea>

            <?php if (isset($errors['text'])): ?>

                <p role="alert">
                    <?= e($errors['text']) ?>
                </p>

            <?php endif; ?>

        </div>

        <button type="submit">Publier l'avis</button>

    </form>

<?php endif; ?>