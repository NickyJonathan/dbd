# Rencana Aplikasi Skrining Penyakit Demam

## 1. Ringkasan Proyek

Aplikasi ini adalah sistem skrining awal berbasis web untuk membandingkan gejala pengguna dengan lima penyakit:

1. Demam Berdarah Dengue (DBD/dengue)
2. Malaria
3. Chikungunya
4. Demam tifoid (tipes)
5. Demam kuning

Aplikasi dibuat dengan PHP native dan MySQL/MariaDB. Pengguna menjawab 25 pertanyaan dengan pilihan **Ya** atau **Tidak**, kemudian sistem menghitung tingkat kecocokan setiap penyakit dan menampilkan saran tindak lanjut.

> **Batasan:** aplikasi ini merupakan alat skrining edukatif, bukan alat diagnosis medis. Diagnosis harus dilakukan tenaga kesehatan dan, bila diperlukan, dikonfirmasi melalui pemeriksaan laboratorium.

### Koreksi istilah

Tipes bukan penyakit yang disebabkan atau ditularkan nyamuk. Tipes disebabkan bakteri *Salmonella Typhi* dan umumnya menular melalui makanan atau air yang terkontaminasi. Tipes tetap disertakan sebagai diagnosis pembanding karena gejalanya dapat menyerupai penyakit demam lainnya.

## 2. Tujuan

- Menyediakan skrining awal yang mudah digunakan.
- Membandingkan gejala pengguna dengan lima penyakit yang ditentukan.
- Memberikan hasil berupa kemungkinan, bukan kepastian diagnosis.
- Mengenali jawaban yang mengarah pada tanda bahaya.
- Memberikan saran pemeriksaan lebih lanjut jika hasil tidak diketahui atau tidak meyakinkan.
- Menjadi implementasi sederhana konsep sistem pakar berbasis aturan.

## 3. Ruang Lingkup MVP

### Termasuk dalam MVP

- Halaman beranda dan penjelasan singkat.
- Form identitas sederhana: nama/inisial, umur, dan jenis kelamin.
- Dua puluh lima pertanyaan dengan jawaban Ya/Tidak.
- Validasi semua pertanyaan wajib dijawab.
- Perhitungan skor berbobot untuk lima penyakit.
- Deteksi tanda bahaya.
- Hasil utama, hasil pembanding, persentase kecocokan, dan gejala yang cocok.
- Status hasil tidak diketahui/belum dapat ditentukan.
- Saran tindak lanjut sesuai hasil.
- Tombol untuk mengulangi skrining.
- Penyimpanan hasil pemeriksaan ke database.
- Tampilan responsif untuk komputer dan telepon genggam.

### Tidak termasuk dalam MVP

- Login pengguna.
- Halaman admin.
- Rekam medis lengkap.
- Resep atau rekomendasi obat.
- Integrasi rumah sakit, laboratorium, atau API eksternal.
- Machine learning.
- Klaim diagnosis pasti.

Fitur tersebut hanya ditambahkan jika kemudian diwajibkan oleh pengajar.

## 4. Pengguna Sasaran

- Masyarakat yang ingin melakukan skrining awal.
- Mahasiswa/dosen yang menilai penerapan PHP, database, dan logika berbasis aturan.

Bahasa antarmuka menggunakan Bahasa Indonesia yang singkat dan mudah dipahami.

## 5. Kebutuhan Fungsional

| ID | Kebutuhan |
|---|---|
| F-01 | Sistem menampilkan informasi dan batasan aplikasi. |
| F-02 | Pengguna dapat mengisi identitas sederhana. |
| F-03 | Sistem menampilkan tepat 25 pertanyaan. |
| F-04 | Setiap pertanyaan hanya dapat dijawab Ya atau Tidak. |
| F-05 | Sistem menolak pengiriman jika ada jawaban kosong. |
| F-06 | Sistem menghitung skor lima penyakit. |
| F-07 | Sistem menampilkan penyakit dengan skor tertinggi. |
| F-08 | Sistem menampilkan kemungkinan penyakit pembanding. |
| F-09 | Sistem menampilkan gejala yang cocok dengan hasil utama. |
| F-10 | Sistem menampilkan status belum dapat ditentukan jika bukti tidak cukup. |
| F-11 | Sistem menampilkan peringatan khusus jika terdapat tanda bahaya. |
| F-12 | Sistem menyimpan hasil dan jawaban pengguna. |
| F-13 | Pengguna dapat mengulang skrining dari awal. |

## 6. Kebutuhan Nonfungsional

