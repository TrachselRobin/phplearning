<?php
namespace App\Core;

class App {
    protected Router $router;

    public function __construct() {
        $this->router = new Router();
    }

    public function router(): Router {
        return $this->router;
    }

    public function run(string $uri) {
        $this->router->dispatch($uri);
    }
}
