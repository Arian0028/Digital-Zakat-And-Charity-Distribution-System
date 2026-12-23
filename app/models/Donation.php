<?php
require_once __DIR__ . '/../config/db.php';
class Donation
{
    public function __construct(private PDO $db)
    {
    }
    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO donations(donor_id,amount,category,payment_method,reference,anonymous,note) VALUES(?,?,?,?,?,?,?)');
        $s->execute([$d['donor_id'], $d['amount'], $d['category'], $d['payment_method'], $d['reference'], $d['anonymous'], $d['note']]);
        return (int) $this->db->lastInsertId();
    }
    public function forDonor(int $id, string $q = ''): array
    {
        $sql = 'SELECT * FROM donations WHERE donor_id=?';
        $args = [$id];
        if ($q !== '') {
            $sql .= ' AND (category LIKE ? OR status LIKE ? OR reference LIKE ?)';
            $like = '%' . $q . '%';
            array_push($args, $like, $like, $like);
        }
        $sql .= ' ORDER BY created_at DESC';
        $s = $this->db->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }
    public function findOwned(int $donationId, int $donorId): ?array
    {
        $s = $this->db->prepare('SELECT * FROM donations WHERE id=? AND donor_id=?');
        $s->execute([$donationId, $donorId]);
        return $s->fetch() ?: null;
    }
    public function updateOwned(int $id, int $donorId, array $d): bool
    {
        $s = $this->db->prepare("UPDATE donations SET amount=?,category=?,payment_method=?,reference=?,anonymous=?,note=? WHERE id=? AND donor_id=? AND status='Pending'");
        return $s->execute([$d['amount'], $d['category'], $d['payment_method'], $d['reference'], $d['anonymous'], $d['note'], $id, $donorId]);
    }
    public function deleteOwned(int $id, int $donorId): bool
    {
        $s = $this->db->prepare("DELETE FROM donations WHERE id=? AND donor_id=? AND status='Pending'");
        return $s->execute([$id, $donorId]);
    }
    public function countForDonor(int $id): int
    {
        $s = $this->db->prepare('SELECT COUNT(*) FROM donations WHERE donor_id=?');
        $s->execute([$id]);
        return (int) $s->fetchColumn();
    }
    public function totalForDonor(int $id): float
    {
        $s = $this->db->prepare("SELECT COALESCE(SUM(amount),0) FROM donations WHERE donor_id=? AND status IN ('Verified','Completed')");
        $s->execute([$id]);
        return (float) $s->fetchColumn();
    }
}