- Berjalan pada PHP 8.1 atau lebih baru.
- Menggunakan MySQL/MariaDB dan PDO.
- Tidak membutuhkan framework PHP.
- Input divalidasi pada server.
- Query menggunakan prepared statement.
- Output pengguna diproses dengan `htmlspecialchars()` untuk mencegah XSS.
- Tidak menyimpan data sensitif yang tidak diperlukan.
- Halaman dapat digunakan pada lebar layar minimal 360 piksel.
- Hasil perhitungan untuk input yang sama harus selalu konsisten.

## 7. Alur Pengguna

```text
Beranda
   ↓
Baca persetujuan dan batasan
   ↓
Isi identitas sederhana
   ↓
Jawab 25 pertanyaan
   ↓
Validasi jawaban
   ↓
Periksa tanda bahaya
   ↓
Hitung skor kelima penyakit
   ↓
Tentukan hasil utama / belum dapat ditentukan
   ↓
Simpan dan tampilkan hasil serta saran
```

## 8. Daftar Pertanyaan

Pertanyaan menggunakan pilihan radio dengan label **Ya** dan **Tidak**. Kolom `true` dan `false` pada ketentuan tugas diterapkan sebagai pilihan jawaban di antarmuka, bukan dua kolom terpisah di database.

| ID | Pertanyaan | Tanda bahaya |
|---:|---|:---:|
| 1 | Apakah Anda mengalami demam tinggi secara mendadak? | Tidak |
| 2 | Apakah demam berlangsung lebih dari 3 hari? | Tidak |
| 3 | Apakah demam naik-turun atau disertai menggigil? | Tidak |
| 4 | Apakah Anda mengalami sakit kepala berat? | Tidak |
| 5 | Apakah terasa nyeri di belakang mata? | Tidak |
| 6 | Apakah Anda mengalami nyeri otot atau seluruh tubuh? | Tidak |
| 7 | Apakah Anda mengalami nyeri sendi yang berat? | Tidak |
| 8 | Apakah nyeri sendi tetap terasa setelah demam membaik? | Tidak |
| 9 | Apakah muncul ruam atau bercak merah pada kulit? | Tidak |
| 10 | Apakah Anda merasa sangat lelah atau lemas? | Tidak |
| 11 | Apakah Anda kehilangan nafsu makan? | Tidak |
| 12 | Apakah Anda mengalami mual? | Tidak |
| 13 | Apakah Anda mengalami muntah? | Tidak |
| 14 | Apakah muntah terjadi terus-menerus? | Ya |
| 15 | Apakah Anda mengalami nyeri perut? | Tidak |
| 16 | Apakah Anda mengalami diare? | Tidak |
| 17 | Apakah Anda mengalami sembelit? | Tidak |
| 18 | Apakah gusi atau hidung mengalami perdarahan? | Ya |
| 19 | Apakah terdapat darah pada muntah atau tinja? | Ya |
| 20 | Apakah kulit atau bagian putih mata terlihat kuning? | Ya |
| 21 | Apakah urine terlihat lebih gelap dari biasanya? | Tidak |
| 22 | Apakah Anda merasa sangat haus atau mengalami tanda dehidrasi? | Tidak |
| 23 | Apakah tangan atau kaki terasa dingin dan kulit tampak pucat? | Ya |
| 24 | Apakah Anda mengalami napas cepat atau sesak? | Ya |
| 25 | Apakah Anda merasa bingung, sangat mengantuk, hampir pingsan, atau sulit dibangunkan? | Ya |

Catatan: beberapa tanda bahaya dapat muncul pada lebih dari satu penyakit. Tanda tersebut digunakan untuk menentukan urgensi pertolongan, bukan untuk memastikan penyakit tertentu.

## 9. Matriks Bobot Awal

Bobot merupakan aturan internal MVP, bukan standar diagnosis klinis tervalidasi.

- `0` = tidak digunakan untuk penyakit tersebut
- `1` = gejala pendukung
- `2` = gejala cukup khas
- `3` = gejala kuat/penting

