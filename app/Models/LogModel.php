<?php
namespace App\Models;

use App\Core\Model;

class LogModel extends Model {
    public function log(int $statusCode, array|null $response = []): void {
        $httpRequest = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        $response = $response ?? [];

        $stmt = $this->db->prepare('INSERT INTO logs (httpRequest, uri, response, statusCode) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $httpRequest,
            $uri,
            json_encode($response),
            $statusCode
        ]);
    }
}