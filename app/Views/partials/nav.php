<nav class="site-nav layout-container">
    <input type="checkbox" id="nav-toggle" class="site-nav__toggle-checkbox" hidden>

    <label for="nav-toggle" class="site-nav__toggle" aria-label="Menu">
        <span class="site-nav__toggle-bar"></span>
        <span class="site-nav__toggle-bar"></span>
        <span class="site-nav__toggle-bar"></span>
    </label>

    <h1 class="site-nav__brand">
        <a href="/">
            <img class="site-nav__logo"
                src="/assets/img/logo-cone-cremerie-final.svg"
                alt="Cône Crèmerie">
        </a>
    </h1>

    <ul class="site-nav__menu" id="site-nav-menu">
        <?php if (isset($_SESSION['user_id'])): ?>

            <li><a href="/shops/favorites">Mes favoris</a></li>
            <li><a href="/shops/create">Ajouter une crèmerie</a></li>
            <li><a href="/shops/owned">Mes crèmeries</a></li>
            <li><a href="/account">Compte</a></li>

            <li>
                <form method="post" action="/logout" class="site-nav__logout">
                    <button type="submit" class="site-nav__logout-button">
                        Se déconnecter
                    </button>
                </form>
            </li>

        <?php else: ?>

            <li><a href="/login">Se connecter</a></li>
            <li><a href="/register">Créer un compte</a></li>

        <?php endif; ?>
    </ul>
</nav>