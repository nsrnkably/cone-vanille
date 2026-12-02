<?php

class Auth
{
    // Initialise la session de l'utilisateur connecté.
    static public function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
    }

    // Ferme la session de l'utilisateur connecté.
    static public function logout(): void
    {
        session_unset();
        session_destroy();
    }
    
    // Vérifie si l'utilisateur est connecté.
    static public function session(): bool
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        } else {
            header('Location: /login');
            exit;
        }
    }
    
    // Vérifie si l'utilisateur a le rôle spécifié.
    static public function role(string $role): bool
    {
        self::session();

        if (isset($_SESSION['role']) && $_SESSION['role'] == $role) {
            return true;
        } else {
            http_response_code(403);
            exit('Accès non autorisé');
        }
    }
}