# Skrining Penyakit Demam

Aplikasi PHP native untuk membandingkan gejala DBD, malaria, chikungunya, tifoid, dan demam kuning. Hasil merupakan skrining awal, bukan diagnosis medis.

## Menjalankan aplikasi

1. Salin folder proyek ke `htdocs` XAMPP atau folder web Laragon.
2. Nyalakan Apache dan MySQL/MariaDB.
3. Impor `database.sql` melalui phpMyAdmin.
4. Jika diperlukan, ubah koneksi melalui environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
5. Buka `http://localhost/dbd/`.

Konfigurasi default memakai database `skrining_demam`, pengguna `root`, dan password kosong.

Untuk server publik, gunakan kredensial database khusus (bukan `root`), aktifkan HTTPS, dan atur retensi/penghapusan data pemeriksaan. Font Plus Jakarta Sans dimuat dari Google Fonts sehingga membutuhkan koneksi internet; bila aplikasi harus sepenuhnya offline, simpan berkas font secara lokal.

## Pengujian

```bash
php tests/diagnosis_test.php
```

Dokumen rancangan lengkap tersedia di `plan.md`.
