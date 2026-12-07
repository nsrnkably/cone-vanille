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

// Crèmeries
$router->get('/shops/create', [ShopController::class, 'create']);
$router->post('/shops/create', [ShopController::class, 'store']);
$router->get('/shops/owned', [ShopController::class, 'owned']);
$router->get('/shops/{id}', [ShopController::class, 'show']);
$router->get('/shops/{id}/edit', [ShopController::class, 'edit']);
$router->post('/shops/{id}/edit', [ShopController::class, 'update']);
$router->post('/shops/{id}/delete', [ShopController::class, 'delete']);

// API des crèmeries et des villes
$router->get('/api/stores', [StoreApiController::class, 'index']);
$router->post('/api/cities', [CityApiController::class, 'byProvince']);

return $router;