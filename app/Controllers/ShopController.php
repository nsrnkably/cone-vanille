<?php

class ShopController extends Controller
{
    // Affiche la fiche détaillée d'une crèmerie.
    public function show(int $id): void
    {
        // Récupère les informations de la crèmerie.
        $shop = Shop::find($id);

        // Affiche une erreur 404 si la crèmerie n'existe pas.
        if (!$shop) {
            $this->notFound();
        }

        // Transmet les informations à la vue.
        $this->render('shops/show', [
            'title' => $shop['name'],
            'shop'  => $shop,
        ]);
    }

    // Affiche le formulaire de création d'une crèmerie.
    public function create(): void
    {
        Auth::requireRole(['owner', 'admin']);

        $this->render('shops/create', [
            'title'      => 'Ajouter une crèmerie',
            'provinces'  => Province::all(),
            'cities'     => City::all(),
            'categories' => Category::all(),
            'scripts'    => [
                '/assets/js/cities.js',
                '/assets/js/components/image-preview.js',
                '/assets/js/components/repeatable-fields.js',
            ],
        ]);
    }

    /** Vérifie les droits de gestion et retourne la crèmerie. */
    private function findManageableShop(int $id): array
    {
        Auth::requireRole(['owner', 'admin']);

        $shop = Shop::find($id);

        if (!$shop) {
            $this->notFound();
        }

        // Un propriétaire peut gérer uniquement ses propres crèmeries.
        if (Auth::getRole() === 'owner'
            && (int) $shop['owner_id'] !== Auth::id()) {
            http_response_code(403);
            exit('Accès non autorisé');
        }

        return $shop;
    }
}