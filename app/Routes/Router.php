<?php
class Router
{
    private array $routes = [];

    public function get(string $path, $action): void
    {
        $this->add('GET', $path, $action);
    }

    public function post(string $path, $action): void
    {
        $this->add('POST', $path, $action);
    }

    private function add(string $method, string $path, $action): void
    {
        // /shops/{id} devient l'expression régulière #^/shops/(?P<id>\d+)$#
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $path);
        $this->routes[] = [
            'method'  => $method,
            'pattern' => '#^' . $pattern . '$#',
            'action'  => $action,
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Retire le sous-dossier si le site n'est pas à la racine (ex. sur WebDev)
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');

        $wrongMethod = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $uri, $matches)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $wrongMethod = true;   // l'URL existe, mais pas avec cette méthode
                continue;
            }

            // Récupère les paramètres nommés ({id}) et les convertit en nombres
            $params = array_map('intval', array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            $action = $route['action'];

            if (is_callable($action)) {
                $action(...array_values($params));
            } else {
                [$class, $function] = $action;
                (new $class())->$function(...array_values($params));
            }
            return;
        }

        if ($wrongMethod) {
            http_response_code(405);
            View::render('errors/405', ['title' => 'Méthode non permise']);
            return;
        }

        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Page introuvable']);
    }
}