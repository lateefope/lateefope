<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public Router $router;

    public function __construct(public string $basePath)
    {
        Session::start();
        $this->router = new Router();
    }

    public function loadRoutes(string $file): void
    {
        $router = $this->router;
        require $file;
    }

    public function run(): void
    {
        $this->router->dispatch(Request::capture(), new Response());
    }
}
