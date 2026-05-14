<?php

namespace PiamStudio\Light\Core;

/**
 * Core routing engine responsible for registering application routes and
 * mapping incoming HTTP requests to their respective handlers using regular expressions.
 */
class Router {

    /** @var array Internal registry of defined routes with their methods, paths, and middlewares. */
    protected $routes = [];

    /**
     * Registers a new route in the system, associating an HTTP verb and a path
     * with a specific controller action and an optional stack of middlewares.
     * * @param string $method The HTTP method (GET, POST, etc.).
     * @param string $path The URL pattern, supporting placeholders like {id}.
     * @param mixed $handler The controller and method string (e.g., 'Controller@action').
     * @param array $middlewares A list of middleware classes to execute for this route.
     * @return void
     */
    public function add(string $method, string $path, $handler, array $middlewares = []) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
    }

    /**
     * Matches the current request method and URI against the registered routes
     * by transforming path placeholders into named regex groups and extracting parameters.
     * * @param string $method The requested HTTP verb.
     * @param string $uri The requested URI path.
     * @return array|null The matched route configuration and extracted parameters, or null if no match is found.
     */
    public function resolve(string $method, string $uri) {
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route['path']);

            if ($route['method'] === $method && preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                return [
                    'handler' => $route['handler'],
                    'params' => array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY),
                    'middlewares' => $route['middlewares']
                ];
            }
        }
        return null;
    }
}
