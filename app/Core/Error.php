<?php
namespace App\Core;

class Error {
    private array $errors = [
        400 => 'Bad Request',
        401 => 'Unauthorized',
        403 => 'Forbidden',
        404 => 'Not Found',
        500 => 'Internal Server Error',
    ];
    private int $statusCode;
    private string $message;

    public function __construct($statusCode, $defaultMessage) {
        $this->statusCode = $statusCode;

        $this->message = $defaultMessage
            ?? ($this->errors[$statusCode] ?? 'Unknown Error');
    }

    // to string
    public function toArray(): array {
        return [
            'error' => true,
            'statusCode' => $this->statusCode,
            'message' => $this->message
        ];
    }
}