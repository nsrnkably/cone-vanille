<?php

class AccountController extends Controller
{
    /** GET /account : les informations du compte et du profil. */
    public function show(): void
    {
        Auth::session();

        $this->render('account/show', [
            'title'   => 'Mon compte',
            'user'    => Auth::user(),
            'profile' => CustomerProfile::details(Auth::id()),
        ]);
    }

    /** GET /account/edit : le formulaire prérempli. */
    public function edit(): void
    {
        Auth::session();

        $user = Auth::user();
        $profile = CustomerProfile::details(Auth::id());

        $this->renderForm([
            'hasProfile' => $profile !== null,
            'old'        => [
                'first_name'  => $user['first_name'],
                'last_name'   => $user['last_name'],
                'phone'       => $profile['phone'] ?? '',
                'address'     => $profile['address'] ?? '',
                'postal_code' => $profile['postal_code'] ?? '',
                'birth_date'  => $profile['birth_date'] ?? '',
                'province_id' => $profile['province_id'] ?? '',
                'city_id'     => $profile['city_id'] ?? '',
            ],
        ]);
    }

    /** POST /account/edit : enregistre les modifications. */
    public function update(): void
    {
        Auth::session();

        $hasProfile = CustomerProfile::findByUser(Auth::id()) !== null;
        [$data, $errors] = $this->validateAccountForm($hasProfile);

        if ($errors) {
            http_response_code(422);
            $this->renderForm(['hasProfile' => $hasProfile, 'old' => $data, 'errors' => $errors]);
            return;
        }

        try {
            User::updateWithProfile(Auth::id(), $data, $hasProfile);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->renderForm([
                'hasProfile' => $hasProfile,
                'old'        => $data,
                'errors'     => ['general' => 'Impossible d’enregistrer le profil. Veuillez réessayer.'],
            ]);
            return;
        }

        $_SESSION['flash'] = ['message' => 'Profil mis à jour.'];
        $this->redirect('/account');
    }

    /** Affiche le formulaire avec ses données communes. */
    private function renderForm(array $data): void
    {
        $data['title'] = 'Modifier mon profil';
        $data['email'] = Auth::user()['email'];
        $data['provinces'] = Province::all();
        $data['cities'] = City::all();
        $data['scripts'] = ['/assets/js/cities.js', '/assets/js/validation.js'];

        $this->render('account/edit', $data);
    }

    /** Récupère et valide les données du formulaire. */
    private function validateAccountForm(bool $hasProfile): array
    {
        $fields = ['first_name', 'last_name', 'phone', 'address', 'postal_code', 'birth_date', 'province_id', 'city_id'];

        foreach ($fields as $field) {
            if (isset($_POST[$field]) && !is_string($_POST[$field])) {
                $_POST[$field] = '';
            }
        }

        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name'  => trim($_POST['last_name'] ?? ''),
        ];
        $rules = [
            'first_name' => 'required|max:60',
            'last_name'  => 'required|max:60',
        ];

        if ($hasProfile) {
            $data += [
                'phone'       => trim($_POST['phone'] ?? ''),
                'address'     => trim($_POST['address'] ?? ''),
                'postal_code' => strtoupper(str_replace(' ', '', trim($_POST['postal_code'] ?? ''))),
                'birth_date'  => trim($_POST['birth_date'] ?? ''),
                'province_id' => $_POST['province_id'] ?? '',
                'city_id'     => $_POST['city_id'] ?? '',
            ];
            $rules += [
                'phone'   => 'max:20',
                'address' => 'max:255',
            ];
        }

        $errors = Validator::validate($data, $rules);

        if (!$hasProfile) {
            return [$data, $errors];
        }

        // Téléphone (facultatif) : chiffres, espaces, parenthèses, tirets, points et +.
        if ($data['phone'] !== '' && !isset($errors['phone'])
            && !preg_match('/^[0-9 ()+.-]{7,20}$/', $data['phone'])) {
            $errors['phone'] = 'Le numéro de téléphone n’est pas valide.';
        }

        // Code postal (facultatif) : accepté avec ou sans espace, enregistré au format A1A 1A1.
        if ($data['postal_code'] !== '') {
            if (!preg_match('/^[A-Z][0-9][A-Z][0-9][A-Z][0-9]$/', $data['postal_code'])) {
                $errors['postal_code'] = 'Le code postal doit respecter le format A1A 1A1.';
            } else {
                $data['postal_code'] = substr($data['postal_code'], 0, 3) . ' ' . substr($data['postal_code'], 3);
            }
        }

        // Date de naissance (facultative) : une vraie date, ni dans le futur, ni il y a plus de 120 ans.
        if ($data['birth_date'] !== '') {
            $date = DateTime::createFromFormat('Y-m-d', $data['birth_date']);
            $isRealDate = $date && $date->format('Y-m-d') === $data['birth_date'];

            if (!$isRealDate || $date > new DateTime('today') || $date < new DateTime('-120 years')) {
                $errors['birth_date'] = 'La date de naissance n’est pas valide.';
            }
        }

        // Ville (facultative) : elle doit exister et appartenir à la province choisie.
        $provinceId = filter_var($data['province_id'], FILTER_VALIDATE_INT) ?: null;
        $cityId = filter_var($data['city_id'], FILTER_VALIDATE_INT) ?: null;

        if ($data['city_id'] !== '') {
            $city = $cityId ? (new City)->selectId($cityId) : false;

            if (!$city) {
                $errors['city_id'] = 'La ville sélectionnée est invalide.';
            } elseif ($provinceId && (int) $city['province_id'] !== $provinceId) {
                $errors['city_id'] = 'La ville ne correspond pas à la province sélectionnée.';
            }
        }

        $data['province_id'] = $provinceId;
        $data['city_id'] = $cityId;

        return [$data, $errors];
    }
}