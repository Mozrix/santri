# SANTRI — Sistem Antrian Rumah Sakit Terintegrasi

Aplikasi web pendaftaran antrean rawat jalan online untuk **RS Medicaria** (RS demo).
Stack: **PHP 8 native + MySQL + Vanilla JS**, tanpa framework, tanpa Composer — siap dijalankan di XAMPP.

## Stack & Arsitektur

| Komponen   | Teknologi |
|------------|-----------|
| Backend    | PHP 8.1+ native, PDO MySQL |
| Frontend   | HTML server-rendered + Vanilla JS (toast, polling antrean) |
| Database   | MySQL 8 / MariaDB 10.4+ (utf8mb4) |
| Auth       | Session + bcrypt (`password_hash`) + CSRF token |
| Realtime   | Polling 4 detik ke `/api/queue_status.php` |
| Icons      | SVG sprite (`assets/icons.svg`) |
| Fonts      | Helvetica (sistem) + Instrument Serif & JetBrains Mono dari Google Fonts |

**Pola arsitektur**: MVC longgar — `models/` mengakses DB via PDO; halaman `.php` di `public/` & `admin/` bertindak sebagai controller+view klasik PHP; `api/` mengembalikan JSON untuk dipanggil JS.

## Setup XAMPP (Windows)

1. **Install XAMPP** (PHP 8.1+, MySQL 8 atau MariaDB).
2. **Letakkan folder ini** di `C:\xampp\htdocs\Sistem Antrian Rumah Sakit\` (atau ganti `htdocs` dengan path web root Anda).
3. **Jalankan Apache + MySQL** dari panel XAMPP.
4. **Buat database & import schema**:
   - Buka `http://localhost/phpmyadmin`
   - Klik **New** → buat database `santri_db` (collation `utf8mb4_unicode_ci`)
   - Pilih database, klik tab **Import**, upload `database/schema.sql`, klik **Go**
   - Lakukan hal yang sama untuk `database/seed.sql`
5. **Akses aplikasi**: `http://localhost/Sistem%20Antrian%20Rumah%20Sakit/` → otomatis redirect ke landing page

> Jika kredensial MySQL Anda berbeda dari default XAMPP (`root` tanpa password), edit `config/database.php`.

## Kredensial Default

### Pasien
| Email | Password |
|-------|----------|
| `raihan.wijaya@mail.com` | `password123` |
| `sari.w@mail.com`        | `password123` |
| `maya.a@mail.com`        | `password123` |

### Admin / Petugas (`/admin/login.php`)
| Email | Password | Peran |
|-------|----------|-------|
| `admin@medicaria.id`   | `admin123` | Admin (akses penuh) |
| `manajer@medicaria.id` | `admin123` | Manajer (laporan, jadwal, master data) |
| `petugas@medicaria.id` | `admin123` | Petugas Loket (panggil antrean) |

## Struktur Folder

```
Sistem Antrian Rumah Sakit/
├── config/             # Database & app config
├── includes/           # Bootstrap, header, footer, helpers, auth
├── models/             # User, Staff, Poli, Doctor, Schedule, Queue, Notification, Setting
├── public/             # Halaman pasien (Beranda, Login, Register, Dashboard, Daftar, Antrean, Riwayat, Profil, FAQ, About)
├── admin/              # Dashboard admin & 10 halaman manajemen
├── api/                # REST endpoint JSON (queue_status, admin_call, dll)
├── assets/
│   ├── css/            # style.css (pasien) + admin.css (admin)
│   ├── js/             # app.js, queue-poll.js, admin.js
│   └── icons.svg       # sprite SVG
├── database/
│   ├── schema.sql
│   └── seed.sql
├── .htaccess
├── index.php           # Redirect → /public/
└── README.md
```

## Logic Sistem Antrean (End-to-End)

1. **Pasien daftar** (`/public/daftar.php`) → wizard 3-step (poli → dokter → tanggal/jam + keluhan) → `Queue::create()`
2. **Generate nomor atomik**: `Queue::generateNumber()` membuka transaksi, `SELECT ... FOR UPDATE` di `queue_counters`, increment `last_number`, commit. Tidak ada nomor ganda meskipun banyak request bersamaan.
3. **Tiket** dibentuk: `prefix + "-" + zfill(number, 3)` → contoh `UMU-027`.
4. **Pasien lihat live** (`/public/antrean.php`) → JS poll `/api/queue_status.php` setiap 4 detik. Toast keluar saat tinggal 2 antrean & saat dipanggil.
5. **Petugas** (`/admin/loket.php`) klik **Panggil** → `POST /api/admin_call.php` → status `wait → call`, antrean sebelumnya `call → skip`.
6. **Petugas** klik **Mulai diperiksa** → `call → progress` (`started_at = NOW()`).
7. **Petugas** klik **Selesai** → `progress → done` (`completed_at = NOW()`).

