<?php
class AuthController extends Controller
{
    public function form(): void
    {
        $this->render('auth/login', [
            'title' => 'Se connecter',
            'hideChrome' => true
        ]);
    }

    // POST /login
    public function login(): void
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        // Validation des champs.
        $fieldErrors = Validator::validate($_POST, [
            'email'    => 'required|email|max:255',
            'password' => 'required',
        ]);

        // Gestion des erreurs de validation.
        if (!empty($fieldErrors)) {
            $this->render('auth/login', [
                'title' => 'Se connecter',
                'hideChrome' => true,
                'fieldErrors' => $fieldErrors,
                'email' => $email,
            ]);
            return;
        }

        // Recherche de l'utilisateur par son courriel.
        $user = User::findByEmail($email);
        
        // Vérification des identifiants de connexion.
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->render('auth/login', [
                'title' => 'Se connecter',
                'hideChrome' => true,
                'nonFieldErrors' => ['Courriel ou mot de passe incorrect.'],
                'email' => $email,
            ]);
            return;
        }

        // Connexion de l'utilisateur et redirection vers l'accueil.
        Auth::login($user);
        $this->redirect('/');
    }

    public function logout(): void
    {
        Auth::session();
        Auth::logout();

        $this->redirect('/login');
    }
}