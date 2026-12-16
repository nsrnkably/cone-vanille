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

        $provinceId = filter_var($_GET['province_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        $cityId     = filter_var($_GET['city_id'] ?? null, FILTER_VALIDATE_INT) ?: null;

        // Si une ville est choisie sans province, on retrouve sa province
        // pour que les deux menus soient correctement réaffichés.
        if ($cityId && !$provinceId) {
            $city = (new City)->selectId($cityId);
            $provinceId = $city ? (int) $city['province_id'] : null;
        }

        $filters = [
            'q'           => trim($_GET['q'] ?? ''),
            'province_id' => $provinceId,
            'city_id'     => $cityId,
            'categories'  => $categories,
            'sort'        => in_array($_GET['sort'] ?? '', ['name', 'rating', 'newest'], true)
                                ? $_GET['sort'] : 'name',
        ];

        $this->render('home/index', [
            'title'      => 'Crèmeries',
            'shops'      => Shop::search($filters),
            'filters'    => $filters,
            'categories' => Category::all(),
            'provinces'  => Province::all(),
            'cities'     => City::all(),
            'favoriteIds' => Auth::getRole() === 'client' ? Favorite::shopIdsForUser(Auth::id()) : [],
        ]);
    }
}