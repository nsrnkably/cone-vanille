<?php
class PasswordApiController extends Controller
{
    // POST /api/account/password/validate
    public function validate(): void
    {
        // Le JavaScript envoie du JSON : {"password": "..."}
        $input = json_decode(file_get_contents('php://input'), true);
        $password = is_array($input) ? ($input['password'] ?? null) : ($_POST['password'] ?? null);

        if (!is_string($password)) {
            $this->json([
                'errors' => [
                    'password' => 'Le champ « password » est requis.',
                ],
            ], 400);
        }

        $this->json([
            'valid'  => Validator::passwordIsValid($password),
            'checks' => Validator::passwordChecks($password),
        ]);
    }
}