State diagram: `wait → call → progress → done` (jalur normal); `wait/call → skip` (tidak hadir); `wait/call → cancel` (dibatalkan pasien).

## REST API Endpoints

| Method | Path                         | Auth   | Body / Query | Keterangan |
|--------|------------------------------|--------|--------------|------------|
| GET    | `/api/queue_status.php`      | user   | —            | Status antrean aktif user (untuk polling) |
| POST   | `/api/queue_cancel.php`      | user   | `queue_id, csrf` | Batalkan antrean |
| POST   | `/api/admin_call.php`        | staff  | `queue_id, csrf` | Panggil pasien |
| POST   | `/api/admin_skip.php`        | staff  | `queue_id, csrf` | Lewati pasien tidak hadir |
| POST   | `/api/admin_progress.php`    | staff  | `queue_id, csrf` | Mulai pemeriksaan |
| POST   | `/api/admin_done.php`        | staff  | `queue_id, csrf` | Selesaikan antrean |
| GET    | `/api/admin_kpi.php`         | staff  | —            | KPI dashboard live |

CRUD Poli/Dokter/Jadwal/Pasien/Petugas dilakukan via form POST di halaman `admin/*.php` (redirect-after-post pattern).

## Skema Database (9 tabel)

`users`, `staff`, `poli`, `doctors`, `schedules`, `queues`, `queue_counters`, `notifications`, `settings`. Detail kolom & relasi lihat `database/schema.sql`.

Foreign key strategi:
- `doctors.poli_id` → `poli` `ON DELETE RESTRICT` (lindungi data)
- `queues.user_id` → `users` `ON DELETE SET NULL` (riwayat tetap saat user dihapus)
- `queues.doctor_id`/`poli_id` → `RESTRICT`
- `queue_counters.poli_id` → `CASCADE`

## Security Checklist

- ✅ **Password**: bcrypt cost 12 (`PASSWORD_BCRYPT`)
- ✅ **SQL injection**: 100% PDO prepared statements
- ✅ **XSS**: helper `e()` = `htmlspecialchars(..., ENT_QUOTES, UTF-8)` di setiap output
- ✅ **CSRF**: token di `$_SESSION['csrf']` + hidden field, validasi `hash_equals`
- ✅ **Session**: `cookie_httponly`, `cookie_samesite=Lax`, `regenerate_id` setelah login
- ✅ **Authorization**: `require_login()`, `require_staff([...])`, `require_admin()`
- ✅ **.htaccess**: deny direct access ke `/config`, `/includes`, `/models`, `/database`
- ✅ **Headers**: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`
- ✅ **Race condition antrean**: transaksi `FOR UPDATE` pada `queue_counters` — guarantee no duplicate

## Cara Menggunakan (Quickstart Demo)

1. Login sebagai pasien → dashboard
2. Klik **Daftar Antrean** → pilih Poli Umum → pilih dr. Ayu → tanggal hari ini → jam 09:00 → ambil nomor
3. Buka tab baru, login sebagai petugas (`petugas@medicaria.id`)
4. Buka **Loket Pemanggilan** → pilih Poli Umum → klik **Panggil** pada antrean menunggu
5. Kembali ke tab pasien — dalam ≤4 detik status berubah dengan toast notifikasi
6. Petugas klik **Mulai diperiksa** → **Selesai dilayani** (progress → done)

## Untuk Production

- Set `APP_DEBUG = false` di `config/config.php`
- Aktifkan HTTPS, tambahkan `cookie_secure = 1` di session config
- Backup database rutin (`mysqldump santri_db > backup.sql`)
- Optional: tambahkan reverse proxy (Nginx) di depan PHP-FPM
- Optional: ganti polling menjadi WebSocket (Ratchet/Workerman) untuk skala besar

## Lisensi & Atribusi

Aplikasi demo. Desain UI/UX dari Claude Design (claude.ai/design). Icon Lucide-inspired. Font: Helvetica (sistem) + Instrument Serif (Google Fonts).
