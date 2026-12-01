<?php
session_start();
require __DIR__ . '/../app/autoload.php';

// Test temporaire
$pdo = Database::getConnection();
echo 'Connexion à la base de données : OK';