<?php
declare(strict_types=1);

use App\Core\App;
use App\Core\Env;
use App\Core\SecurityHeaders;

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (str_starts_with($class, $prefix)) {
            $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
    require dirname(__DIR__) . '/app/Helpers/functions.php';
}

Env::load(dirname(__DIR__) . '/.env');
SecurityHeaders::send();

$app = new App(dirname(__DIR__));
$app->loadRoutes(dirname(__DIR__) . '/routes/web.php');
$app->loadRoutes(dirname(__DIR__) . '/routes/api.php');
$app->run();
