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

    // Vérifie si l'utilisateur est connecté sans redirection.
    static public function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    // Récupère le rôle de l'utilisateur connecté.
    static public function getRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }
    
    // Exige une connexion pour accéder à une page privée.
    static public function session(): bool
    {
        if (self::check()) {
            return true;
        } else {
            header('Location: /login');
            exit;
        }
    }
    
    // Exige un rôle spécifique pour accéder à une page.
    static public function role(string $role): bool
    {
        self::session();

        if (self::getRole() === $role) {
            return true;
        } else {
            http_response_code(403);
            exit('Accès non autorisé');
        }
    }
}