| ID | DBD | Malaria | Chikungunya | Tifoid | Demam kuning |
|---:|---:|---:|---:|---:|---:|
| 1 | 3 | 2 | 3 | 1 | 2 |
| 2 | 2 | 2 | 1 | 3 | 1 |
| 3 | 1 | 3 | 1 | 1 | 2 |
| 4 | 2 | 2 | 2 | 2 | 2 |
| 5 | 3 | 0 | 1 | 0 | 0 |
| 6 | 2 | 2 | 2 | 1 | 2 |
| 7 | 2 | 1 | 3 | 1 | 1 |
| 8 | 0 | 0 | 3 | 0 | 0 |
| 9 | 2 | 0 | 2 | 1 | 0 |
| 10 | 2 | 2 | 2 | 2 | 2 |
| 11 | 1 | 1 | 1 | 2 | 2 |
| 12 | 2 | 1 | 1 | 2 | 2 |
| 13 | 2 | 1 | 1 | 1 | 2 |
| 14 | 3 | 1 | 0 | 0 | 2 |
| 15 | 3 | 1 | 0 | 3 | 2 |
| 16 | 1 | 1 | 0 | 2 | 1 |
| 17 | 0 | 0 | 0 | 3 | 0 |
| 18 | 3 | 0 | 0 | 0 | 2 |
| 19 | 3 | 0 | 0 | 1 | 3 |
| 20 | 0 | 1 | 0 | 0 | 3 |
| 21 | 0 | 1 | 0 | 0 | 3 |
| 22 | 2 | 1 | 1 | 1 | 1 |
| 23 | 3 | 2 | 0 | 0 | 2 |
| 24 | 3 | 3 | 0 | 0 | 2 |
| 25 | 2 | 3 | 0 | 1 | 2 |

Matriks ini harus diperlakukan sebagai versi awal untuk keperluan tugas. Jika aplikasi akan dipakai di luar konteks pembelajaran, aturan wajib ditinjau dan divalidasi tenaga medis.

## 10. Algoritma Perhitungan

### 10.1 Skor penyakit

Untuk setiap penyakit:

```text
skor_diperoleh = jumlah bobot dari semua jawaban Ya
skor_maksimal  = jumlah seluruh bobot penyakit
persentase     = (skor_diperoleh / skor_maksimal) × 100
```

Jawaban Tidak bernilai nol dan tidak mengurangi skor.

### 10.2 Urutan hasil

1. Hitung persentase seluruh penyakit.
2. Urutkan dari persentase terbesar ke terkecil.
3. Ambil peringkat pertama sebagai kandidat utama.
4. Ambil peringkat kedua sebagai kandidat pembanding.

### 10.3 Aturan hasil belum dapat ditentukan

Sistem menampilkan **Belum dapat ditentukan** apabila salah satu kondisi berikut terpenuhi:

- Persentase tertinggi kurang dari 40%.
- Jumlah jawaban Ya kurang dari 3.
- Selisih peringkat pertama dan kedua kurang dari 10 poin persentase.

Ambang ini adalah keputusan desain MVP dan harus dituliskan sebagai keterbatasan sistem.

### 10.4 Aturan tingkat kecocokan

| Persentase | Label |
|---:|---|
| 70–100% | Kecocokan tinggi |
| 50–69% | Kecocokan sedang |
| 40–49% | Kecocokan rendah |
| Di bawah 40% | Belum dapat ditentukan |

Kata yang digunakan adalah **kecocokan**, bukan **tingkat kepastian**.

### 10.5 Aturan tanda bahaya

Jika satu atau lebih pertanyaan bertanda bahaya dijawab Ya, tampilkan peringatan di atas hasil:

> Ditemukan tanda bahaya. Segera cari pertolongan medis di puskesmas, klinik, atau rumah sakit. Jangan menunggu hasil skrining ini.

Peringatan tidak menghapus hasil perhitungan, tetapi harus tampil lebih menonjol daripada nama penyakit dan persentasenya.

## 11. Copywriting Antarmuka

### Beranda

**Judul:** Skrining Awal Penyakit Demam

**Deskripsi:** Jawab 25 pertanyaan untuk mengetahui kecocokan gejala dengan lima penyakit demam.

**Peringatan:** Hasil bukan diagnosis medis dan tidak menggantikan pemeriksaan tenaga kesehatan.

**Tombol:** Mulai Skrining

### Form pertanyaan

**Petunjuk:** Jawab semua pertanyaan sesuai kondisi yang Anda alami saat ini.

Pilihan jawaban:

- Ya
- Tidak

**Tombol:** Lihat Hasil

### Hasil yang dapat ditentukan

```text
Kemungkinan utama: [Nama penyakit]
Tingkat kecocokan: [Persentase]%
Kategori: [Tinggi/Sedang/Rendah]

Gejala Anda paling banyak cocok dengan [nama penyakit].
Hasil ini bukan diagnosis. Lakukan pemeriksaan tenaga kesehatan untuk memastikannya.
```

### Hasil tidak diketahui

```text
Hasil belum dapat ditentukan.

Gejala Anda belum cukup spesifik atau cocok dengan beberapa penyakit.
Lakukan pemeriksaan lebih lanjut di puskesmas, klinik, atau rumah sakit.
```

