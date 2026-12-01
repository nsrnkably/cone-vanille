<?php
class PasswordApiController
{
    public function validate(): void
    {
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Validation du mot de passe (à compléter)']);
    }
}