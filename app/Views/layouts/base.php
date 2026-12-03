<!DOCTYPE html>
<html lang="fr-CA">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?= e($title ?? '') ?> - Cone</title>

        <link rel="stylesheet" href="/assets/css/variables.css">
        <link rel="stylesheet" href="/assets/css/typographic.css">
        <link rel="stylesheet" href="/assets/css/style.css">

        <script type="module" src="/assets/js/nav.js"></script>
    </head>

    <body>
        <?php if (!($hideChrome ?? false)): ?>
            <header class="site-header">
                <?php require __DIR__ . '/../partials/nav.php'; ?>
            </header>
        <?php endif; ?>

        <main class="<?= ($hideChrome ?? false) ? 'layout-full' : 'layout-container' ?>">

            <?php require __DIR__ . '/../partials/messages.php'; ?>

            <?= $content ?>

        </main>

        <?php if (!($hideChrome ?? false)): ?>
            <footer class="site-footer">
                <div class="layout-container">
                    <p class="site-footer__text">
                        &copy; 2026 Cone Vanille. Tous droits réservés.
                    </p>
                </div>
            </footer>
        <?php endif; ?>
        
        <!-- Scripts propres à chaque page -->
        <?php foreach ($scripts ?? [] as $script): ?>
            <script type="module" src="<?= e($script) ?>"></script>
        <?php endforeach; ?>
    </body>
</html>