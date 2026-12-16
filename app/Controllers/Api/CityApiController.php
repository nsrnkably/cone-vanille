<?php

class CityApiController extends Controller
{
    /** Retourne les identifiants des villes de la province sélectionnée. */
    public function byProvince(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $provinceId = filter_var(
            $data['province_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($provinceId === false) {
            $this->json([
                'errors' => [
                    'province_id' => 'Province invalide.',
                ],
            ], 400);
            return;
        }

        $cities = City::byProvince($provinceId);
        $cityIds = array_map('intval', array_column($cities, 'id'));

        $this->json(['city_ids' => $cityIds]);
    }
}