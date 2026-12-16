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

// Favoris
$router->get('/shops/favorites', [FavoriteController::class, 'index']);
$router->post('/shops/{id}/favorites', [FavoriteController::class, 'store']);
$router->post('/shops/{id}/favorites/delete', [FavoriteController::class, 'destroy']);

// Avis
$router->post('/shops/{id}/reviews', [ReviewController::class, 'store']);
$router->get('/shops/{id}/reviews/create', [ReviewController::class, 'create']);

// Compte client
$router->get('/account', [AccountController::class, 'show']);
$router->get('/account/edit', [AccountController::class, 'edit']);
$router->post('/account/edit', [AccountController::class, 'update']);
$router->get('/account/orders', [OrderController::class, 'index']);
$router->get('/account/orders/{id}', [OrderController::class, 'show']);

// API des crèmeries et des villes
$router->get('/api/stores', [StoreApiController::class, 'index']);
$router->post('/api/cities', [CityApiController::class, 'byProvince']);

return $router;