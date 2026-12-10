<?php
class View
{
    public static function render(string $view, array $data = [], string $layout = 'base'): void
    {
        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!is_file($viewFile)) {
            throw new RuntimeException("Vue introuvable : $view");
        }

        // Message gardé en session avant une redirection (ex. : « Crèmerie supprimée. »).
        // Il est affiché une seule fois, puis retiré de la session.
        if (!isset($data['flash']) && isset($_SESSION['flash'])) {
            $data['flash'] = $_SESSION['flash'];
            unset($_SESSION['flash']);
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