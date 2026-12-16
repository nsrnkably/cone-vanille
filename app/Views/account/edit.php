<?php
/** @var string $email */
/** @var bool $hasProfile */
/** @var array $provinces */
/** @var array $cities */
$errors = $errors ?? [];
$old = $old ?? [];

// Paragraphe d'erreur d'un champ, avec l'id que réutilise validation.js.
$error = fn(string $field, string $id): string => isset($errors[$field])
    ? '<p class="account-form__error" id="' . $id . '-error">' . e($errors[$field]) . '</p>'
    : '';
?>
<div class="layout-grid">
	<section class="account-card">
		<h1 class="account-card__title">Modifier mon profil</h1>

		<form method="post" action="/account/edit" class="account-card__form"
		      data-validate data-error-class="account-form__error">

			<?php if (isset($errors['general'])): ?>
				<p class="account-form__error" role="alert"><?= e($errors['general']) ?></p>
			<?php endif; ?>

			<p class="account-card__text">Courriel : <strong><?= e($email) ?></strong> (ne peut pas être modifié)</p>
			<p class="account-card__text"><span class="account-form__required" aria-hidden="true">*</span> Champs obligatoires</p>

			<div>
				<label for="first_name">Prénom <span class="account-form__required" aria-hidden="true">*</span></label>
				<input type="text" id="first_name" name="first_name" maxlength="60" required
				       autocomplete="given-name" value="<?= e($old['first_name'] ?? '') ?>">
				<?= $error('first_name', 'first_name') ?>
			</div>

			<div>
				<label for="last_name">Nom <span class="account-form__required" aria-hidden="true">*</span></label>
				<input type="text" id="last_name" name="last_name" maxlength="60" required
				       autocomplete="family-name" value="<?= e($old['last_name'] ?? '') ?>">
				<?= $error('last_name', 'last_name') ?>
			</div>

			<?php if ($hasProfile): ?>
				<div>
					<label for="phone">Téléphone <span class="account-form__hint">(facultatif)</span></label>
					<input type="tel" id="phone" name="phone" maxlength="20"
					       autocomplete="tel" value="<?= e($old['phone'] ?? '') ?>">
					<?= $error('phone', 'phone') ?>
				</div>

				<div>
					<label for="address">Adresse <span class="account-form__hint">(facultatif)</span></label>
					<input type="text" id="address" name="address" maxlength="255"
					       autocomplete="street-address" value="<?= e($old['address'] ?? '') ?>">
					<?= $error('address', 'address') ?>
				</div>

				<div>
					<label for="province">Province <span class="account-form__hint">(facultatif)</span></label>
					<select id="province" name="province_id">
						<option value="">Choisir une province</option>
						<?php foreach ($provinces as $province): ?>
							<option value="<?= (int) $province['id'] ?>" <?= (string) ($old['province_id'] ?? '') === (string) $province['id'] ? 'selected' : '' ?>>
								<?= e($province['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div>
					<label for="city">Ville <span class="account-form__hint">(facultatif)</span></label>
					<select id="city" name="city_id">
						<option value="">Choisir une ville</option>
						<?php foreach ($cities as $city): ?>
							<option value="<?= (int) $city['id'] ?>" <?= (string) ($old['city_id'] ?? '') === (string) $city['id'] ? 'selected' : '' ?>>
								<?= e($city['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?= $error('city_id', 'city') ?>
				</div>

				<div>
					<label for="postal_code">Code postal <span class="account-form__hint">(facultatif, A1A 1A1)</span></label>
					<input type="text" id="postal_code" name="postal_code" maxlength="7"
					       autocomplete="postal-code" value="<?= e($old['postal_code'] ?? '') ?>">
					<?= $error('postal_code', 'postal_code') ?>
				</div>

				<div>
					<label for="birth_date">Date de naissance <span class="account-form__hint">(facultatif)</span></label>
					<input type="date" id="birth_date" name="birth_date" max="<?= date('Y-m-d') ?>"
					       autocomplete="bday" value="<?= e($old['birth_date'] ?? '') ?>">
					<?= $error('birth_date', 'birth_date') ?>
				</div>
			<?php endif; ?>

			<div class="account-card__actions">
				<button class="account-card__button account-card__button--primary" type="submit">Enregistrer</button>
				<a class="account-card__button account-card__button--primary" href="/account">Annuler</a>
			</div>
		</form>
	</section>
</div>