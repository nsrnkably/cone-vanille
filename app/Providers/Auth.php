<?php

class Auth
{
    static public function session(): bool
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        } else {
            header('Location: /login');
            exit;
        }
    }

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