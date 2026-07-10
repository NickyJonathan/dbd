<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
startAppSession();

$pageTitle = 'Skrining Awal Penyakit Demam';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Sistem pakar berbasis aturan</span>
            <h1>Kenali kecocokan gejala penyakit demam</h1>
            <p class="lead">Jawab 25 pertanyaan untuk membandingkan gejala DBD, malaria, chikungunya, tifoid, dan demam kuning.</p>
            <div class="actions">
                <a class="button button-primary" href="skrining.php">Mulai skrining</a>
                <a class="button button-secondary" href="#cara-kerja">Cara kerja</a>
            </div>
            <p class="privacy-note">Tidak perlu membuat akun. Isi nama atau inisial bila diperlukan.</p>
        </div>
        <aside class="hero-card" aria-label="Peringatan penting">
            <span class="icon-circle" aria-hidden="true">!</span>
            <h2>Bukan diagnosis medis</h2>
            <p>Hasil menunjukkan tingkat kecocokan gejala. Pemeriksaan tenaga kesehatan dan laboratorium tetap diperlukan.</p>
        </aside>
    </div>
</section>

<section class="section" id="cara-kerja">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Cara kerja</span>
            <h2>Tiga langkah sederhana</h2>
        </div>
        <div class="steps">
            <article class="step-card"><span>1</span><h3>Jawab pertanyaan</h3><p>Pilih Ya atau Tidak sesuai kondisi yang sedang dialami.</p></article>
            <article class="step-card"><span>2</span><h3>Sistem membandingkan</h3><p>Jawaban dihitung menggunakan aturan dan bobot setiap penyakit.</p></article>
            <article class="step-card"><span>3</span><h3>Baca tindak lanjut</h3><p>Lihat kecocokan gejala, peringatan, dan saran pemeriksaan.</p></article>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container info-grid">
        <div>
            <span class="eyebrow">Penyakit yang dibandingkan</span>
            <h2>Lima penyebab demam</h2>
            <p>Gejalanya dapat saling menyerupai. Karena itu, hasil aplikasi tidak dapat digunakan untuk menentukan pengobatan.</p>
        </div>
        <div class="disease-list">
            <span>DBD</span><span>Malaria</span><span>Chikungunya</span><span>Tifoid</span><span>Demam Kuning</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container callout danger-lite">
        <div><strong>Segera cari pertolongan medis</strong><p>Jika mengalami perdarahan, muntah terus-menerus, sesak, pingsan, kebingungan, atau kulit dan mata menguning.</p></div>
        <a class="button button-danger" href="skrining.php">Periksa gejala</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
