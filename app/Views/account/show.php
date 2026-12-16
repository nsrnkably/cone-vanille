<?php
/** @var array $user */
/** @var array|null $profile */

// Affiche une valeur, ou « Non renseigné » si elle est vide.
$show = fn(?string $value): string => ($value !== null && $value !== '')
    ? e($value)
    : '<span class="account-card__empty">Non renseigné</span>';
?>
<div class="layout-grid">
	<section class="account-card">
		<h1 class="account-card__title">Mon compte</h1>

		<dl class="account-card__details">
			<div class="account-card__item">
				<dt class="account-card__label">Courriel</dt>
				<dd class="account-card__value"><?= e($user['email']) ?></dd>
			</div>
			<div class="account-card__item">
				<dt class="account-card__label">Prénom</dt>
				<dd class="account-card__value"><?= e($user['first_name']) ?></dd>
			</div>
			<div class="account-card__item">
				<dt class="account-card__label">Nom</dt>
				<dd class="account-card__value"><?= e($user['last_name']) ?></dd>
			</div>

			<?php if ($profile): ?>
				<div class="account-card__item">
					<dt class="account-card__label">Téléphone</dt>
					<dd class="account-card__value"><?= $show($profile['phone']) ?></dd>
				</div>
				<div class="account-card__item">
					<dt class="account-card__label">Adresse</dt>
					<dd class="account-card__value"><?= $show($profile['address']) ?></dd>
				</div>
				<div class="account-card__item">
					<dt class="account-card__label">Ville</dt>
					<dd class="account-card__value">
						<?= $profile['city'] ? e($profile['city'] . ', ' . $profile['province']) : $show(null) ?>
					</dd>
				</div>
				<div class="account-card__item">
					<dt class="account-card__label">Code postal</dt>
					<dd class="account-card__value"><?= $show($profile['postal_code']) ?></dd>
				</div>
				<div class="account-card__item">
					<dt class="account-card__label">Date de naissance</dt>
					<dd class="account-card__value">
						<?= $profile['birth_date'] ? e(date('d/m/Y', strtotime($profile['birth_date']))) : $show(null) ?>
					</dd>
				</div>
			<?php endif; ?>
		</dl>

		<div class="account-card__actions">
			<a class="account-card__button account-card__button--primary" href="/account/edit">Modifier mon profil</a>
			<?php if (Auth::getRole() === 'client'): ?>
				<a class="account-card__button account-card__button--primary" href="/account/orders">Mes commandes</a>
			<?php endif; ?>
		</div>
	</section>
</div>