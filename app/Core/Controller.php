<?php
namespace App\Core;

class Controller {
    private Response $response;

    public function __construct() {
        $this->response = new Response();
    }

    protected function json(int $statusCode = 200, $response = []) {
        $this->response->send($statusCode, $response);
    }

    protected function error(int $statusCode = 500, string $response = null) {
        $this->response->error($statusCode, $response);
    }

    protected function model(string $model) {
        $modelClass = 'App\\Models\\' . $model;
        if (class_exists($modelClass)) {
            return new $modelClass;
        } else {
            return null;
        }
    }

    protected function body(): array {
        $body = json_decode(file_get_contents('php://input'), true);
        return $body;
    }
}
