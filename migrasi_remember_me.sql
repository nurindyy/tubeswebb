-- =======================================================
-- Migrasi: tambahkan kolom remember-me ke tabel tb_user
-- Jalankan file ini HANYA JIKA database sudah pernah dibuat
-- sebelumnya (dari versi awal database.sql tanpa kolom ini).
-- Jika baru install dari database.sql terbaru, TIDAK PERLU
-- menjalankan file ini karena kolom sudah termasuk di sana.
-- =======================================================
USE db_posyandu;

ALTER TABLE tb_user
    ADD COLUMN remember_token VARCHAR(255) DEFAULT NULL,
    ADD COLUMN remember_expiry DATETIME DEFAULT NULL;
