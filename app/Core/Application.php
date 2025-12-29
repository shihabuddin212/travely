<?php

namespace App\Core;

use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use App\Core\Database;
use App\Core\Router;

class Application
{
    private $app;
    private $db;

    public function __construct()
    {
        // Create Slim App
        $this->app = AppFactory::create();
        
        // Add error middleware
        $this->app->addErrorMiddleware(
            $_ENV['APP_DEBUG'] === 'true',
            true,
            true
        );

        // Initialize database
        $this->db = Database::getInstance();

        // Set up routes
        $this->setupRoutes();
    }

    private function setupRoutes()
    {
        $router = new Router($this->app);
        $router->register();
    }

    public function run()
    {
        $this->app->run();
    }
}
