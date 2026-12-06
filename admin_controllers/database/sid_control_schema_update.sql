-- =========================================================================
-- SAAS SID PLATFORM - PEMBARUAN STRUKTUR DATABASE KONTROL (SID_CONTROL)
-- PERINGATAN: SKRIP INI HANYA UNTUK DATABASE 'sid_control'
-- JANGAN SEKALI-KALI MENJALANKANNYA PADA DATABASE TENANT 'sid_kesik'!
-- =========================================================================

-- 1. Kunci secara eksplisit ke database sid_control
CREATE DATABASE IF NOT EXISTS `sid_control` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sid_control`;

-- 2. TABEL DESA (DATA WILAYAH & PROFIL ADMINISTRATIF PEMERINTAHAN DESA)
CREATE TABLE IF NOT EXISTS `desa` (
  `id_desa` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_desa` varchar(255) NOT NULL,
  `kode_desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(255) DEFAULT NULL,
  `kabupaten` varchar(255) DEFAULT NULL,
  `provinsi` varchar(255) DEFAULT NULL,
  `kode_pos` varchar(20) DEFAULT NULL,
  `alamat_kantor` text DEFAULT NULL,
  `nama_kades` varchar(255) DEFAULT NULL,
  `nik_kades` varchar(50) DEFAULT NULL,
  `telepon_desa` varchar(50) DEFAULT NULL,
  `email_desa` varchar(255) DEFAULT NULL,
  `website_resmi` varchar(255) DEFAULT NULL,
  `luas_wilayah` varchar(100) DEFAULT NULL,
  `jumlah_penduduk` int(10) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_desa`),
  UNIQUE KEY `desa_kode_desa_unique` (`kode_desa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. TABEL USERS (PENGGUNA: SUPER ADMIN & MEMBER PENGELOLA DESA)
-- Menambahkan kolom id_user, nama_depan, nama_belakang, nomer, role, status, online, avatar
SET @dbname = DATABASE();
SET @tablename = "users";

-- Tambah id_user jika belum ada
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_user") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `id_user` bigint(20) unsigned NULL AFTER `id`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah nama_depan
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "nama_depan") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `nama_depan` varchar(255) NULL AFTER `name`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah nama_belakang
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "nama_belakang") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `nama_belakang` varchar(255) NULL AFTER `nama_depan`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah nomer (kontak / WhatsApp)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "nomer") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `nomer` varchar(50) NULL AFTER `email`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah role
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "role") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `role` varchar(50) NOT NULL DEFAULT 'tenant' AFTER `nomer`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah status
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "status") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `status` varchar(50) NOT NULL DEFAULT 'active' AFTER `role`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah online
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "online") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `online` tinyint(1) NOT NULL DEFAULT 0 AFTER `status`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah avatar
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "avatar") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `avatar` varchar(255) NULL AFTER `password`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah tenant_id
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "tenant_id") > 0,
  "SELECT 1",
  "ALTER TABLE `users` ADD COLUMN `tenant_id` bigint(20) unsigned NULL AFTER `avatar`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;


-- 4. TABEL TENANTS (MEMBER / INSTANSI DESA)
SET @tablename = "tenants";

-- Tambah id_tenant
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_tenant") > 0,
  "SELECT 1",
  "ALTER TABLE `tenants` ADD COLUMN `id_tenant` bigint(20) unsigned NULL AFTER `id`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah id_user (Relasi Member User)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_user") > 0,
  "SELECT 1",
  "ALTER TABLE `tenants` ADD COLUMN `id_user` bigint(20) unsigned NULL AFTER `id_tenant`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah id_desa (Relasi Data Wilayah Desa)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_desa") > 0,
  "SELECT 1",
  "ALTER TABLE `tenants` ADD COLUMN `id_desa` bigint(20) unsigned NULL AFTER `id_user`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah custom_domain
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "custom_domain") > 0,
  "SELECT 1",
  "ALTER TABLE `tenants` ADD COLUMN `custom_domain` varchar(255) NULL AFTER `subdomain`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;


-- 5. TABEL SUBSCRIPTIONS (SUMBER KEBENARAN / SSOT)
SET @tablename = "subscriptions";

-- Tambah id_subscribe
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_subscribe") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `id_subscribe` bigint(20) unsigned NULL AFTER `id`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah id_tenant
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_tenant") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `id_tenant` bigint(20) unsigned NULL AFTER `id_subscribe`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah id_plan
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_plan") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `id_plan` bigint(20) unsigned NULL AFTER `id_tenant`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah durasi
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "durasi") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `durasi` int(11) NOT NULL DEFAULT 12 AFTER `id_plan`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah billing_cycle
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "billing_cycle") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `billing_cycle` varchar(50) NOT NULL DEFAULT 'annually' AFTER `durasi`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah started_at
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "started_at") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `started_at` timestamp NULL AFTER `starts_at`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah expired_at
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "expired_at") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `expired_at` timestamp NULL AFTER `ends_at`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah invoice_number
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "invoice_number") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `invoice_number` varchar(100) NULL AFTER `expired_at`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah total_amount
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "total_amount") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00 AFTER `invoice_number`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah payment_status
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "payment_status") > 0,
  "SELECT 1",
  "ALTER TABLE `subscriptions` ADD COLUMN `payment_status` varchar(50) NOT NULL DEFAULT 'pending' AFTER `total_amount`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;


-- 6. TABEL PLANS (PAKET)
SET @tablename = "plans";

-- Tambah id_plan
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "id_plan") > 0,
  "SELECT 1",
  "ALTER TABLE `plans` ADD COLUMN `id_plan` bigint(20) unsigned NULL AFTER `id`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah tier_tag
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = "tier_tag") > 0,
  "SELECT 1",
  "ALTER TABLE `plans` ADD COLUMN `tier_tag` varchar(100) NULL AFTER `name`;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;


-- 7. SINKRONISASI ID ALIAS DI SID_CONTROL
UPDATE `users` SET `id_user` = `id` WHERE `id_user` IS NULL;
UPDATE `tenants` SET `id_tenant` = `id` WHERE `id_tenant` IS NULL;
UPDATE `subscriptions` SET `id_subscribe` = `id` WHERE `id_subscribe` IS NULL;
UPDATE `subscriptions` SET `id_tenant` = `tenant_id` WHERE `id_tenant` IS NULL;
UPDATE `subscriptions` SET `id_plan` = `plan_id` WHERE `id_plan` IS NULL;
UPDATE `plans` SET `id_plan` = `id` WHERE `id_plan` IS NULL;

-- SELESAI: DATABASE SID_CONTROL TELAH DIPERBARUI SECARA AMAN DAN TERISOLASI
