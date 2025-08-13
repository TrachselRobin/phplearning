<?php
namespace App\Core;

use App\Models\LogModel;

class Response {
    private LogModel $logModel;

    public function __construct() {
        $this->logModel = new LogModel();
    }

    public function send(int $statusCode = 200, array $response = []) {
        $this->logModel->log($statusCode, $response);

        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    public function error(int $statusCode, string $defaultMessage = null) {
        $error = new Error($statusCode, $defaultMessage);
        $this->send($statusCode, [$error->toArray()]);
    }
}