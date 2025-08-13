<?php
namespace App\Controllers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Core\Controller;

class AuthController extends Controller {
    public function login() {
        $body = $this->body();
        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;

        if (!$email || !$password) {
            $this->error(400, 'email/password required');
        }

        $user = $this->model('UserModel')->findByEmail($email);
        if (!$user) {
            $this->error(404, 'User or password not found!');
        }

        $hashedPassword = hash('sha256', $password);
        if (!hash_equals($user['password'], $hashedPassword)) {
            $this->error(404, 'User or password is incorrect!');
        }

        $now = time();
        $accessTtl = (int) (getenv('ACCESS_TOKEN_TTL') ?: 900);
        $payload = [
            'iss'  => getenv('JWT_ISSUER') ?: 'asm-app',
            'sub'  => (int)$user['ID'],
            'role' => (int)$user['roleID'],
            'iat'  => $now,
            'exp'  => $now + $accessTtl,
        ];
        $secret = getenv('JWT_SECRET');
        $accessToken = \Firebase\JWT\JWT::encode($payload, $secret, 'HS256');

        // Refresh-Token: opaque + Rotation
        $days = (int) (getenv('REFRESH_TOKEN_TTL_DAYS') ?: 30);
        $plainRefresh = bin2hex(random_bytes(64));             // nur this value geht an den Client
        $refreshHash  = hash('sha256', $plainRefresh);         // nur Hash in DB
        $expiresAt    = date('Y-m-d H:i:s', $now + $days * 86400);

        $this->model('RefreshTokenModel')->deleteAllForUser($user['ID']);
        $this->model('RefreshTokenModel')->create((int)$user['ID'], $refreshHash, $expiresAt);

        // httpOnly Cookie setzen (empfohlen) – optional zusätzlich auch im Body zurückgeben
        setcookie('refreshToken', $plainRefresh, [
            'expires'  => $now + $days * 86400,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);

        $this->json(200, [
            'accessToken' => $accessToken,
            'tokenType'   => 'Bearer',
            'expiresIn'   => $accessTtl,
            'user' => [
                'id'     => (int)$user['ID'],
                'email'  => $user['email'],
                'name'   => $user['name'],
                'surname'=> $user['surname'],
                'roleID' => (int)$user['roleID'],
            ],
        ]);
    }

    public function logout() {
        $plain = $_COOKIE['refreshToken'] ?? ($this->body()['refreshToken'] ?? null);
        if ($plain) {
            $hash = hash('sha256', $plain);
            $rtm  = $this->model('RefreshTokenModel');
            $row  = $rtm->findValidByHash($hash);
            if ($row) $rtm->deleteById((int)$row['ID']);
        }
        // Cookie löschen
        setcookie('refreshToken', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        $this->json(200, ['ok' => true]);
    }

    public function refresh() {
        $plain = $_COOKIE['refreshToken'] ?? ($this->body()['refreshToken'] ?? null);
        if (!$plain) $this->error(401, 'Missing refresh token');

        $hash = hash('sha256', $plain);
        $rtm = $this->model('RefreshTokenModel');
        $row = $rtm->findValidByHash($hash);
        if (!$row) $this->error(401, 'Invalid or expired refresh token');

        // Einmalige Verwendung: alten Eintrag löschen (Rotation)
        $rtm->deleteById((int)$row['ID']);

        // User laden
        $user = $this->model('UserModel')->find((int)$row['userID']);
        if (!$user) $this->error(401, 'User not found');

        // neuen Access-Token erstellen
        $now = time();
        $accessTtl = (int) (getenv('ACCESS_TOKEN_TTL') ?: 900);
        $payload = [
            'iss'  => getenv('JWT_ISSUER') ?: 'asm-app',
            'sub'  => (int)$user['ID'],
            'role' => (int)$user['roleID'],
            'iat'  => $now,
            'exp'  => $now + $accessTtl,
        ];
        $secret = getenv('JWT_SECRET');
        $accessToken = \Firebase\JWT\JWT::encode($payload, $secret, 'HS256');

        // neuen Refresh-Token ausstellen (Rotation)
        $days = (int) (getenv('REFRESH_TOKEN_TTL_DAYS') ?: 30);
        $plainRefresh = bin2hex(random_bytes(64));
        $refreshHash  = hash('sha256', $plainRefresh);
        $expiresAt    = date('Y-m-d H:i:s', $now + $days * 86400);
        $rtm->create((int)$user['ID'], $refreshHash, $expiresAt);

        setcookie('refreshToken', $plainRefresh, [
            'expires'  => $now + $days * 86400,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);

        $this->json(200, [
            'accessToken' => $accessToken,
            'tokenType'   => 'Bearer',
            'expiresIn'   => $accessTtl,
        ]);
    }

    public function me() {

    }
}