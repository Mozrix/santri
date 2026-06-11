<?php
class Queue
{
    /**
     * Generate nomor antrean baru atomik per (poli, tanggal).
     * Memakai transaksi + SELECT ... FOR UPDATE untuk hindari duplikat.
     *
     * @return array ['number'=>int, 'ticket_code'=>string, 'prefix'=>string]
     */
    public static function generateNumber(int $poliId, string $date): array
    {
        $pdo = db();
        $poli = Poli::findById($poliId);
        if (!$poli) throw new RuntimeException('Poli tidak ditemukan.');
        $prefix = $poli['code'];

        $pdo->beginTransaction();
        try {
            // Lock counter row
            $st = $pdo->prepare('SELECT last_number FROM queue_counters WHERE poli_id = ? AND counter_date = ? FOR UPDATE');
            $st->execute([$poliId, $date]);
            $row = $st->fetch();

            if ($row === false) {
                // Buat row baru, mulai dari 0
                $ins = $pdo->prepare('INSERT INTO queue_counters (poli_id, counter_date, last_number) VALUES (?, ?, 0)');
                $ins->execute([$poliId, $date]);
                $last = 0;
            } else {
                $last = (int)$row['last_number'];
            }

            $next = $last + 1;
            $upd = $pdo->prepare('UPDATE queue_counters SET last_number = ? WHERE poli_id = ? AND counter_date = ?');
            $upd->execute([$next, $poliId, $date]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return [
            'number'      => $next,
            'prefix'      => $prefix,
            'ticket_code' => $prefix . '-' . str_pad((string)$next, 3, '0', STR_PAD_LEFT),
        ];
    }

    /**
     * Buat tiket antrean baru (online / walk-in)
     */
    public static function create(array $data): array
    {
        $poliId   = (int)$data['poli_id'];
        $doctorId = (int)$data['doctor_id'];
        $date     = $data['schedule_date'] ?? date('Y-m-d');
        $time     = $data['schedule_time'] ?? null;

        // Validasi: pastikan doctor di poli yang sama
        $doc = Doctor::findById($doctorId);
        if (!$doc || (int)$doc['poli_id'] !== $poliId) {
            throw new InvalidArgumentException('Dokter tidak terdaftar di poli yang dipilih.');
        }

        // Cek user belum punya antrean aktif di tanggal yang sama
        if (!empty($data['user_id'])) {
            $active = self::activeForUser((int)$data['user_id']);
            if ($active) {
                throw new RuntimeException('Anda sudah memiliki antrean aktif. Selesaikan atau batalkan dulu.');
            }
        }

        $gen = self::generateNumber($poliId, $date);

        $sql = 'INSERT INTO queues
                  (ticket_code, prefix, number, user_id, walkin_name, walkin_nik, walkin_phone,
                   doctor_id, poli_id, schedule_date, schedule_time, complaint, status,
                   insurance_type, registered_via)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $st = db()->prepare($sql);
        $st->execute([
            $gen['ticket_code'],
            $gen['prefix'],
            $gen['number'],
            $data['user_id'] ?? null,
            $data['walkin_name'] ?? null,
            $data['walkin_nik'] ?? null,
            $data['walkin_phone'] ?? null,
            $doctorId,
            $poliId,
            $date,
            $time,
            $data['complaint'] ?? null,
            'wait',
            $data['insurance_type'] ?? 'Umum',
            $data['registered_via'] ?? 'online',
        ]);

        $id = (int)db()->lastInsertId();
        return self::findById($id);
    }

    public static function findById(int $id): ?array
    {
        $sql = 'SELECT q.*, p.name AS poli_name, p.code AS poli_code, d.name AS doctor_name, d.specialization,
                       u.name AS user_name, u.nik AS user_nik
                FROM queues q
                JOIN poli p ON p.id = q.poli_id
                JOIN doctors d ON d.id = q.doctor_id
                LEFT JOIN users u ON u.id = q.user_id
                WHERE q.id = ?';
        $st = db()->prepare($sql);
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    /** Antrean aktif (wait/call/progress) milik user */
    public static function activeForUser(int $userId): ?array
    {
        $sql = "SELECT q.*, p.name AS poli_name, p.code AS poli_code, d.name AS doctor_name
                FROM queues q
                JOIN poli p ON p.id = q.poli_id
                JOIN doctors d ON d.id = q.doctor_id
                WHERE q.user_id = ? AND q.status IN ('wait','call','progress')
                ORDER BY q.created_at DESC LIMIT 1";
        $st = db()->prepare($sql);
        $st->execute([$userId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    /** Hitung berapa pasien di depan & nomor yang sedang dipanggil di poli */
    public static function frontStats(array $queue): array
    {
        // Pasien di depan: dengan number lebih kecil, tanggal sama, status wait/call/progress
        $st = db()->prepare("SELECT COUNT(*) FROM queues
                             WHERE poli_id = ? AND schedule_date = ?
                               AND number < ? AND status IN ('wait','call','progress')");
        $st->execute([$queue['poli_id'], $queue['schedule_date'], $queue['number']]);
        $ahead = (int)$st->fetchColumn();

        // Sedang dipanggil (status='call' terbaru)
        $st2 = db()->prepare("SELECT ticket_code, number FROM queues
                              WHERE poli_id = ? AND schedule_date = ? AND status IN ('call','progress')
                              ORDER BY status='progress' DESC, called_at DESC LIMIT 1");
        $st2->execute([$queue['poli_id'], $queue['schedule_date']]);
        $current = $st2->fetch() ?: null;

        return [
            'ahead'   => $ahead,
            'eta'     => $ahead * QUEUE_ETA_PER_PERSON,
            'calling' => $current ? $current['ticket_code'] : null,
            'calling_number' => $current ? (int)$current['number'] : 0,
        ];
    }

    /** Update status (oleh petugas) */
    public static function setStatus(int $id, string $status, ?int $staffId = null): bool
    {
        if (!array_key_exists($status, QUEUE_STATUSES)) {
            throw new InvalidArgumentException('Status tidak valid: ' . $status);
        }
        $sets = ['status = ?', 'handled_by = ?'];
        $params = [$status, $staffId];

        if ($status === 'call')     $sets[] = 'called_at = NOW()';
        if ($status === 'progress') $sets[] = 'started_at = NOW()';
        if ($status === 'done')     $sets[] = 'completed_at = NOW()';

        $sql = 'UPDATE queues SET ' . implode(', ', $sets) . ' WHERE id = ?';
        $params[] = $id;
        $st = db()->prepare($sql);
        return $st->execute($params);
    }

    /** Petugas memanggil nomor: skip nomor sebelumnya yang masih 'call' (tak hadir), set nomor baru ke 'call' */
    public static function callNext(int $queueId, int $staffId): array
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $q = self::findById($queueId);
            if (!$q) throw new RuntimeException('Antrean tidak ditemukan.');
            if ($q['status'] !== 'wait') throw new RuntimeException('Hanya antrean Menunggu yang bisa dipanggil.');

            // Set previous call → skip (tidak hadir setelah panggilan kedua)
            $pdo->prepare("UPDATE queues SET status='skip' WHERE poli_id=? AND schedule_date=? AND status='call' AND id<>?")
                ->execute([$q['poli_id'], $q['schedule_date'], $queueId]);

            $pdo->prepare("UPDATE queues SET status='call', called_at=NOW(), handled_by=? WHERE id=?")
                ->execute([$staffId, $queueId]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        return self::findById($queueId);
    }

    /** Cancel oleh user */
    public static function cancel(int $queueId, int $userId): bool
    {
        $st = db()->prepare("UPDATE queues SET status='cancel' WHERE id = ? AND user_id = ? AND status IN ('wait','call')");
        $st->execute([$queueId, $userId]);
        return $st->rowCount() > 0;
    }

    /** Riwayat user (selain wait/call/progress) */
    public static function historyForUser(int $userId, ?string $statusFilter = null): array
    {
        $sql = "SELECT q.*, p.name AS poli_name, d.name AS doctor_name
                FROM queues q
                JOIN poli p ON p.id = q.poli_id
                JOIN doctors d ON d.id = q.doctor_id
                WHERE q.user_id = ? AND q.status IN ('done','cancel','skip')";
        $params = [$userId];
        if ($statusFilter && $statusFilter !== 'Semua') {
            $map = ['Selesai' => 'done', 'Dibatalkan' => 'cancel'];
            if (isset($map[$statusFilter])) {
                $sql .= ' AND q.status = ?';
                $params[] = $map[$statusFilter];
            }
        }
        $sql .= ' ORDER BY q.created_at DESC LIMIT 200';
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Daftar antrean hari ini untuk admin (filter & search) */
    public static function listToday(?int $poliId = null, ?string $status = null, string $search = ''): array
    {
        $sql = "SELECT q.*, p.name AS poli_name, p.code AS poli_code, d.name AS doctor_name,
                       COALESCE(u.name, q.walkin_name) AS patient_name,
                       COALESCE(u.nik, q.walkin_nik) AS patient_nik
                FROM queues q
                JOIN poli p ON p.id = q.poli_id
                JOIN doctors d ON d.id = q.doctor_id
                LEFT JOIN users u ON u.id = q.user_id
                WHERE q.schedule_date = CURDATE()";
        $params = [];
        if ($poliId) { $sql .= ' AND q.poli_id = ?'; $params[] = $poliId; }
        if ($status) { $sql .= ' AND q.status = ?'; $params[] = $status; }
        if ($search !== '') {
            $sql .= ' AND (q.ticket_code LIKE ? OR u.name LIKE ? OR q.walkin_name LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        $sql .= " ORDER BY FIELD(q.status,'call','progress','wait','skip','done','cancel'), q.number ASC";
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Antrean wait di sebuah poli, urut nomor */
    public static function waitListByPoli(int $poliId): array
    {
        $sql = "SELECT q.*, COALESCE(u.name, q.walkin_name) AS patient_name
                FROM queues q
                LEFT JOIN users u ON u.id = q.user_id
                WHERE q.poli_id = ? AND q.schedule_date = CURDATE() AND q.status = 'wait'
                ORDER BY q.number ASC LIMIT 30";
        $st = db()->prepare($sql);
        $st->execute([$poliId]);
        return $st->fetchAll();
    }

    /** Antrean yang sedang call/progress di sebuah poli */
    public static function currentForPoli(int $poliId): ?array
    {
        $sql = "SELECT q.*, COALESCE(u.name, q.walkin_name) AS patient_name
                FROM queues q
                LEFT JOIN users u ON u.id = q.user_id
                WHERE q.poli_id = ? AND q.schedule_date = CURDATE() AND q.status IN ('call','progress')
                ORDER BY status='progress' DESC, called_at DESC LIMIT 1";
        $st = db()->prepare($sql);
        $st->execute([$poliId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    /** Antrean done/skip terakhir di sebuah poli (untuk history loket) */
    public static function recentForPoli(int $poliId, int $limit = 10): array
    {
        $sql = "SELECT q.*, COALESCE(u.name, q.walkin_name) AS patient_name
                FROM queues q
                LEFT JOIN users u ON u.id = q.user_id
                WHERE q.poli_id = ? AND q.schedule_date = CURDATE() AND q.status IN ('done','skip','cancel','progress')
                ORDER BY COALESCE(q.completed_at, q.started_at, q.called_at, q.created_at) DESC
                LIMIT ?";
        $st = db()->prepare($sql);
        $st->bindValue(1, $poliId, PDO::PARAM_INT);
        $st->bindValue(2, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function countByStatusToday(string $status): int
    {
        $st = db()->prepare("SELECT COUNT(*) FROM queues WHERE schedule_date = CURDATE() AND status = ?");
        $st->execute([$status]);
        return (int)$st->fetchColumn();
    }

    public static function countToday(): int
    {
        return (int)db()->query("SELECT COUNT(*) FROM queues WHERE schedule_date = CURDATE()")->fetchColumn();
    }

    public static function avgWaitMinutesToday(): int
    {
        $sql = "SELECT AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at))
                FROM queues
                WHERE schedule_date = CURDATE() AND called_at IS NOT NULL";
        $r = db()->query($sql)->fetchColumn();
        return $r ? (int)round($r) : 0;
    }

    /** Volume per jam hari ini (untuk grafik dashboard) */
    public static function hourlyVolume(): array
    {
        $sql = "SELECT HOUR(created_at) AS h, COUNT(*) AS c
                FROM queues
                WHERE schedule_date = CURDATE()
                GROUP BY HOUR(created_at)
                ORDER BY h";
        $rows = db()->query($sql)->fetchAll();
        $out = array_fill(7, 11, 0); // jam 7-17
        foreach ($rows as $r) {
            $h = (int)$r['h'];
            if (isset($out[$h])) $out[$h] = (int)$r['c'];
        }
        return $out;
    }

    public static function recentEvents(int $limit = 10): array
    {
        $sql = "SELECT q.ticket_code, q.status, q.called_at, q.completed_at, q.created_at, q.handled_by, s.loket
                FROM queues q
                LEFT JOIN staff s ON s.id = q.handled_by
                WHERE q.schedule_date = CURDATE()
                ORDER BY GREATEST(q.created_at, COALESCE(q.called_at, q.created_at), COALESCE(q.completed_at, q.created_at)) DESC
                LIMIT ?";
        $st = db()->prepare($sql);
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /** Laporan: agregat KPI bulanan & top poli */
    public static function reportMonthly(int $year, int $month): array
    {
        $st = db()->prepare("SELECT
                COUNT(*) AS total,
                SUM(status='done') AS done,
                SUM(status='cancel') AS cancel,
                SUM(status='skip') AS skip,
                AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at)) AS avg_wait
              FROM queues
              WHERE YEAR(schedule_date)=? AND MONTH(schedule_date)=?");
        $st->execute([$year, $month]);
        return $st->fetch() ?: [];
    }

    public static function topPoliMonthly(int $year, int $month, int $limit = 5): array
    {
        $st = db()->prepare("SELECT p.name, COUNT(q.id) AS c
              FROM queues q JOIN poli p ON p.id=q.poli_id
              WHERE YEAR(q.schedule_date)=? AND MONTH(q.schedule_date)=?
              GROUP BY p.id ORDER BY c DESC LIMIT ?");
        $st->bindValue(1, $year, PDO::PARAM_INT);
        $st->bindValue(2, $month, PDO::PARAM_INT);
        $st->bindValue(3, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function dailyVolume(int $year, int $month): array
    {
        $st = db()->prepare("SELECT DAY(schedule_date) AS d, COUNT(*) AS c
                FROM queues WHERE YEAR(schedule_date)=? AND MONTH(schedule_date)=?
                GROUP BY DAY(schedule_date) ORDER BY d");
        $st->execute([$year, $month]);
        return $st->fetchAll();
    }
}
