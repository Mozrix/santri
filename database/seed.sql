-- SANTRI seed data
USE santri_db;

-- ============================================================================
-- POLI (9)
-- ============================================================================
INSERT INTO poli (code, name, sub, icon, capacity_daily, is_open) VALUES
('UMU', 'Poli Umum',      'Pemeriksaan umum',  'Stethoscope', 50, 1),
('GIG', 'Poli Gigi',      'Gigi & mulut',      'Tooth',       30, 1),
('ANK', 'Poli Anak',      'Kesehatan anak',    'Baby',        40, 1),
('JTG', 'Poli Jantung',   'Kardiologi',        'Heart',       20, 1),
('MAT', 'Poli Mata',      'Oftalmologi',       'Eye',         18, 1),
('SAR', 'Poli Saraf',     'Neurologi',         'Brain',       22, 1),
('ORT', 'Poli Ortopedi',  'Tulang & sendi',    'Bone',        20, 1),
('OBG', 'Poli Kebidanan', 'Kandungan',         'Heart',       25, 1),
('FAR', 'Farmasi',        'Pengambilan obat',  'Pill',        100, 1);

-- ============================================================================
-- DOCTORS (12)
-- poli_id mengikuti urutan INSERT di atas: UMU=1, GIG=2, ANK=3, JTG=4, MAT=5, SAR=6, ORT=7, OBG=8, FAR=9
-- ============================================================================
INSERT INTO doctors (poli_id, name, specialization, is_active) VALUES
(1, 'dr. Ayu Larasati',          'Dokter Umum',          1),
(1, 'dr. Bagas Pratama',         'Dokter Umum',          1),
(2, 'drg. Citra Halim, Sp.KG',   'Konservasi Gigi',      1),
(2, 'drg. Dimas Arif',           'Dokter Gigi Umum',     1),
(3, 'dr. Eka Wulandari, Sp.A',   'Spesialis Anak',       1),
(3, 'dr. Fikri Ramadhan, Sp.A',  'Spesialis Anak',       1),
(4, 'dr. Gilang Sutisna, Sp.JP', 'Kardiologi',           1),
(5, 'dr. Hana Pertiwi, Sp.M',    'Oftalmologi',          1),
(6, 'dr. Irfan Hakim, Sp.S',     'Neurologi',            1),
(7, 'dr. Joko Nugroho, Sp.OT',   'Ortopedi',             1),
(8, 'dr. Kirana Asih, Sp.OG',    'Obstetri & Ginekologi',1),
(9, 'Apt. Linda Permata',        'Apoteker',             1);

