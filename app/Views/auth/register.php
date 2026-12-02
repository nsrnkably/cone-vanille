<?php
/** @var string $title */
/** @var string $test */
/** @var array $old */
/** @var array|null $flash */

// Scripts propres à cette page : le gabarit base.php les ajoutera en bas de page
$scripts = [
    '/assets/js/components/password-toggle.js',
    '/assets/js/password.js',
];
?>
<div class="auth-page">
	<div class="auth-card">
		<div class="auth-card__form">
			<div class="auth-card__header">
				<img class="auth-card__badge" src="/assets/img/logo-cone-cremerie-final.svg" alt="Cône Crèmerie">
				<div class="auth-card__theme-toggle" data-theme-toggle></div>
			</div>
			<h1 class="auth-card__title">Créez votre compte</h1>
			<p class="auth-card__subtitle">Rejoignez Cône pour découvrir et partager vos crèmeries préférées.</p>

			<?php if (!empty($flash)): ?>
				<div class="auth-form__success" role="status">
					<p><?= e($flash['message']) ?></p>
				</div>
			<?php endif; ?>

			<form method="post" action="/register" class="auth-form">
				<?php if (!empty($errors['form'])): ?>
					<div class="auth-form__alert" role="alert">
						<p><?= e($errors['form']) ?></p>
					</div>
				<?php endif; ?>

				<div class="auth-form__field">
					<label for="email">Courriel</label>
					<input
						type="email"
						id="email"
						name="email"
						value="<?= e($old['email'] ?? '') ?>"
						placeholder="nom@exemple.com"
						autocomplete="email"
						maxlength="255"
						required
						<?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>
					>
					<?php if (isset($errors['email'])): ?>
						<p class="auth-form__error" id="email-error"><?= e($errors['email']) ?></p>
					<?php endif; ?>
				</div>

				<div class="auth-form__field">
					<label for="first_name">Prénom</label>
					<input
						type="text"
						id="first_name"
						name="first_name"
						value="<?= e($old['first_name'] ?? '') ?>"
						placeholder="Votre prénom"
						autocomplete="given-name"
						maxlength="60"
						required
						<?= isset($errors['first_name']) ? 'aria-invalid="true" aria-describedby="first_name-error"' : '' ?>
					>
					<?php if (isset($errors['first_name'])): ?>
						<p class="auth-form__error" id="first_name-error"><?= e($errors['first_name']) ?></p>
					<?php endif; ?>
				</div>

				<div class="auth-form__field">
					<label for="last_name">Nom</label>
					<input
						type="text"
						id="last_name"
						name="last_name"
						value="<?= e($old['last_name'] ?? '') ?>"
						placeholder="Votre nom"
						autocomplete="family-name"
						maxlength="60"
						required
						<?= isset($errors['last_name']) ? 'aria-invalid="true" aria-describedby="last_name-error"' : '' ?>
					>
					<?php if (isset($errors['last_name'])): ?>
						<p class="auth-form__error" id="last_name-error"><?= e($errors['last_name']) ?></p>
					<?php endif; ?>
				</div>

				<div class="auth-form__field">
					<label for="password">
						Mot de passe
						<span class="auth-form__hint">(au moins 8 caractères, une majuscule et un chiffre)</span>
					</label>
					<password-toggle class="auth-form__password-wrapper" button-class="auth-form__toggle-password">
						<input
							type="password"
							id="password"
							name="password"
							autocomplete="new-password"
							required
							aria-describedby="password-criteria<?= isset($errors['password']) ? ' password-error' : '' ?>"
							<?= isset($errors['password']) ? 'aria-invalid="true"' : '' ?>
						>
					</password-toggle>
					<ul id="password-criteria" class="auth-form__criteria">
						<?php foreach (Validator::passwordChecks('') as $rule => $check): ?>
							<li data-rule="<?= e($rule) ?>"><?= e($check['label']) ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if (isset($errors['password'])): ?>
						<p class="auth-form__error" id="password-error"><?= e($errors['password']) ?></p>
					<?php endif; ?>
				</div>

				<div class="auth-form__field">
					<label for="password_confirmation">Confirmer le mot de passe</label>
					<password-toggle class="auth-form__password-wrapper" button-class="auth-form__toggle-password">
						<input
							type="password"
							id="password_confirmation"
							name="password_confirmation"
							autocomplete="new-password"
							required
							<?= isset($errors['password_confirmation']) ? 'aria-invalid="true" aria-describedby="password_confirmation-error"' : '' ?>
						>
					</password-toggle>
					<?php if (isset($errors['password_confirmation'])): ?>
						<p class="auth-form__error" id="password_confirmation-error"><?= e($errors['password_confirmation']) ?></p>
					<?php endif; ?>
				</div>

				<button type="submit" class="auth-form__submit">Créer mon compte</button>
			</form>
			<p class="auth-card__switch">Déjà un compte ? <a href="/login">Se connecter</a></p>
			<p class="auth-card__footer">&copy; 2026 Cône Vanille. Tous droits réservés.</p>
		</div>
	</div>
</div>