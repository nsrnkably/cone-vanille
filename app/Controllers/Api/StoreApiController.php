<?php

class StoreApiController extends Controller
{
    private const SORTS = ['name', 'rating', 'newest', 'proximity'];
    private const DEFAULT_IMAGE = '/assets/img/logo-cone-cremerie-final.svg';

    /**
     * GET /api/stores
     * Renvoie en JSON les crèmeries qui correspondent aux filtres.
     */
    public function index(): void
    {
        $filters = $this->readFilters($_GET);

        try {
            $shops = Shop::search($filters);

            // Favoris du client connecté (null pour les visiteurs, propriétaires et admin).
            $favoriteIds = Auth::getRole() === 'client'
                ? Favorite::shopIdsForUser(Auth::id())
                : null;
        } catch (PDOException $e) {
            $this->json(['errors' => ['general' => 'Impossible de charger les crèmeries.']], 500);
            return;
        }

        $this->json([
            'shops' => array_map(fn(array $shop) => $this->formatShop($shop, $favoriteIds), $shops),
        ]);
    }

    /**
     * Valide les paramètres de recherche (mêmes règles que HomeController).
     */
    private function readFilters(array $query): array
    {
        $q = is_string($query['q'] ?? null) ? trim($query['q']) : '';

        $provinceId = filter_var($query['province_id'] ?? '', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        $cityId = filter_var($query['city_id'] ?? '', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        $categories = $query['categories'] ?? [];
        if (!is_array($categories)) {
            $categories = [$categories];
        }
        $categories = array_map('intval', $categories);
        $categories = array_values(array_unique(array_filter($categories, fn($id) => $id > 0)));

        $sort = $query['sort'] ?? 'name';
        if (!in_array($sort, self::SORTS, true)) {
            $sort = 'name';
        }

        // Valide les coordonnées pour le tri par proximité.
        $latitude = filter_var(
            $query['latitude'] ?? '',
            FILTER_VALIDATE_FLOAT
        );

        $longitude = filter_var(
            $query['longitude'] ?? '',
            FILTER_VALIDATE_FLOAT
        );

        if ($sort === 'proximity') {
            if ($latitude === false || $latitude < -90 || $latitude > 90
                || $longitude === false || $longitude < -180 || $longitude > 180) {
                $sort = 'name';
            }
        }

        return [
            'q'           => $q,
            'province_id' => $provinceId === false ? null : $provinceId,
            'city_id'     => $cityId === false ? null : $cityId,
            'categories'  => $categories,
            'sort'        => $sort,
            'latitude'    => $sort === 'proximity' ? $latitude : null,
            'longitude'   => $sort === 'proximity' ? $longitude : null,
        ];
    }

    /**
     * Met une crèmerie dans le format attendu par live-search.js.
     */
    private function formatShop(array $shop, ?array $favoriteIds): array
    {
        return [
            'id'          => (int) $shop['id'],
            'name'        => $shop['name'],
            'description' => $shop['description'],
            'image'       => [
                'url'     => $shop['image_url'] ?? self::DEFAULT_IMAGE,
                'caption' => $shop['name'],
            ],
            'address'     => [
                'street'   => $shop['address'],
                'city'     => $shop['city'],
                'province' => $shop['province'],
            ],
            'average_rating' => $shop['average_rating'] === null ? null : (float) $shop['average_rating'],
            'categories'     => $shop['categories'] ? explode(', ', $shop['categories']) : [],
            'is_favorite'    => $favoriteIds === null ? null : in_array((int) $shop['id'], $favoriteIds, true),
        ];
    }
}