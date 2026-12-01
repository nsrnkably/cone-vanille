<?php
class View
{
    public static function render(string $view, array $data = [], string $layout = 'base'): void
    {
        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!is_file($viewFile)) {
            throw new RuntimeException("Vue introuvable : $view");
        }

        extract($data);            

        ob_start();                
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . "/../Views/layouts/$layout.php";
        if (is_file($layoutFile)) {
            require $layoutFile;     
        } else {
            echo $content;          
        }
    }
}