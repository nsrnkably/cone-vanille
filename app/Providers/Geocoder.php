<?php

class Geocoder
{
    private const API_URL = 'https://geolocator.api.geo.ca/';

    /**
     * Recherche les coordonnées géographiques d'une adresse canadienne.
     */
    public static function coordinates(
        string $address,
        string $city,
        string $province,
        string $provinceCode
    ): array {
        $empty = ['latitude' => null, 'longitude' => null];

        if (!function_exists('curl_init')) {
            return $empty;
        }

        // Prépare l'adresse pour la recherche dans l'API.
        $searchAddress = self::removeAccents(str_replace(',', ' ', $address));
        $searchAddress = trim(preg_replace('/\s+/', ' ', $searchAddress));
        $searchCity = self::removeAccents($city);

        $url = self::API_URL . '?' . http_build_query([
            'q'    => "$searchAddress, $searchCity, $provinceCode",
            'lang' => 'fr',
            'keys' => 'locate',
        ]);

        $curl = curl_init($url);

        if ($curl === false) {
            return $empty;
        }

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => 6,
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if (!is_string($response) || $status !== 200) {
            return $empty;
        }

        $results = json_decode($response, true);

        if (!is_array($results)) {
            return $empty;
        }

        foreach ($results as $result) {
            if (!is_array($result)
                || !is_string($result['name'] ?? null)
                || !is_string($result['province'] ?? null)
                || !is_array($result['tag'] ?? null)
                || !in_array('INTERPOLATED_POSITION', $result['tag'], true)) {
                continue;
            }

            $parts = explode(',', $result['name'] ?? '');

            // Vérifie l'adresse, la ville et la province.
            if (count($parts) < 3
                || self::normalize($parts[0]) !== self::normalize($address)
                || self::normalize($parts[1]) !== self::normalize($city)
                || self::normalize($result['province'] ?? '') !== self::normalize($province)) {
                continue;
            }

            $latitude = filter_var($result['lat'] ?? null, FILTER_VALIDATE_FLOAT);
            $longitude = filter_var($result['lng'] ?? null, FILTER_VALIDATE_FLOAT);

            if ($latitude !== false && $latitude >= -90 && $latitude <= 90
                && $longitude !== false && $longitude >= -180 && $longitude <= 180) {
                return [
                    'latitude'  => round($latitude, 6),
                    'longitude' => round($longitude, 6),
                ];
            }
        }

        return $empty;
    }

    /**
     * Retire les accents pour améliorer la recherche d'adresses.
     */
    private static function removeAccents(string $value): string
    {
        return strtr($value, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i',
            'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'œ' => 'oe',
            'À' => 'A', 'Â' => 'A', 'Ä' => 'A',
            'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'Î' => 'I', 'Ï' => 'I',
            'Ô' => 'O', 'Ö' => 'O',
            'Ù' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'Ç' => 'C', 'Œ' => 'OE',
        ]);
    }

    /**
     * Normalise les textes pour faciliter leur comparaison.
     */
    private static function normalize(string $value): string
    {
        $value = mb_strtolower(self::removeAccents($value));
        $value = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value);
        $value = trim($value);

        return preg_replace('/^(ville de|ville of|city of) /u', '', $value);
    }
}