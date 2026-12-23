<?php
require_once __DIR__ . '/../config/db.php';
class User
{
    public function __construct(private PDO $db)
    {
    }
    public function create(array $data): int
    {
        $s = $this->db->prepare('INSERT INTO users(name,email,password_hash,phone,address) VALUES(?,?,?,?,?)');
        $s->execute([$data['name'], $data['email'], $data['password_hash'], $data['phone'], $data['address']]);
        return (int) $this->db->lastInsertId();
    }
    public function findByEmail(string $email): ?array
    {
        $s = $this->db->prepare('SELECT * FROM users WHERE email=?');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }
    public function findById(int $id): ?array
    {
        $s = $this->db->prepare('SELECT id,name,email,phone,address,created_at FROM users WHERE id=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    public function update(int $id, array $d): bool
    {
        $s = $this->db->prepare('UPDATE users SET name=?,phone=?,address=? WHERE id=?');
        return $s->execute([$d['name'], $d['phone'], $d['address'], $id]);
    }
    public function updatePassword(int $id, string $hash): bool
    {
        $s = $this->db->prepare('UPDATE users SET password_hash=? WHERE id=?');
        return $s->execute([$hash, $id]);
    }
    public function delete(int $id): bool
    {
        $s = $this->db->prepare('DELETE FROM users WHERE id=?');
        return $s->execute([$id]);
    }
}