-- ============================================================================
-- SCHEDULES (jadwal mingguan dokter)
-- ============================================================================
-- dr. Ayu (id=1) Sen-Jum 08-14
INSERT INTO schedules (doctor_id, day_of_week, time_start, time_end, capacity) VALUES
(1, 'Senin','08:00:00','14:00:00',30),(1,'Selasa','08:00:00','14:00:00',30),
(1,'Rabu','08:00:00','14:00:00',30),(1,'Kamis','08:00:00','14:00:00',30),
(1,'Jumat','08:00:00','14:00:00',30),
-- dr. Bagas (id=2) Sen-Sab 14-20
(2,'Senin','14:00:00','20:00:00',30),(2,'Selasa','14:00:00','20:00:00',30),
(2,'Rabu','14:00:00','20:00:00',30),(2,'Kamis','14:00:00','20:00:00',30),
(2,'Jumat','14:00:00','20:00:00',30),(2,'Sabtu','14:00:00','20:00:00',30),
-- drg. Citra (id=3) Sen, Rab, Jum 09-13
(3,'Senin','09:00:00','13:00:00',20),(3,'Rabu','09:00:00','13:00:00',20),
(3,'Jumat','09:00:00','13:00:00',20),
-- drg. Dimas (id=4) Sel, Kam, Sab 13-18
(4,'Selasa','13:00:00','18:00:00',20),(4,'Kamis','13:00:00','18:00:00',20),
(4,'Sabtu','13:00:00','18:00:00',20),
-- dr. Eka (id=5) Sen-Jum 09-14
(5,'Senin','09:00:00','14:00:00',25),(5,'Selasa','09:00:00','14:00:00',25),
(5,'Rabu','09:00:00','14:00:00',25),(5,'Kamis','09:00:00','14:00:00',25),
(5,'Jumat','09:00:00','14:00:00',25),
-- dr. Fikri (id=6) Sen, Rab, Jum 15-19
(6,'Senin','15:00:00','19:00:00',20),(6,'Rabu','15:00:00','19:00:00',20),
(6,'Jumat','15:00:00','19:00:00',20),
-- dr. Gilang (id=7) Sel, Kam 10-14
(7,'Selasa','10:00:00','14:00:00',15),(7,'Kamis','10:00:00','14:00:00',15),
-- dr. Hana (id=8) Sen, Rab 09-13
(8,'Senin','09:00:00','13:00:00',12),(8,'Rabu','09:00:00','13:00:00',12),
-- dr. Irfan (id=9) Sel, Kam, Sab 10-15
(9,'Selasa','10:00:00','15:00:00',15),(9,'Kamis','10:00:00','15:00:00',15),
(9,'Sabtu','10:00:00','15:00:00',15),
-- dr. Joko (id=10) Sen-Jum 13-18
(10,'Senin','13:00:00','18:00:00',18),(10,'Selasa','13:00:00','18:00:00',18),
(10,'Rabu','13:00:00','18:00:00',18),(10,'Kamis','13:00:00','18:00:00',18),
(10,'Jumat','13:00:00','18:00:00',18),
-- dr. Kirana (id=11) Sen, Rab, Jum 08-12
(11,'Senin','08:00:00','12:00:00',20),(11,'Rabu','08:00:00','12:00:00',20),
(11,'Jumat','08:00:00','12:00:00',20),
-- Apt. Linda (id=12) setiap hari 07-21
(12,'Senin','07:00:00','21:00:00',100),(12,'Selasa','07:00:00','21:00:00',100),
(12,'Rabu','07:00:00','21:00:00',100),(12,'Kamis','07:00:00','21:00:00',100),
(12,'Jumat','07:00:00','21:00:00',100),(12,'Sabtu','07:00:00','21:00:00',100),
(12,'Minggu','07:00:00','21:00:00',100);

