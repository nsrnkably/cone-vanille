<?php

class FavoriteController extends Controller
{
    /** GET /shops/favorites : les crèmeries favorites du client connecté. */
    public function index(): void
    {
        Auth::requireRole(['client']);

        $shops = Shop::search(['favorite_user_id' => Auth::id()]);

        $this->render('shops/favorites', [
            'title'       => 'Mes favoris',
            'shops'       => $shops,
            'favoriteIds' => array_map(fn(array $shop) => (int) $shop['id'], $shops),
            'scripts'     => [
                '/assets/js/components/favorite-toggle.js',
                '/assets/js/favorites-page.js',
            ],
        ]);
    }

    /** POST /shops/{id}/favorites : ajoute la crèmerie aux favoris. */
    public function store(int $id): void
    {
        $this->checkAccess($id);
        Favorite::add(Auth::id(), $id);
        $this->respond(true, 'Crèmerie ajoutée aux favoris.');
    }

    /** POST /shops/{id}/favorites/delete : retire la crèmerie des favoris. */
    public function destroy(int $id): void
    {
        $this->checkAccess($id);
        Favorite::remove(Auth::id(), $id);
        $this->respond(false, 'Crèmerie retirée des favoris.');
    }

    /** La demande vient-elle du JavaScript ? (même convention que les avis) */
    private function wantsJson(): bool
    {
        return ($_POST['format'] ?? '') === 'json';
    }

    /** Vérifie la connexion, le rôle et l'existence de la crèmerie. */
    private function checkAccess(int $shopId): void
    {
        if (!Auth::check()) {
            if ($this->wantsJson()) {
                $this->json(['errors' => ['general' => 'Connectez-vous pour gérer vos favoris.']], 401);
            }
            $this->redirect('/login');
        }

        if (Auth::getRole() !== 'client') {
            if ($this->wantsJson()) {
                $this->json(['errors' => ['general' => 'Seuls les clients peuvent avoir des favoris.']], 403);
            }
            http_response_code(403);
            View::render('errors/403', ['title' => 'Accès non autorisé']);
            exit;
        }

        if (!(new Shop)->selectId($shopId)) {
            if ($this->wantsJson()) {
                $this->json(['errors' => ['general' => 'Crèmerie introuvable.']], 404);
            }
            $this->notFound();
        }
    }

    /** Répond en JSON (avec JS) ou redirige vers la page précédente (sans JS). */
    private function respond(bool $isFavorite, string $message): void
    {
        if ($this->wantsJson()) {
            $this->json(['favorite' => $isFavorite, 'message' => $message]);
        }

        $_SESSION['flash'] = ['message' => $message];
        $this->redirect($this->backUrl());
    }

    /** Adresse de la page précédente, seulement si elle vient de notre site. */
    private function backUrl(): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $sameSite = parse_url($referer, PHP_URL_HOST) === parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);

        if (!$sameSite) {
            return '/';
        }

        $path = parse_url($referer, PHP_URL_PATH) ?: '/';
        $query = parse_url($referer, PHP_URL_QUERY);

        return $query ? "$path?$query" : $path;
    }
}