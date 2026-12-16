<?php
/** @var array $shops */
/** @var array $filters */
/** @var array $categories */
/** @var array $provinces */
/** @var array $cities */

$scripts = [
    '/assets/js/components/search-history.js',
    '/assets/js/components/live-search.js',
    '/assets/js/cities.js',
	'/assets/js/components/favorite-toggle.js',
];
?>
<section class="shops-page" aria-labelledby="shops-page-title">
	<h2 id="shops-page-title" class="shops-page__title">Crèmeries</h2>

	<live-search api-path="/api/stores" detail-path="/shops/" results-id="shop-list">
		<form class="shops-search" method="get" action="/" role="search">
			<div class="shops-search__bar">
				<div class="shops-search__field">
					<label for="search">Rechercher une crèmerie</label>
					<search-history storage-key="cone.searchHistory">
						<input
							type="search"
							id="search"
							name="q"
							value="<?= e($filters['q']) ?>"
							placeholder="Nom de la crèmerie"
							autocomplete="off"
						>
					</search-history>
				</div>
				<button class="shops-search__submit" type="submit">Rechercher</button>
			</div>

			<div class="shops-search__location">
				<div>
					<label for="province">Province</label>
					<select id="province" name="province_id">
						<option value="">Toutes les provinces</option>
						<?php foreach ($provinces as $province): ?>
							<option value="<?= (int) $province['id'] ?>" <?= $filters['province_id'] === (int) $province['id'] ? 'selected' : '' ?>>
								<?= e($province['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div>
					<label for="city">Ville</label>
					<select id="city" name="city_id">
						<option value="">Toutes les villes</option>
						<?php foreach ($cities as $city): ?>
							<option value="<?= (int) $city['id'] ?>" <?= $filters['city_id'] === (int) $city['id'] ? 'selected' : '' ?>>
								<?= e($city['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<fieldset>
				<legend>Catégories</legend>
				<?php foreach ($categories as $category): ?>
					<div>
						<input
							type="checkbox"
							id="category-<?= (int) $category['id'] ?>"
							name="categories[]"
							value="<?= (int) $category['id'] ?>"
							<?= in_array((int) $category['id'], $filters['categories'], true) ? 'checked' : '' ?>
						>
						<label for="category-<?= (int) $category['id'] ?>"><?= e($category['name']) ?></label>
					</div>
				<?php endforeach; ?>
			</fieldset>

			<div>
				<label for="sort">Trier par</label>
				<select id="sort" name="sort">
					<option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Nom (A à Z)</option>
					<option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Note (plus élevée d'abord)</option>
					<option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Date d'ajout (plus récente d'abord)</option>
				</select>
			</div>

			<a class="shops-search__reset" href="/">Effacer</a>
			<button type="submit">Appliquer</button>
		</form>
		<?php if (!Auth::check()): ?>
			<p class="shops-page__login-hint">
				<a href="/login">Connectez-vous</a> pour enregistrer vos crèmeries favorites.
			</p>
		<?php endif; ?>
		<div id="shop-list">
			<?php require __DIR__ . '/../partials/shop_list.php'; ?>
		</div>
	</live-search>
</section>