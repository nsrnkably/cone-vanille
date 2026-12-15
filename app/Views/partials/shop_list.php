<?php /** @var array $shops */
$favoriteIds = $favoriteIds ?? [];
$isClient = Auth::getRole() === 'client';
?>
<?php if ($shops): ?>
	<p><?= count($shops) ?> crèmerie(s)</p>
	<ol>
		<?php foreach ($shops as $shop): ?>
			<li>
				<article>
					<figure>
						<a href="/shops/<?= (int) $shop['id'] ?>">
							<img
								src="<?= e($shop['image_url'] ?? '/assets/img/logo-cone-cremerie-final.svg') ?>"
								alt="<?= e($shop['name']) ?>"
								loading="lazy"
							>
						</a>
					</figure>
					<h2><a href="/shops/<?= (int) $shop['id'] ?>"><?= e($shop['name']) ?></a></h2>
					<p><?= e($shop['address']) ?>, <?= e($shop['city']) ?> (<?= e($shop['province']) ?>)</p>
					<?php if ($shop['average_rating'] !== null): ?>
						<p>Note moyenne : <?= e($shop['average_rating']) ?>/5</p>
					<?php endif; ?>
					<?php if (!empty($shop['description'])): ?>
						<p><?= e($shop['description']) ?></p>
					<?php endif; ?>
					<?php if (!empty($shop['categories'])): ?>
						<ul>
							<?php foreach (explode(', ', $shop['categories']) as $categoryName): ?>
								<li><?= e($categoryName) ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ($isClient): ?>
						<?php $isFavorite = in_array((int) $shop['id'], $favoriteIds, true); ?>
						<favorite-toggle>
							<form method="post" action="/shops/<?= (int) $shop['id'] ?>/favorites<?= $isFavorite ? '/delete' : '' ?>">
								<button type="submit"><?= $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' ?></button>
							</form>
						</favorite-toggle>
					<?php endif; ?>
				</article>
			</li>
		<?php endforeach; ?>
	</ol>
<?php else: ?>
	<p>Aucune crèmerie trouvée.</p>
<?php endif; ?>