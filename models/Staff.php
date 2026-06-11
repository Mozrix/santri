<?php
class Staff
{
    public static function findByEmail(string $email): ?array
    {
        $st = db()->prepare('SELECT * FROM staff WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM staff WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function authenticate(string $email, string $password): ?array
    {
        $s = self::findByEmail($email);
        if (!$s || !password_verify($password, $s['password_hash'])) return null;
        $st = db()->prepare('UPDATE staff SET last_login_at = NOW(), status = "online" WHERE id = ?');
        $st->execute([$s['id']]);
        return $s;
    }

    public static function listAll(): array
    {
        return db()->query('SELECT * FROM staff ORDER BY role, name')->fetchAll();
    }

    public static function create(array $data): int
    {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $sql = 'INSERT INTO staff (name, email, password_hash, role, loket, shift, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $st = db()->prepare($sql);
        $st->execute([
            $data['name'],
            $data['email'],
            $hash,
            $data['role'] ?? 'petugas',
            $data['loket'] ?? null,
            $data['shift'] ?? null,
            $data['status'] ?? 'offline',
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $allowed = ['name','email','role','loket','shift','status'];
        $set = []; $params = [];
        foreach ($allowed as $k) {
            if (array_key_exists($k, $data)) { $set[] = "$k = ?"; $params[] = $data[$k]; }
        }
        if (!empty($data['password'])) {
            $set[] = 'password_hash = ?';
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }
        if (!$set) return false;
        $params[] = $id;
        $st = db()->prepare('UPDATE staff SET ' . implode(', ', $set) . ' WHERE id = ?');
        return $st->execute($params);
    }

    public static function delete(int $id): bool
    {
        $st = db()->prepare('DELETE FROM staff WHERE id = ?');
        return $st->execute([$id]);
    }

    public static function setStatus(int $id, string $status): bool
    {
        $st = db()->prepare('UPDATE staff SET status = ? WHERE id = ?');
        return $st->execute([$status, $id]);
    }
}
