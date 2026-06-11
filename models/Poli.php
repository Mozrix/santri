<?php
class Poli
{
    public static function all(bool $openOnly = false): array
    {
        $sql = 'SELECT * FROM poli' . ($openOnly ? ' WHERE is_open = 1' : '') . ' ORDER BY id';
        return db()->query($sql)->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM poli WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function findByCode(string $code): ?array
    {
        $st = db()->prepare('SELECT * FROM poli WHERE code = ?');
        $st->execute([$code]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(array $d): int
    {
        $st = db()->prepare('INSERT INTO poli (code, name, sub, icon, capacity_daily, is_open) VALUES (?, ?, ?, ?, ?, ?)');
        $st->execute([
            strtoupper(substr($d['code'], 0, 3)),
            $d['name'],
            $d['sub'] ?? null,
            $d['icon'] ?? 'Stethoscope',
            (int)($d['capacity_daily'] ?? 50),
            !empty($d['is_open']) ? 1 : 0,
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        $st = db()->prepare('UPDATE poli SET code=?, name=?, sub=?, icon=?, capacity_daily=?, is_open=? WHERE id=?');
        return $st->execute([
            strtoupper(substr($d['code'], 0, 3)),
            $d['name'],
            $d['sub'] ?? null,
            $d['icon'] ?? 'Stethoscope',
            (int)($d['capacity_daily'] ?? 50),
            !empty($d['is_open']) ? 1 : 0,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $st = db()->prepare('DELETE FROM poli WHERE id = ?');
        return $st->execute([$id]);
    }

    /** Statistik live: jumlah antrean per poli untuk hari ini */
    public static function liveStats(): array
    {
        $sql = "SELECT p.id, p.code, p.name, p.icon, p.capacity_daily,
                       COUNT(q.id) AS total,
                       SUM(CASE WHEN q.status='wait' THEN 1 ELSE 0 END) AS waiting,
                       SUM(CASE WHEN q.status='done' THEN 1 ELSE 0 END) AS done,
                       (SELECT ticket_code FROM queues q2 WHERE q2.poli_id=p.id AND q2.schedule_date=CURDATE() AND q2.status IN ('call','progress') ORDER BY q2.called_at DESC LIMIT 1) AS current_ticket,
                       (SELECT ticket_code FROM queues q3 WHERE q3.poli_id=p.id AND q3.schedule_date=CURDATE() AND q3.status='done' ORDER BY q3.completed_at DESC LIMIT 1) AS last_ticket
                FROM poli p
                LEFT JOIN queues q ON q.poli_id = p.id AND q.schedule_date = CURDATE()
                WHERE p.is_open = 1
                GROUP BY p.id
                ORDER BY p.id";
        return db()->query($sql)->fetchAll();
    }
}
