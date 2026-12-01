<?php
session_start();
require __DIR__ . '/../app/autoload.php';

$router = require __DIR__ . '/../app/Routes/web.php';
$router->dispatch();