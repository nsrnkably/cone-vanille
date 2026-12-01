<?php
session_start();
require __DIR__ . '/../app/autoload.php';
require __DIR__ . '/../app/Providers/helpers.php';

$router = require __DIR__ . '/../app/Routes/web.php';
$router->dispatch();