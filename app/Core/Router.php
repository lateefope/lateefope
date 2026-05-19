<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler, array $middleware = []): void { $this->add('GET', $path, $handler, $middleware); }
    public function post(string $path, array|callable $handler, array $middleware = []): void { $this->add('POST', $path, $handler, $middleware); }
    public function put(string $path, array|callable $handler, array $middleware = []): void { $this->add('PUT', $path, $handler, $middleware); }
    public function delete(string $path, array|callable $handler, array $middleware = []): void { $this->add('DELETE', $path, $handler, $middleware); }

    private function add(string $method, string $path, array|callable $handler, array $middleware): void
    {
        $pattern = '#^' . preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', '/' . trim($path, '/')) . '$#';
        $this->routes[$method][] = compact('pattern', 'handler', 'middleware');
    }

    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method === 'HEAD' ? 'GET' : $request->method;
        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $request->path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                foreach ($route['middleware'] as $middleware) {
                    (new $middleware())->handle($request, $response);
                }
                $handler = $route['handler'];
                if (is_array($handler)) {
                    $handler = [new $handler[0](), $handler[1]];
                }
                $handler($request, $response, ...array_values($params));
                return;
            }
        }
        $response->html(View::render('pages/404', ['title' => 'Page not found']), 404);
    }
}
