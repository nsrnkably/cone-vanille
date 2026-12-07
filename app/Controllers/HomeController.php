<?php

class HomeController extends Controller
{
    // GET /  (?q=...&city_id=...&categories[]=...&sort=...)
    public function index(): void
    {
        $categories = array_filter(
            array_map('intval', (array) ($_GET['categories'] ?? [])),
            fn ($id) => $id > 0
        );

        $filters = [
            'q'          => trim($_GET['q'] ?? ''),
            'city_id'    => filter_var($_GET['city_id'] ?? null, FILTER_VALIDATE_INT) ?: null,
            'categories' => $categories,
            'sort'       => in_array($_GET['sort'] ?? '', ['name', 'rating', 'newest'], true)
                                ? $_GET['sort'] : 'name',
        ];

        $this->render('home/index', [
            'title'      => 'Crèmeries',
            'shops'      => Shop::search($filters),
            'filters'    => $filters,
            'categories' => Category::all(),
            'cities'     => [],   // TODO : City::all() quand le fichier de Susan sera fusionné
        ]);
    }
}