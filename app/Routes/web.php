<?php
$router = new Router();

// Accueil 
$router->get('/', [HomeController::class, 'index']);

// Inscription
$router->get('/register', [RegisterController::class, 'form']);
$router->post('/register', [RegisterController::class, 'store']);

// Connexion / déconnexion
$router->get('/login', [AuthController::class, 'form']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// API
$router->post('/api/account/password/validate', [PasswordApiController::class, 'validate']);

return $router;