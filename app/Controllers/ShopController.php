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

    // Affiche les crèmeries de l'utilisateur connecté.
    public function owned(): void
    {
        Auth::requireRole(['owner', 'admin']);

        $shops = Shop::byOwner(Auth::id());

        $this->render('shops/owned', [
            'title' => 'Mes crèmeries',
            'shops' => $shops,
        ]);
    }
}