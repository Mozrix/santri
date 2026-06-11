<?php
class Setting
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $st = db()->prepare('SELECT `value` FROM settings WHERE `key` = ?');
        $st->execute([$key]);
        $v = $st->fetchColumn();
        return $v !== false ? $v : $default;
    }

    public static function set(string $key, string $value): bool
    {
        $st = db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?)
                             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        return $st->execute([$key, $value]);
    }

    public static function all(): array
    {
        return db()->query('SELECT `key`, `value` FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
