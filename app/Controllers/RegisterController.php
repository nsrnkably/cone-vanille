<?php
class RegisterController extends Controller
{
    public function form(): void
    {
        $this->render('auth/register', [
            'title' => 'Créer un compte',
            'test'  => '<script>alert("XSS")</script>',
        ]);
    }

    public function store(): void
    {
        echo "Traitement de l'inscription (à compléter)";
    }
}