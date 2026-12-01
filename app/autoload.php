<?php
spl_autoload_register(function (string $class) {
    $folders = ['Controllers', 'Controllers/Api', 'Models', 'Providers', 'Routes'];
    foreach ($folders as $folder) {
        $file = __DIR__ . "/$folder/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});