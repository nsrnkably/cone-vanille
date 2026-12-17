<?php

class ShopController extends Controller
{
    /** Affiche la fiche détaillée d'une crèmerie. */
    public function show(int $id): void
    {
        // Récupère les informations de la crèmerie.
        $shop = Shop::find($id);

        // Affiche une erreur 404 si la crèmerie n'existe pas.
        if (!$shop) {
            $this->notFound();
        }

        // Récupère les avis associés à la crèmerie.
        $reviews = Review::byShop($id);

        // Vérifie si le client peut publier un avis.
        $canReview = Auth::check()
            && Auth::getRole() === 'client'
            && !Review::existsForUser($id, Auth::id());

        // Transmet les informations à la vue.
        $this->render('shops/show', [
            'title'   => $shop['name'],
            'shop'    => $shop,
            'reviews' => $reviews,
            'canReview' => $canReview,
            'isFavorite' => Auth::getRole() === 'client' && Favorite::exists(Auth::id(), $id),
        ]);
    }

    /** Affiche les crèmeries selon le rôle de l'utilisateur. */
    public function owned(): void
    {
        Auth::requireRole(['owner', 'admin']);

        // L'administrateur peut consulter toutes les crèmeries.
        if (Auth::getRole() === 'admin') {
            $shops = Shop::search();
        } else {
            $shops = Shop::byOwner(Auth::id());
        }

        $this->render('shops/owned', [
            'title' => 'Mes crèmeries',
            'shops' => $shops,
        ]);
    }

    /** Affiche le formulaire de création d'une crèmerie. */
    public function create(): void
    {
        Auth::requireRole(['owner', 'admin']);

        $this->renderShopForm('shops/create', [
            'title' => 'Ajouter une crèmerie',
        ]);
    }

    /** Enregistre une nouvelle crèmerie. */
    public function store(): void
    {
        Auth::requireRole(['owner', 'admin']);

        [$data, $errors] = $this->validateShopForm();

        $data['owner_id'] = Auth::id();

        // Réaffiche le formulaire si la validation échoue.
        if ($errors) {
            http_response_code(422);

            $this->renderShopForm('shops/create', [
                'title'  => 'Ajouter une crèmerie',
                'errors' => $errors,
                'old'    => $data,
            ]);

            return;
        }

        // Enregistre la crèmerie dans la base de données.
        try {
            $data = array_merge($data, $this->geocodeShop($data));
            $shopId = Shop::create($data);
        } catch (Exception $e) {
            error_log($e->getMessage());

            http_response_code(500);

            $this->renderShopForm('shops/create', [
                'title'  => 'Ajouter une crèmerie',
                'errors' => [
                    'general' => 'Impossible d’enregistrer la crèmerie. Veuillez réessayer.',
                ],
                'old' => $data,
            ]);

            return;
        }

        // Redirige vers la fiche de la nouvelle crèmerie.
        $this->redirect('/shops/' . $shopId);
    }

    /** Affiche le formulaire de modification d'une crèmerie. */
    public function edit(int $id): void
    {
        $shop = $this->findManageableShop($id);

        $this->renderShopForm('shops/edit', [
            'title' => 'Modifier une crèmerie',
            'shop'  => $shop,
        ]);
    }

    /** Enregistre les modifications d'une crèmerie. */
    public function update(int $id): void
    {
        $shop = $this->findManageableShop($id);

        [$data, $errors] = $this->validateShopForm();

        // Réaffiche le formulaire si la validation échoue.
        if ($errors) {
            http_response_code(422);

            $this->renderShopForm('shops/edit', [
                'title'  => 'Modifier une crèmerie',
                'shop'   => $shop,
                'errors' => $errors,
                'old'    => $data,
            ]);

            return;
        }

        // Enregistre les modifications dans la base de données.
        try {
            // Recalcule les coordonnées si l'adresse de la crèmerie a changé.
            if ((int) $shop['city_id'] !== (int) $data['city_id']
                || $shop['address'] !== $data['address']
                || $shop['postal_code'] !== $data['postal_code']) {
                $data = array_merge($data, $this->geocodeShop($data));
            }

            Shop::updateShop($id, $data);
        } catch (Exception $e) {
            error_log($e->getMessage());

            http_response_code(500);

            $this->renderShopForm('shops/edit', [
                'title'  => 'Modifier une crèmerie',
                'shop'   => $shop,
                'errors' => [
                    'general' => 'Impossible de modifier la crèmerie. Veuillez réessayer.',
                ],
                'old' => $data,
            ]);

            return;
        }

        // Supprime les fichiers des images retirées.
        ShopImage::deleteUnusedFiles(array_column($shop['images'], 'image_url'), $data['images']);

        // Redirige vers la fiche de la crèmerie modifiée.
        $this->redirect('/shops/' . $id);
    }

