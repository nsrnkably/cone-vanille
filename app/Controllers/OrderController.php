<?php

class OrderController extends Controller
{
    /**
     * Affiche les commandes du client connecté.
     */
    public function index(): void
    {
        Auth::requireRole(['client']);

        $orders = CustomerOrder::byUser(Auth::id());

        $this->render('account/orders/index', [
            'title' => 'Mes commandes',
            'orders' => $orders,
        ]);
    }

    /**
     * Affiche le détail d'une commande du client connecté.
     */
    public function show(int $id): void
    {
        Auth::requireRole(['client']);

        $order = CustomerOrder::findByUser($id, Auth::id());

        if (!$order) {
            $this->notFound();
        }

        $items = CustomerOrder::itemsByOrder($id);

        $this->render('account/orders/show', [
            'title' => 'Détail de la commande',
            'order' => $order,
            'items' => $items,
        ]);
    }
}