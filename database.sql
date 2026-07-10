CREATE DATABASE IF NOT EXISTS skrining_demam
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skrining_demam;

DROP TABLE IF EXISTS jawaban;
DROP TABLE IF EXISTS pemeriksaan;
DROP TABLE IF EXISTS aturan;
DROP TABLE IF EXISTS pertanyaan;
DROP TABLE IF EXISTS penyakit;

CREATE TABLE penyakit (
    id TINYINT UNSIGNED PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    deskripsi TEXT NOT NULL,
    saran TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pertanyaan (
    id TINYINT UNSIGNED PRIMARY KEY,
    teks VARCHAR(255) NOT NULL,
    is_red_flag BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB;

CREATE TABLE aturan (
    penyakit_id TINYINT UNSIGNED NOT NULL,
    pertanyaan_id TINYINT UNSIGNED NOT NULL,
    bobot TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (penyakit_id, pertanyaan_id),
    CONSTRAINT fk_aturan_penyakit FOREIGN KEY (penyakit_id) REFERENCES penyakit(id),
    CONSTRAINT fk_aturan_pertanyaan FOREIGN KEY (pertanyaan_id) REFERENCES pertanyaan(id),
    CONSTRAINT chk_bobot CHECK (bobot BETWEEN 1 AND 3)
) ENGINE=InnoDB;

CREATE TABLE pemeriksaan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NULL,
    umur TINYINT UNSIGNED NULL,
    jenis_kelamin ENUM('L', 'P') NULL,
    penyakit_id TINYINT UNSIGNED NULL,
    persentase DECIMAL(5,2) NULL,
    status ENUM('diketahui', 'tidak_diketahui') NOT NULL,
    ada_tanda_bahaya BOOLEAN NOT NULL DEFAULT FALSE,
    detail_hasil JSON NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_hasil_penyakit FOREIGN KEY (penyakit_id) REFERENCES penyakit(id)
) ENGINE=InnoDB;

CREATE TABLE jawaban (
    pemeriksaan_id BIGINT UNSIGNED NOT NULL,
    pertanyaan_id TINYINT UNSIGNED NOT NULL,
    jawaban BOOLEAN NOT NULL,
    PRIMARY KEY (pemeriksaan_id, pertanyaan_id),
    CONSTRAINT fk_jawaban_pemeriksaan FOREIGN KEY (pemeriksaan_id) REFERENCES pemeriksaan(id) ON DELETE CASCADE,
    CONSTRAINT fk_jawaban_pertanyaan FOREIGN KEY (pertanyaan_id) REFERENCES pertanyaan(id)
) ENGINE=InnoDB;

INSERT INTO penyakit (id, nama, deskripsi, saran) VALUES
(1, 'Demam Berdarah Dengue (DBD)', 'Infeksi virus dengue yang ditularkan terutama melalui gigitan nyamuk Aedes.', 'Periksakan diri ke fasilitas kesehatan untuk evaluasi dan pemeriksaan darah, terutama bila demam berlangsung 3 hari atau muncul tanda perdarahan.'),
(2, 'Malaria', 'Infeksi parasit Plasmodium yang ditularkan melalui gigitan nyamuk Anopheles.', 'Lakukan pemeriksaan malaria dengan mikroskop atau rapid diagnostic test (RDT) di fasilitas kesehatan.'),
(3, 'Chikungunya', 'Infeksi virus chikungunya yang sering menimbulkan demam mendadak dan nyeri sendi berat.', 'Periksakan diri ke tenaga kesehatan. Hindari mengonsumsi aspirin atau ibuprofen sebelum dengue disingkirkan oleh tenaga kesehatan.'),
(4, 'Demam Tifoid (Tipes)', 'Infeksi bakteri Salmonella Typhi yang umumnya menular melalui makanan atau air terkontaminasi.', 'Periksakan diri ke tenaga kesehatan untuk evaluasi dan pemeriksaan laboratorium. Jangan menggunakan antibiotik tanpa resep.'),
(5, 'Demam Kuning', 'Infeksi virus akibat gigitan nyamuk yang terutama berisiko di wilayah tertentu di Afrika dan Amerika Latin.', 'Segera periksakan diri, terutama jika terdapat kulit atau mata kuning dan riwayat perjalanan ke wilayah berisiko. Konfirmasi memerlukan pemeriksaan laboratorium.');

INSERT INTO pertanyaan (id, teks, is_red_flag) VALUES
(1, 'Apakah Anda mengalami demam tinggi secara mendadak?', 0),
(2, 'Apakah demam berlangsung lebih dari 3 hari?', 0),
(3, 'Apakah demam naik-turun atau disertai menggigil?', 0),
(4, 'Apakah Anda mengalami sakit kepala berat?', 0),
(5, 'Apakah terasa nyeri di belakang mata?', 0),
(6, 'Apakah Anda mengalami nyeri otot atau seluruh tubuh?', 0),
(7, 'Apakah Anda mengalami nyeri sendi yang berat?', 0),
(8, 'Apakah nyeri sendi tetap terasa setelah demam membaik?', 0),
(9, 'Apakah muncul ruam atau bercak merah pada kulit?', 0),
(10, 'Apakah Anda merasa sangat lelah atau lemas?', 0),
(11, 'Apakah Anda kehilangan nafsu makan?', 0),
(12, 'Apakah Anda mengalami mual?', 0),
(13, 'Apakah Anda mengalami muntah?', 0),
(14, 'Apakah muntah terjadi terus-menerus?', 1),
(15, 'Apakah Anda mengalami nyeri perut?', 0),
(16, 'Apakah Anda mengalami diare?', 0),
(17, 'Apakah Anda mengalami sembelit?', 0),
(18, 'Apakah gusi atau hidung mengalami perdarahan?', 1),
(19, 'Apakah terdapat darah pada muntah atau tinja?', 1),
(20, 'Apakah kulit atau bagian putih mata terlihat kuning?', 1),
(21, 'Apakah urine terlihat lebih gelap dari biasanya?', 0),
(22, 'Apakah Anda merasa sangat haus atau mengalami tanda dehidrasi?', 0),
(23, 'Apakah tangan atau kaki terasa dingin dan kulit tampak pucat?', 1),
(24, 'Apakah Anda mengalami napas cepat atau sesak?', 1),
(25, 'Apakah Anda merasa bingung, sangat mengantuk, hampir pingsan, atau sulit dibangunkan?', 1);

-- Hanya bobot di atas nol yang disimpan.
INSERT INTO aturan (penyakit_id, pertanyaan_id, bobot) VALUES
(1,1,3),(1,2,2),(1,3,1),(1,4,2),(1,5,3),(1,6,2),(1,7,2),(1,9,2),(1,10,2),(1,11,1),(1,12,2),(1,13,2),(1,14,3),(1,15,3),(1,16,1),(1,18,3),(1,19,3),(1,22,2),(1,23,3),(1,24,3),(1,25,2),
(2,1,2),(2,2,2),(2,3,3),(2,4,2),(2,6,2),(2,7,1),(2,10,2),(2,11,1),(2,12,1),(2,13,1),(2,14,1),(2,15,1),(2,16,1),(2,20,1),(2,21,1),(2,22,1),(2,23,2),(2,24,3),(2,25,3),
(3,1,3),(3,2,1),(3,3,1),(3,4,2),(3,5,1),(3,6,2),(3,7,3),(3,8,3),(3,9,2),(3,10,2),(3,11,1),(3,12,1),(3,13,1),(3,22,1),
(4,1,1),(4,2,3),(4,3,1),(4,4,2),(4,6,1),(4,7,1),(4,9,1),(4,10,2),(4,11,2),(4,12,2),(4,13,1),(4,15,3),(4,16,2),(4,17,3),(4,19,1),(4,22,1),(4,25,1),
(5,1,2),(5,2,1),(5,3,2),(5,4,2),(5,6,2),(5,7,1),(5,10,2),(5,11,2),(5,12,2),(5,13,2),(5,14,2),(5,15,2),(5,16,1),(5,18,2),(5,19,3),(5,20,3),(5,21,3),(5,22,1),(5,23,2),(5,24,2),(5,25,2);
