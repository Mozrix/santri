<?php
class Doctor
{
    public static function all(bool $activeOnly = false): array
    {
        $sql = 'SELECT d.*, p.name AS poli_name, p.code AS poli_code
                FROM doctors d JOIN poli p ON p.id = d.poli_id';
        if ($activeOnly) $sql .= ' WHERE d.is_active = 1';
        $sql .= ' ORDER BY p.id, d.name';
        return db()->query($sql)->fetchAll();
    }

    public static function byPoli(int $poliId): array
    {
        $st = db()->prepare('SELECT * FROM doctors WHERE poli_id = ? AND is_active = 1 ORDER BY name');
        $st->execute([$poliId]);
        return $st->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $st = db()->prepare('SELECT d.*, p.name AS poli_name, p.code AS poli_code FROM doctors d JOIN poli p ON p.id=d.poli_id WHERE d.id=?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(array $d): int
    {
        $st = db()->prepare('INSERT INTO doctors (poli_id, name, specialization, photo, is_active) VALUES (?, ?, ?, ?, ?)');
        $st->execute([
            (int)$d['poli_id'],
            $d['name'],
            $d['specialization'] ?? null,
            $d['photo'] ?? null,
            !empty($d['is_active']) ? 1 : 0,
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        $st = db()->prepare('UPDATE doctors SET poli_id=?, name=?, specialization=?, photo=?, is_active=? WHERE id=?');
        return $st->execute([
            (int)$d['poli_id'],
            $d['name'],
            $d['specialization'] ?? null,
            $d['photo'] ?? null,
            !empty($d['is_active']) ? 1 : 0,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $st = db()->prepare('DELETE FROM doctors WHERE id = ?');
        return $st->execute([$id]);
    }

    public static function withScheduleSummary(int $poliId): array
    {
        $sql = "SELECT d.*,
                  GROUP_CONCAT(s.day_of_week ORDER BY FIELD(s.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') SEPARATOR ', ') AS days_str,
                  MIN(s.time_start) AS time_start,
                  MAX(s.time_end)   AS time_end,
                  (SELECT COUNT(*) FROM queues q WHERE q.doctor_id=d.id AND q.schedule_date=CURDATE() AND q.status IN ('wait','call','progress')) AS queue_now
                FROM doctors d
                LEFT JOIN schedules s ON s.doctor_id = d.id
                WHERE d.poli_id = ? AND d.is_active = 1
                GROUP BY d.id
                ORDER BY d.name";
        $st = db()->prepare($sql);
        $st->execute([$poliId]);
        return $st->fetchAll();
    }
}
