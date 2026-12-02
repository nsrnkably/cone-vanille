<div class="auth-page">
    <div class="auth-card">
        <div class="auth-card__form">

            <div class="auth-card__header">
                <img src="/assets/img/logo-cone-cremerie-final.svg"
                    alt="Cône Crèmerie"
                    class="auth-card__badge">

                <div class="auth-card__theme-toggle" data-theme-toggle></div>
            </div>

            <h1 class="auth-card__title">Bienvenue chez Cône</h1>

            <p class="auth-card__subtitle">
                Connectez-vous pour accéder à votre compte.
            </p>

            <form method="post" action="/login" class="auth-form">

                <?php if (!empty($nonFieldErrors)): ?>
                    <div class="auth-form__alert" role="alert">
                        <?php foreach ($nonFieldErrors as $error): ?>
                            <p><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="auth-form__field">
                    <label for="email">Courriel</label>

                    <input type="email"
                        id="email"
                        name="email"
                        value="<?= e($email ?? '') ?>"
                        autocomplete="email"
                        placeholder="ton@courriel.com"
                        required>

                    <?php if (!empty($fieldErrors['email'])): ?>
                        <p class="auth-form__error">
                            <?= e($fieldErrors['email']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="auth-form__field">
                    <label for="password">Mot de passe</label>

                    <password-toggle
                        class="auth-form__password-wrapper"
                        button-class="auth-form__toggle-password">

                        <input type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            required>

                    </password-toggle>

                    <?php if (!empty($fieldErrors['password'])): ?>
                        <p class="auth-form__error">
                            <?= e($fieldErrors['password']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="auth-form__submit">
                    Se connecter
                </button>

            </form>

            <p class="auth-card__switch">
                Pas de compte ? <a href="/register">Créer un compte</a>
            </p>

            <p class="auth-card__footer">
                &copy; 2026 Cône Vanille. Tous droits réservés.
            </p>

        </div>
    </div>
</div>

<script type="module" src="/assets/js/components/password-toggle.js"></script>