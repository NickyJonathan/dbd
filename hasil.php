<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/diagnosis.php';
startAppSession();
header('Cache-Control: no-store, private');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || $id !== ($_SESSION['latest_examination_id'] ?? null)) {
    flash('danger', 'Hasil tidak ditemukan. Silakan lakukan skrining terlebih dahulu.');
    redirect('skrining.php');
}

try {
    $statement = db()->prepare('SELECT p.*, py.nama AS nama_penyakit, py.deskripsi, py.saran FROM pemeriksaan p LEFT JOIN penyakit py ON py.id = p.penyakit_id WHERE p.id = ?');
    $statement->execute([$id]);
    $exam = $statement->fetch();
    if (!$exam) {
        throw new RuntimeException('Hasil tidak ditemukan.');
    }

    $results = json_decode($exam['detail_hasil'], true, 512, JSON_THROW_ON_ERROR);
    $answerStatement = db()->prepare('SELECT q.id, q.teks, q.is_red_flag, j.jawaban FROM jawaban j JOIN pertanyaan q ON q.id = j.pertanyaan_id WHERE j.pemeriksaan_id = ? ORDER BY q.id');
    $answerStatement->execute([$id]);
    $answerRows = $answerStatement->fetchAll();
    $yesQuestions = array_values(array_filter($answerRows, static fn(array $row): bool => (bool) $row['jawaban']));
    $redFlags = array_values(array_filter($yesQuestions, static fn(array $row): bool => (bool) $row['is_red_flag']));
    $questionText = array_column($answerRows, 'teks', 'id');
} catch (Throwable $error) {
    error_log($error->getMessage());
    flash('danger', 'Hasil tidak dapat dibuka. Silakan ulangi skrining.');
    redirect('skrining.php');
}

$primary = $results[0] ?? [];
$secondary = $results[1] ?? [];
$known = $exam['status'] === 'diketahui';
$pageTitle = 'Hasil Skrining';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head result-head">
    <div class="container narrow">
        <span class="eyebrow">Hasil skrining</span>
        <h1><?= $known ? 'Hasil kecocokan gejala' : 'Belum dapat ditentukan' ?></h1>
        <p><?= $exam['nama'] ? 'Hasil untuk ' . e($exam['nama']) . '. ' : '' ?>Diperiksa pada <?= e(date('d-m-Y H:i', strtotime($exam['created_at']))) ?>.</p>
    </div>
</section>

<section class="section result-section">
    <div class="container narrow">
        <?php if ($redFlags): ?>
            <div class="alert alert-emergency" role="alert">
                <span class="alert-icon" aria-hidden="true">!</span>
                <div><h2>Ditemukan tanda bahaya</h2><p>Segera cari pertolongan medis di puskesmas, klinik, atau rumah sakit. Jangan menunggu hasil skrining ini.</p></div>
            </div>
        <?php endif; ?>

        <?php if ($known): ?>
            <article class="result-card primary-result">
                <span class="result-label">Kemungkinan utama</span>
                <div class="result-title-row"><h2><?= e($exam['nama_penyakit']) ?></h2><strong><?= number_format((float) $exam['persentase'], 0) ?>%</strong></div>
                <div class="meter"><span style="width: <?= min(100, (float) $exam['persentase']) ?>%"></span></div>
                <p class="match-label"><?= e(matchCategory((float) $exam['persentase'])) ?></p>
                <p><?= e($exam['deskripsi']) ?></p>
            </article>
        <?php else: ?>
            <article class="result-card unknown-result">
                <span class="result-icon" aria-hidden="true">?</span>
                <h2>Gejala belum cukup spesifik</h2>
                <p>Jawaban Anda belum cukup kuat atau cocok dengan beberapa penyakit. Hasil ini tidak dapat menentukan satu kemungkinan utama.</p>
            </article>
        <?php endif; ?>

        <article class="result-card">
            <h2>Perbandingan kecocokan</h2>
            <p>Persentase menunjukkan kecocokan terhadap aturan aplikasi, bukan peluang atau kepastian penyakit.</p>
            <div class="score-list">
                <?php foreach ($results as $result): ?>
                    <div class="score-item">
                        <div><span><?= e($result['nama']) ?></span><strong><?= number_format((float) $result['percentage'], 0) ?>%</strong></div>
                        <div class="meter meter-small"><span style="width: <?= min(100, (float) $result['percentage']) ?>%"></span></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <?php if ($known): ?>
            <article class="result-card advice-card">
                <span class="result-label">Tindak lanjut</span>
                <h2>Apa yang sebaiknya dilakukan?</h2>
                <p><?= e($exam['saran']) ?></p>
                <p>Jangan menentukan atau menghentikan obat berdasarkan hasil aplikasi ini.</p>
            </article>
        <?php else: ?>
            <article class="result-card advice-card">
                <span class="result-label">Tindak lanjut</span>
                <h2>Lakukan pemeriksaan lebih lanjut</h2>
                <p>Datangi puskesmas, klinik, atau rumah sakit agar penyebab demam dapat dinilai melalui pemeriksaan langsung dan laboratorium.</p>
            </article>
        <?php endif; ?>

        <details class="result-card symptom-details">
            <summary>Gejala yang dijawab Ya (<?= count($yesQuestions) ?>)</summary>
            <?php if ($yesQuestions): ?><ul><?php foreach ($yesQuestions as $row): ?><li><?= e($row['teks']) ?></li><?php endforeach; ?></ul><?php else: ?><p>Tidak ada gejala yang dijawab Ya.</p><?php endif; ?>
        </details>

        <div class="result-actions">
            <a class="button button-primary" href="skrining.php">Ulangi skrining</a>
            <a class="button button-secondary" href="index.php">Kembali ke beranda</a>
        </div>
        <p class="result-disclaimer">Hasil ini bukan diagnosis medis dan tidak menggantikan konsultasi tenaga kesehatan.</p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
