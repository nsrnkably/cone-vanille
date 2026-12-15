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

    // Récupère l'identifiant de l'utilisateur connecté.
    static public function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    // Récupère les informations de l'utilisateur connecté.
    static public function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return User::find(self::id());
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

    // Exige l'un des rôles autorisés pour accéder à une page.
    static public function requireRole(array $roles): bool
    {
        self::session();

        if (in_array(self::getRole(), $roles, true)) {
            return true;
        } else {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Accès non autorisé']);
            exit;
        }
    }
}