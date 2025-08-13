<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class UserModel extends Model {
    public function getAll(): array {
        $stmt = $this->db->query('SELECT * FROM `user`');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM `user` WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM `user` WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): array {
        $stmt = $this->db->prepare('INSERT INTO `user` (prename, name, email, password) VALUES (?, ?, ?, ?)');
        $stmt->execute([$data['name'], $data['email']]);

        return $this->find($this->db->lastInsertId());
    }

    public function update($id, array $data): bool {
        $stmt = $this->db->prepare('UPDATE `user` SET prename = ?, name = ?, email = ? WHERE id = ?');
        $stmt->execute([$data['prename'], $data['name'], $data['email'], $id]);

        return $stmt->rowCount() > 0;
    }

    public function delete($id): bool {
        $stmt = $this->db->prepare('DELETE FROM `user` WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public function authenticate(string $email, string $password): array|false {
        $stmt = $this->db->prepare('SELECT * FROM `user` WHERE email = ? AND password = ?');
        $stmt->execute([$email, $password]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