-- ============================================================================
-- STAFF
-- Default password: admin123 (bcrypt hash)
-- Hash dihasilkan dari password_hash('admin123', PASSWORD_BCRYPT, ['cost'=>12])
-- ============================================================================
INSERT INTO staff (name, email, password_hash, role, loket, shift, status) VALUES
('Faisal Rahman',   'admin@medicaria.id',   '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'admin',   '—',         'Penuh 07:00–17:00', 'online'),
('Bagas Hermawan',  'petugas@medicaria.id', '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'petugas', 'Loket 03',  'Pagi 07:00–14:00',  'online'),
('Diana Saputri',   'diana.s@medicaria.id', '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'petugas', 'Loket 02',  'Pagi 07:00–14:00',  'online'),
('Hesti Maulida',   'hesti.m@medicaria.id', '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'petugas', 'Loket 05',  'Pagi 07:00–14:00',  'break'),
('Imam Setiawan',   'imam.s@medicaria.id',  '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'petugas', 'Loket 04',  'Sore 14:00–21:00',  'offline'),
('Joko Widodo',     'manajer@medicaria.id', '$2y$12$GN.SsR6zDa.i9UEcbobShOSR5wfrJbtpK24HQ5n5SBu5F79mG9cWu', 'manajer', '—',         'Penuh 08:00–16:00', 'offline');

-- ============================================================================
-- USERS (pasien)
-- Default password: password123
-- ============================================================================
INSERT INTO users (nik, name, email, password_hash, phone, birth, gender, address, blood_type, insurance_type, insurance_no, insurance_class) VALUES
('3201234567890001', 'Raihan Putra Wijaya', 'raihan.wijaya@mail.com', '$2y$12$sQQbY3t.PUiKWiwz/uWmn.5QsO59JPKp7B6KoqMM03W9YVNDoMqK6', '+62 812 3456 7890', '1994-08-14', 'Laki-laki', 'Jl. Cendana No. 27, RT 03/RW 05, Kel. Menteng, Jakarta Pusat', 'O+', 'BPJS', '0001 2345 6789', 'Kelas 1'),
('3201234567890002', 'Sari Wulandari',      'sari.w@mail.com',        '$2y$12$sQQbY3t.PUiKWiwz/uWmn.5QsO59JPKp7B6KoqMM03W9YVNDoMqK6', '+62 813 1234 5678', '1992-03-10', 'Perempuan', 'Jl. Mawar No. 5, Jakarta Selatan', 'A+', 'BPJS', '0001 2345 6712', 'Kelas 2'),
('3174123456712233', 'Maya Anggraini',      'maya.a@mail.com',        '$2y$12$sQQbY3t.PUiKWiwz/uWmn.5QsO59JPKp7B6KoqMM03W9YVNDoMqK6', '+62 821 4567 8901', '1990-07-22', 'Perempuan', 'Jl. Kenanga No. 12, Tangerang', 'B+', 'Umum', NULL, NULL),
('3674912345679120', 'Nadia Putri',         'nadia.p@mail.com',       '$2y$12$sQQbY3t.PUiKWiwz/uWmn.5QsO59JPKp7B6KoqMM03W9YVNDoMqK6', '+62 822 9876 5432', '2018-05-15', 'Perempuan', 'Jl. Anggrek No. 8, Bekasi', 'O-', 'BPJS', '0001 2345 9120', 'Kelas 1'),
('3201123456784419', 'Hendra Saputra',      'hendra.s@mail.com',      '$2y$12$sQQbY3t.PUiKWiwz/uWmn.5QsO59JPKp7B6KoqMM03W9YVNDoMqK6', '+62 813 4419 0001', '1985-11-30', 'Laki-laki', 'Jl. Melati No. 17, Jakarta Timur', 'A-', 'BPJS', '0001 2345 4419', 'Kelas 1');

-- ============================================================================
-- QUEUE COUNTER & SAMPLE QUEUES (hari ini)
-- Memakai CURDATE() untuk seed otomatis sesuai tanggal install
-- ============================================================================
INSERT INTO queue_counters (poli_id, counter_date, last_number) VALUES
(1, CURDATE(), 29),
(2, CURDATE(), 16),
(3, CURDATE(), 22),
(4, CURDATE(), 9),
(9, CURDATE(), 61);

-- Antrean hari ini: campuran status untuk demo dashboard admin
INSERT INTO queues (ticket_code, prefix, number, user_id, doctor_id, poli_id, schedule_date, schedule_time, complaint, status, insurance_type, registered_via, called_at, started_at, completed_at) VALUES
('UMU-025','UMU',25,5,1,1,CURDATE(),'08:00:00','Kontrol rutin','done','BPJS','online', TIMESTAMP(CURDATE(),'08:00:00'), TIMESTAMP(CURDATE(),'08:05:00'), TIMESTAMP(CURDATE(),'08:14:00')),
('UMU-026','UMU',26,5,1,1,CURDATE(),'08:15:00','Demam ringan','progress','BPJS','online', TIMESTAMP(CURDATE(),'08:15:00'), TIMESTAMP(CURDATE(),'08:18:00'), NULL),
('UMU-027','UMU',27,1,1,1,CURDATE(),'08:30:00','Sakit kepala','call','BPJS','online', TIMESTAMP(CURDATE(),'08:30:00'), NULL, NULL),
('UMU-028','UMU',28,2,1,1,CURDATE(),'08:30:00','Pusing','wait','BPJS','online', NULL, NULL, NULL),
('UMU-029','UMU',29,NULL,1,1,CURDATE(),'08:45:00','Walk-in','wait','BPJS','walkin', NULL, NULL, NULL),
('GIG-014','GIG',14,3,3,2,CURDATE(),'08:45:00','Pembersihan karang','progress','Umum','online', TIMESTAMP(CURDATE(),'08:45:00'), TIMESTAMP(CURDATE(),'08:50:00'), NULL),
('GIG-015','GIG',15,3,3,2,CURDATE(),'09:00:00','Sakit gigi','wait','Umum','online', NULL, NULL, NULL),
('GIG-016','GIG',16,NULL,3,2,CURDATE(),'09:15:00','Konsultasi','wait','Umum','walkin', NULL, NULL, NULL),
('ANK-020','ANK',20,4,5,3,CURDATE(),'08:30:00','Demam','skip','BPJS','online', TIMESTAMP(CURDATE(),'08:30:00'), NULL, NULL),
('ANK-021','ANK',21,4,5,3,CURDATE(),'09:00:00','Imunisasi','call','BPJS','online', TIMESTAMP(CURDATE(),'09:00:00'), NULL, NULL),
('ANK-022','ANK',22,4,5,3,CURDATE(),'09:30:00','Kontrol','wait','BPJS','online', NULL, NULL, NULL),
('JTG-008','JTG',8,5,7,4,CURDATE(),'10:00:00','Kontrol jantung','wait','Asuransi','online', NULL, NULL, NULL),
('JTG-009','JTG',9,NULL,7,4,CURDATE(),'10:30:00','Konsultasi','wait','Asuransi','walkin', NULL, NULL, NULL),
('FAR-061','FAR',61,1,12,9,CURDATE(),'09:00:00','Pengambilan obat','done','BPJS','online', TIMESTAMP(CURDATE(),'09:00:00'), TIMESTAMP(CURDATE(),'09:05:00'), TIMESTAMP(CURDATE(),'09:12:00'));

-- Riwayat (kunjungan lampau) untuk pasien Raihan (user_id=1)
INSERT INTO queues (ticket_code, prefix, number, user_id, doctor_id, poli_id, schedule_date, schedule_time, complaint, status, insurance_type, registered_via, completed_at, created_at) VALUES
('GIG-014-A','GIG',14,1,3,2,DATE_SUB(CURDATE(),INTERVAL 11 DAY),'10:00:00','Pembersihan karang gigi','done','BPJS','online',DATE_SUB(CURDATE(),INTERVAL 11 DAY),DATE_SUB(CURDATE(),INTERVAL 11 DAY)),
('UMU-027-B','UMU',27,1,1,1,DATE_SUB(CURDATE(),INTERVAL 58 DAY),'09:00:00','Kontrol tensi','done','BPJS','online',DATE_SUB(CURDATE(),INTERVAL 58 DAY),DATE_SUB(CURDATE(),INTERVAL 58 DAY)),
('JTG-008-C','JTG',8,1,7,4,DATE_SUB(CURDATE(),INTERVAL 70 DAY),'10:30:00','Konsultasi rutin','done','BPJS','online',DATE_SUB(CURDATE(),INTERVAL 70 DAY),DATE_SUB(CURDATE(),INTERVAL 70 DAY)),
('UMU-033-D','UMU',33,1,2,1,DATE_SUB(CURDATE(),INTERVAL 138 DAY),'15:00:00','Dibatalkan oleh pasien','cancel','BPJS','online',NULL,DATE_SUB(CURDATE(),INTERVAL 138 DAY));

-- ============================================================================
-- SETTINGS
-- ============================================================================
INSERT INTO settings (`key`, `value`) VALUES
('hospital_name', 'RS Medicaria'),
('queue_eta_minutes', '3'),
('queue_skip_threshold', '3'),
('walkin_enabled', '1'),
('notification_lead', '3');
