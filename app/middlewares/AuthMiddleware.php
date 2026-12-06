<?php
declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;
use app\controllers\ErrorController;

class AuthMiddleware {
    protected Engine $app;

    public function __construct(Engine $app) 
    {
        $this->app = $app;
    }

    public function before(array $params): void 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            $errorController = new ErrorController($this->app);
            $errorController->unauthorized();
            exit;
        }
    }
}