    /** Supprime une crèmerie. */
    public function delete(int $id): void
    {
        // Vérifie que l'utilisateur est autorisé à gérer la crèmerie.
        $shop = $this->findManageableShop($id);

        // Supprime la crèmerie de la base de données.
        try {
            Shop::deleteShop($id);

            // Supprime les fichiers des images de la crèmerie.
            ShopImage::deleteUnusedFiles(array_column($shop['images'], 'image_url'), []);

            // Enregistre le message de confirmation.
            $_SESSION['flash'] = [
                'message' => 'Crèmerie supprimée.',
            ];

            $this->redirect('/shops/owned');

        } catch (PDOException $e) {
            error_log($e->getMessage());

            $message = 'Impossible de supprimer la crèmerie. Veuillez réessayer.';

        } catch (RuntimeException $e) {
            $message = $e->getMessage();
        }

        // Enregistre le message d'erreur en session.
        $_SESSION['flash'] = [
            'message' => $message,
        ];

        // Redirige vers la fiche de la crèmerie.
        $this->redirect('/shops/' . $id);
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
            View::render('errors/403', ['title' => 'Accès non autorisé']);
            exit;
        }

        return $shop;
    }

    /** Affiche un formulaire de crèmerie avec ses données communes. */
    private function renderShopForm(string $view, array $data): void
    {
        // Récupère les données nécessaires aux formulaires.
        $data['provinces'] = Province::all();
        $data['cities'] = City::all();
        $data['categories'] = Category::all();

        // Charge les scripts nécessaires aux formulaires.
        $data['scripts'] = [
            '/assets/js/cities.js',
            '/assets/js/components/image-preview.js',
            '/assets/js/components/repeatable-fields.js',
            '/assets/js/validation.js',
        ];

        $this->render($view, $data);
    }

    /**
     * Recherche les coordonnées de l'adresse de la crèmerie.
     */
    private function geocodeShop(array $data): array
    {
        $city = (new City)->selectId((int) $data['city_id']);
        $province = (new Province)->selectId((int) $data['province_id']);

        if (!$city || !$province) {
            return ['latitude' => null, 'longitude' => null];
        }

        $coordinates = Geocoder::coordinates(
            $data['address'],
            $city['name'],
            $province['name'],
            $province['code']
        );

        return $coordinates;
    }

    /** Récupère et valide les données du formulaire de crèmerie. */
    private function validateShopForm(): array
    {
        // Vérifie que les champs simples contiennent des chaînes de caractères.
        $fields = ['name', 'description', 'address', 'postal_code', 'province_id', 'city_id'];

        foreach ($fields as $field) {
            if (isset($_POST[$field]) && !is_string($_POST[$field])) {
                $_POST[$field] = '';
            }
        }

        // Récupération des données du formulaire.
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'address'     => trim($_POST['address'] ?? ''),
            'postal_code' => strtoupper(trim($_POST['postal_code'] ?? '')),
            'province_id' => $_POST['province_id'] ?? '',
            'city_id'     => $_POST['city_id'] ?? '',
        ];

        // Validation des champs.
        $errors = Validator::validate($data, [
            'name'        => 'required|max:150',
            'address'     => 'required|max:255',
            'postal_code' => 'required|max:7',
            'province_id' => 'required',
            'city_id'     => 'required',
        ]);

        // Vérifie le format du code postal canadien.
        if (!isset($errors['postal_code'])
            && !preg_match('/^[A-Z][0-9][A-Z] [0-9][A-Z][0-9]$/', $data['postal_code'])) {
            $errors['postal_code'] = 'Le code postal doit respecter le format A1A 1A1.';
        }

        // Vérifie que la province existe.
        $provinceId = filter_var($data['province_id'], FILTER_VALIDATE_INT);

        if (!isset($errors['province_id'])) {
            $province = new Province;

            if ($provinceId === false || $provinceId <= 0
                || !$province->selectId($provinceId)) {
                $errors['province_id'] = 'La province sélectionnée est invalide.';
            }
        }

        // Vérifie que la ville existe et appartient à la province.
        $cityId = filter_var($data['city_id'], FILTER_VALIDATE_INT);

        if (!isset($errors['city_id'])) {
            $city = new City;

            $selectedCity = $cityId !== false && $cityId > 0
                ? $city->selectId($cityId)
                : false;

            if (!$selectedCity) {
                $errors['city_id'] = 'La ville sélectionnée est invalide.';
            } elseif (!isset($errors['province_id'])
                && (int) $selectedCity['province_id'] !== $provinceId) {
                $errors['city_id'] = 'La ville ne correspond pas à la province sélectionnée.';
            }
        }

        // Vérifie les catégories sélectionnées.
        $data['category_ids'] = [];
        $categoryIds = $_POST['category_ids'] ?? [];

        if (!is_array($categoryIds) || empty($categoryIds)) {
            $errors['category_ids'] = 'Sélectionnez au moins une catégorie.';
        } else {
            $category = new Category;

            foreach ($categoryIds as $categoryId) {
                $id = filter_var($categoryId, FILTER_VALIDATE_INT);

                if ($id === false || $id <= 0 || !$category->selectId($id)) {
                    $errors['category_ids'] = 'Une catégorie sélectionnée est invalide.';
                    break;
                }

                $data['category_ids'][] = $id;
            }

            // Élimine les catégories en double.
            $data['category_ids'] = array_unique($data['category_ids']);
        }

        // Combine les URL et les fichiers, puis valide les images.
        $imageResult = ShopImage::fromRequest($_POST['images'] ?? [], $_FILES['image_files'] ?? []);
        $data['images'] = $imageResult['images'];

        if ($imageResult['error'] !== null) {
            $errors['images'] = $imageResult['error'];
        }

        return [$data, $errors];
    }
}
