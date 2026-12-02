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

    public function logout(): void
    {
        session_unset();
        session_destroy();

        $this->redirect('/login');
    }
}