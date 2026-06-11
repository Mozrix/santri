<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function existsEmail(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = ?';
        $params = [$email];
        if ($exceptId) { $sql .= ' AND id <> ?'; $params[] = $exceptId; }
        $st = db()->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn() > 0;
    }

    public static function existsNik(string $nik, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE nik = ?';
        $params = [$nik];
        if ($exceptId) { $sql .= ' AND id <> ?'; $params[] = $exceptId; }
        $st = db()->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn() > 0;
    }

    public static function create(array $data): int
    {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $sql = 'INSERT INTO users (nik, name, email, password_hash, phone, birth, gender, address, blood_type, insurance_type, insurance_no, insurance_class)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $st = db()->prepare($sql);
        $st->execute([
            $data['nik'],
            $data['name'],
            $data['email'],
            $hash,
            $data['phone'] ?? null,
            !empty($data['birth']) ? $data['birth'] : null,
            $data['gender'] ?? null,
            $data['address'] ?? null,
            $data['blood_type'] ?? null,
            $data['insurance_type'] ?? 'Umum',
            $data['insurance_no'] ?? null,
            $data['insurance_class'] ?? null,
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $allowed = ['name','phone','birth','gender','address','blood_type','insurance_type','insurance_no','insurance_class','email','nik'];
        $set = []; $params = [];
        foreach ($allowed as $k) {
            if (array_key_exists($k, $data)) { $set[] = "$k = ?"; $params[] = $data[$k]; }
        }
        if (!$set) return false;
        $params[] = $id;
        $st = db()->prepare('UPDATE users SET ' . implode(', ', $set) . ' WHERE id = ?');
        return $st->execute($params);
    }

    public static function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $st = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        return $st->execute([$hash, $id]);
    }

    public static function delete(int $id): bool
    {
        $st = db()->prepare('DELETE FROM users WHERE id = ?');
        return $st->execute([$id]);
    }

    public static function authenticate(string $email, string $password): ?array
    {
        $u = self::findByEmail($email);
        if (!$u || !password_verify($password, $u['password_hash'])) return null;
        return $u;
    }

    public static function listAll(string $search = '', int $limit = 100, int $offset = 0): array
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql = 'SELECT * FROM users WHERE name LIKE ? OR email LIKE ? OR nik LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?';
            $st = db()->prepare($sql);
            $st->bindValue(1, $like);
            $st->bindValue(2, $like);
            $st->bindValue(3, $like);
            $st->bindValue(4, $limit, PDO::PARAM_INT);
            $st->bindValue(5, $offset, PDO::PARAM_INT);
            $st->execute();
        } else {
            $st = db()->prepare('SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?');
            $st->bindValue(1, $limit, PDO::PARAM_INT);
            $st->bindValue(2, $offset, PDO::PARAM_INT);
            $st->execute();
        }
        return $st->fetchAll();
    }

    public static function count(string $search = ''): int
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $st = db()->prepare('SELECT COUNT(*) FROM users WHERE name LIKE ? OR email LIKE ? OR nik LIKE ?');
            $st->execute([$like, $like, $like]);
        } else {
            $st = db()->query('SELECT COUNT(*) FROM users');
        }
        return (int)$st->fetchColumn();
    }
}
