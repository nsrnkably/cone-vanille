<?php
$router = new Router();

// Accueil (page temporaire au sprint 1) - contrôleur de Suzan, à activer plus tard
// $router->get('/', [HomeController::class, 'index']);

// Inscription
$router->get('/register', [RegisterController::class, 'form']);
$router->post('/register', [RegisterController::class, 'store']);

// Connexion / déconnexion - contrôleur de Suzan, à activer plus tard
// $router->get('/login', [AuthController::class, 'form']);
// $router->post('/login', [AuthController::class, 'login']);
// $router->post('/logout', [AuthController::class, 'logout']);

// API
$router->post('/api/account/password/validate', [PasswordApiController::class, 'validate']);

// Route de test temporaire
$router->get('/test/{id}', function (int $id) {
    echo "Le routeur fonctionne. id = $id";
});

return $router;