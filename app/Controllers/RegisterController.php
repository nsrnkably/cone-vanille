<?php
class RegisterController extends Controller
{
    // GET /register
    public function form(): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('auth/register', [
            'title'  => 'Créer un compte',
            'errors' => [],
            'old'    => [],
            'flash'  => $flash,
        ]);
    }

    // POST /register
    public function store(): void
    {
        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name'  => trim($_POST['last_name'] ?? ''),
            'email'      => strtolower(trim($_POST['email'] ?? '')),
        ];
        $password = $_POST['password'] ?? '';

        // 1. Validation des champs
        $errors = Validator::validate($_POST, [
            'first_name'            => 'required|max:60',
            'last_name'             => 'required|max:60',
            'email'                 => 'required|email|max:255',
            'password'              => 'required',
            'password_confirmation' => 'required|same:password',
        ]);

        // 2. Règles du mot de passe
        if (!isset($errors['password']) && !Validator::passwordIsValid($password)) {
            $errors['password'] = 'Le mot de passe ne respecte pas tous les critères.';
        }

        // 3. Courriel déjà utilisé ?
        if (!isset($errors['email']) && User::emailExists($data['email'])) {
            $errors['email'] = 'Cette adresse courriel est déjà utilisée.';
        }

        if ($errors) {
            http_response_code(422);
            $this->render('auth/register', [
                'title'  => 'Créer un compte',
                'errors' => $errors,
                'old'    => $data,        // on ne renvoie jamais le mot de passe
                'flash'  => null,
            ]);
            return;
        }

        // 4. Création du compte + profil
        User::createWithProfile([
            ...$data,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        // 5. Temporaire : 
        //    on connectera l'utilisateur et on redirigera vers l'accueil.
        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => 'Votre compte a été créé. Vous pouvez maintenant vous connecter.',
        ];
        $this->redirect('/register');
    }
}