<?php

declare(strict_types=1);

namespace Mini\Core;

/**
 * Classe Router
 */
class Router
{
    private array $routes = [];

    /**
     * Ajouter une route GET
     */
    public function get(string $path, array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Ajouter une route POST
     */
    public function post(string $path, array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Ajouter une route
     */
    private function addRoute(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    /**
     * Router la requête
     */
    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Nettoyer l'URI
        $requestUri = rtrim($requestUri, '/');
        if (empty($requestUri)) {
            $requestUri = '/';
        }

        foreach ($this->routes as $route) {
            // Convertir le pattern en regex
            $pattern = $this->convertToRegex($route['path']);

            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                // Extraire les paramètres de l'URL
                array_shift($matches); // Enlever le match complet

                [$controller, $method] = $route['handler'];

                // Instancier le controller et appeler la méthode
                $controllerInstance = new $controller();
                call_user_func_array([$controllerInstance, $method], $matches);
                return;
            }
        }

        // Route non trouvée - 404
        $this->notFound();
    }

    /**
     * Convertir un chemin en regex
     */
    private function convertToRegex(string $path): string
    {
        // Remplacer {id} par un pattern regex
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $path);
        
        return '#^' . $pattern . '$#';
    }

    /**
     * Page 404
     */
    private function notFound(): void
    {
        http_response_code(404);
        echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page non trouvée</title>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>Page non trouvée</p>
        <a href="/">Retour à l\'accueil</a>
    </div>
</body>
</html>';
        exit;
    }
}