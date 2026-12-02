<?php
class Validator
{
    /**
     * Vérifie $data selon des règles du type 'required|email|max:255'.
     * Retourne un tableau ['champ' => 'message d'erreur'] (vide si tout est valide).
     */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $raw = (string) ($data[$field] ?? '');
            // On n'enlève jamais les espaces d'un mot de passe
            $value = str_contains($field, 'password') ? $raw : trim($raw);

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $error = match ($name) {
                    'required' => $value === '' ? 'Ce champ est obligatoire.' : null,
                    'email'    => $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)
                                    ? 'L\'adresse courriel n\'est pas valide.' : null,
                    'min'      => $value !== '' && mb_strlen($value) < (int) $param
                                    ? "Ce champ doit contenir au moins $param caractères." : null,
                    'max'      => mb_strlen($value) > (int) $param
                                    ? "Ce champ doit contenir au plus $param caractères." : null,
                    'same'     => $value !== (string) ($data[$param] ?? '')
                                    ? 'Les deux valeurs ne correspondent pas.' : null,
                    default    => null,
                };

                if ($error !== null) {
                    $errors[$field] = $error;
                    break;   // une seule erreur par champ
                }
            }
        }

        return $errors;
    }

    /**
     * Règles du mot de passe : utilisées à l'inscription ET par l'API
     * /api/account/password/validate.
     */
    public static function passwordChecks(string $password): array
    {
        return [
            'length'    => ['label' => 'Au moins 8 caractères', 'ok' => mb_strlen($password) >= 8],
            'uppercase' => ['label' => 'Une lettre majuscule',  'ok' => (bool) preg_match('/[A-Z]/', $password)],
            'digit'     => ['label' => 'Un chiffre',            'ok' => (bool) preg_match('/\d/', $password)],
        ];
    }

    public static function passwordIsValid(string $password): bool
    {
        foreach (self::passwordChecks($password) as $check) {
            if (!$check['ok']) {
                return false;
            }
        }
        return true;
    }
}