### Tombol hasil

- Ulangi Skrining
- Kembali ke Beranda

## 12. Struktur Database

### Tabel `penyakit`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | TINYINT UNSIGNED, PK | ID penyakit |
| nama | VARCHAR(50) | Nama penyakit |
| deskripsi | TEXT | Penjelasan singkat |
| saran | TEXT | Saran tindak lanjut |

### Tabel `pertanyaan`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | TINYINT UNSIGNED, PK | Nomor 1–25 |
| teks | VARCHAR(255) | Isi pertanyaan |
| is_red_flag | BOOLEAN | Penanda tanda bahaya |

### Tabel `aturan`

| Kolom | Tipe | Keterangan |
|---|---|---|
| penyakit_id | TINYINT UNSIGNED, FK | Relasi penyakit |
| pertanyaan_id | TINYINT UNSIGNED, FK | Relasi pertanyaan |
| bobot | TINYINT UNSIGNED | Nilai 0–3 |

Gunakan gabungan `penyakit_id` dan `pertanyaan_id` sebagai primary key agar satu pasangan aturan tidak tersimpan dua kali.

### Tabel `pemeriksaan`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED, PK, AI | ID pemeriksaan |
| nama | VARCHAR(100), NULL | Nama/inisial pengguna |
| umur | TINYINT UNSIGNED, NULL | Umur pengguna |
| jenis_kelamin | ENUM('L','P'), NULL | Jenis kelamin |
| penyakit_id | TINYINT UNSIGNED, NULL | Hasil utama |
| persentase | DECIMAL(5,2), NULL | Persentase tertinggi |
| status | VARCHAR(30) | diketahui/tidak diketahui |
| ada_tanda_bahaya | BOOLEAN | Status tanda bahaya |
| created_at | DATETIME | Waktu pemeriksaan |

### Tabel `jawaban`

| Kolom | Tipe | Keterangan |
|---|---|---|
| pemeriksaan_id | BIGINT UNSIGNED, FK | Relasi pemeriksaan |
| pertanyaan_id | TINYINT UNSIGNED, FK | Relasi pertanyaan |
| jawaban | BOOLEAN | 1 = Ya, 0 = Tidak |

Gabungan `pemeriksaan_id` dan `pertanyaan_id` menjadi primary key.

## 13. Struktur Halaman dan File

Struktur minimal yang direncanakan:

```text
dbd/
├── assets/
│   └── style.css
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── database.sql
├── index.php
├── skrining.php
├── proses.php
├── hasil.php
└── plan.md
```

Tanggung jawab file:

- `index.php`: beranda dan batasan aplikasi.
- `skrining.php`: identitas dan 25 pertanyaan.
- `proses.php`: validasi, perhitungan, dan penyimpanan hasil.
- `hasil.php`: tampilan hasil berdasarkan ID pemeriksaan.
- `database.sql`: tabel dan data awal.
- `config/database.php`: koneksi PDO.
- `includes/*`: bagian HTML yang digunakan bersama.
- `assets/style.css`: seluruh gaya tampilan.

## 14. Validasi dan Keamanan

- Semua 25 ID pertanyaan harus tersedia di database.
- Server hanya menerima nilai jawaban `0` atau `1`.
- Jangan mempercayai daftar pertanyaan atau bobot yang dikirim dari browser.
- Umur, jika diisi, harus berupa angka 1–120.
- Panjang nama maksimal 100 karakter.
- Gunakan prepared statement untuk semua operasi database.
- Gunakan session atau ID hasil acak/tervalidasi agar halaman hasil tidak menerima data skor dari URL.
- Jangan menampilkan error database mentah kepada pengguna.
- Tidak memberikan diagnosis pasti, obat, atau dosis obat.

## 15. Skenario Pengujian

| ID | Skenario | Hasil yang diharapkan |
|---|---|---|
| T-01 | Ada pertanyaan belum dijawab | Form ditolak dan pesan validasi tampil. |
| T-02 | Semua jawaban Tidak | Hasil belum dapat ditentukan. |
| T-03 | Hanya 1–2 jawaban Ya | Hasil belum dapat ditentukan. |
| T-04 | Gejala dominan DBD | DBD berada pada peringkat pertama. |
| T-05 | Gejala dominan malaria | Malaria berada pada peringkat pertama. |
| T-06 | Demam dan nyeri sendi berat/menetap | Chikungunya berada pada peringkat pertama. |
| T-07 | Demam lama, nyeri perut, sembelit/diare | Tifoid berada pada peringkat pertama. |
| T-08 | Demam, kuning, urine gelap, perdarahan | Demam kuning berada pada peringkat pertama dan peringatan tampil. |
| T-09 | Dua skor tertinggi berselisih kurang dari 10% | Hasil belum dapat ditentukan. |
| T-10 | Satu tanda bahaya dijawab Ya | Peringatan pertolongan medis tampil. |
| T-11 | Nilai jawaban selain 0/1 dikirim manual | Permintaan ditolak. |
| T-12 | Nama berisi tag HTML/script | Ditampilkan sebagai teks, bukan dijalankan. |
| T-13 | Halaman dibuka dari telepon genggam | Tata letak tetap terbaca dan dapat digunakan. |

