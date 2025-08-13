<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class RefreshTokenModel extends Model {
    public function create(int $userId, string $tokenHash, string $expiresAt): void {
        $stmt = $this->db->prepare(
            'INSERT INTO refresh_token (userID, token, expiresAt) VALUES (?, ?, ?)'
        );
        $stmt->execute([$userId, $tokenHash, $expiresAt]);
    }

    public function findValidByHash(string $tokenHash): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM refresh_token WHERE token = ? AND expiresAt > NOW() ORDER BY ID DESC LIMIT 1'
        );
        $stmt->execute([$tokenHash]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function deleteById(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM refresh_token WHERE ID = ?');
        $stmt->execute([$id]);
    }

    public function deleteAllForUser(int $userId): void {
        $stmt = $this->db->prepare('DELETE FROM refresh_token WHERE userID = ?');
        $stmt->execute([$userId]);
    }
}