## 16. Kriteria Penerimaan MVP

MVP dianggap selesai jika:

- Tepat 25 pertanyaan muncul dari database.
- Seluruh pertanyaan dapat dijawab Ya/Tidak.
- Jawaban kosong tidak dapat diproses.
- Kelima skor dihitung dari data aturan di database.
- Hasil utama dan persentasenya tampil dengan benar.
- Hasil ambigu/rendah menghasilkan status belum dapat ditentukan.
- Tanda bahaya menghasilkan peringatan yang menonjol.
- Jawaban dan ringkasan hasil tersimpan di database.
- Seluruh skenario pengujian utama lulus.
- Aplikasi tidak menyebut hasil sebagai diagnosis pasti.

## 17. Tahapan Pengerjaan

### Tahap 1 — Fondasi

- Membuat struktur folder.
- Membuat database dan data awal.
- Membuat koneksi PDO.

### Tahap 2 — Antarmuka

- Membuat beranda.
- Membuat form identitas dan 25 pertanyaan.
- Membuat validasi dasar pada browser dan server.

### Tahap 3 — Mesin aturan

- Membaca bobot dari database.
- Menghitung skor dan persentase.
- Menentukan hasil utama, pembanding, hasil ambigu, dan tanda bahaya.

### Tahap 4 — Hasil

- Menyimpan pemeriksaan dan jawaban.
- Menampilkan hasil, gejala cocok, peringatan, dan saran.

### Tahap 5 — Verifikasi

- Menjalankan seluruh skenario pengujian.
- Memeriksa keamanan input dan output.
- Memeriksa tampilan desktop dan mobile.
- Menyesuaikan copywriting akhir.

## 18. Risiko dan Keterbatasan

- Gejala antarpenyakit banyak yang tumpang tindih.
- Bobot belum melalui validasi klinis.
- Jawaban pengguna bersifat subjektif.
- Tidak ada data pemeriksaan fisik atau laboratorium.
- Demam kuning sangat bergantung pada riwayat perjalanan/paparan, tetapi ketentuan saat ini membatasi pertanyaan pada gejala.
- Kondisi lain di luar lima penyakit tidak dinilai.
- Persentase adalah tingkat kecocokan aturan, bukan probabilitas medis.

Karena itu, hasil harus selalu disertai saran pemeriksaan tenaga kesehatan.

## 19. Pengembangan Setelah MVP

Hanya jika diperlukan:

- Halaman admin untuk mengelola pertanyaan dan bobot.
- Riwayat pemeriksaan dengan pencarian.
- Ekspor hasil ke PDF.
- Pertanyaan riwayat perjalanan, lokasi, durasi gejala, dan paparan makanan/air.
- Peninjauan aturan bersama tenaga medis.
- Penggunaan metode certainty factor jika diwajibkan materi perkuliahan.

## 20. Referensi Medis

- [WHO — Dengue and severe dengue](https://www.who.int/news-room/fact-sheets/detail/dengue-and-severe-dengue)
- [Kementerian Kesehatan RI — Demam Berdarah Dengue](https://ayosehat.kemkes.go.id/topik/demam-berdarah-dengue)
- [WHO — Malaria](https://www.who.int/news-room/questions-and-answers/item/malaria)
- [WHO — Diagnostic testing for malaria](https://www.who.int/teams/global-malaria-programme/case-management/diagnosis)
- [WHO — Chikungunya](https://www.who.int/news-room/questions-and-answers/item/chikungunya)
- [WHO — Typhoid](https://www.who.int/news-room/fact-sheets/detail/typhoid)
- [WHO — Yellow fever](https://www.who.int/news-room/fact-sheets/detail/yellow-fever)

Referensi digunakan untuk menyusun gejala umum, tanda bahaya, dan batasan diagnosis. Matriks bobot dan ambang persentase merupakan rancangan sistem untuk tugas, bukan pedoman diagnosis WHO.
