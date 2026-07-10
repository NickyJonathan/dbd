<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
startAppSession();
header('Cache-Control: no-store, private');

try {
    $questions = db()->query('SELECT id, teks, is_red_flag FROM pertanyaan ORDER BY id')->fetchAll();
    if (count($questions) !== 25) {
        throw new RuntimeException('Data pertanyaan belum lengkap.');
    }
} catch (Throwable $error) {
    http_response_code(500);
    $pageTitle = 'Aplikasi belum siap';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section"><div class="container narrow"><div class="alert alert-danger"><h1>Aplikasi belum terhubung ke database</h1><p>Impor <code>database.sql</code>, lalu periksa konfigurasi database sebelum memulai skrining.</p></div></div></section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$flash = takeFlash();
$pageTitle = 'Form Skrining';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container narrow">
        <a class="back-link" href="index.php">← Kembali ke beranda</a>
        <span class="eyebrow">25 pertanyaan</span>
        <h1>Skrining gejala</h1>
        <p>Jawab semua pertanyaan sesuai kondisi yang sedang Anda alami.</p>
    </div>
</section>

<section class="section section-form">
    <div class="container narrow">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <form action="proses.php" method="post" class="screening-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <fieldset class="form-card identity-card">
                <legend>Informasi pengguna <small>(opsional)</small></legend>
                <p>Data digunakan hanya untuk melengkapi hasil skrining.</p>
                <div class="form-grid">
                    <label>Nama atau inisial
                        <input type="text" name="nama" maxlength="100" autocomplete="name" value="<?= e($old['nama'] ?? '') ?>" placeholder="Contoh: Budi">
                    </label>
                    <label>Umur
                        <input type="number" name="umur" min="1" max="120" inputmode="numeric" value="<?= e($old['umur'] ?? '') ?>" placeholder="Contoh: 21">
                    </label>
                    <label>Jenis kelamin
                        <select name="jenis_kelamin">
                            <option value="">Pilih</option>
                            <option value="L" <?= ($old['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= ($old['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </label>
                </div>
            </fieldset>

            <div class="question-intro">
                <div><strong>Pertanyaan gejala</strong><p>Seluruh pertanyaan wajib dijawab.</p></div>
                <span>Ya / Tidak</span>
            </div>

            <?php foreach ($questions as $index => $question):
                $answer = $old['jawaban'][$question['id']] ?? null;
            ?>
                <fieldset class="form-card question-card">
                    <legend><span><?= $index + 1 ?></span><?= e($question['teks']) ?></legend>
                    <?php if ((int) $question['is_red_flag'] === 1): ?><small class="warning-label">Tanda yang perlu diperhatikan</small><?php endif; ?>
                    <div class="choice-row">
                        <label class="choice"><input type="radio" name="jawaban[<?= (int) $question['id'] ?>]" value="1" required <?= $answer === '1' ? 'checked' : '' ?>><span>Ya</span></label>
                        <label class="choice"><input type="radio" name="jawaban[<?= (int) $question['id'] ?>]" value="0" required <?= $answer === '0' ? 'checked' : '' ?>><span>Tidak</span></label>
                    </div>
                </fieldset>
            <?php endforeach; ?>

            <div class="consent-box">
                <label><input type="checkbox" name="persetujuan" value="1" required><span>Saya memahami bahwa hasil aplikasi ini adalah skrining awal dan bukan diagnosis medis.</span></label>
            </div>
            <button class="button button-primary button-wide" type="submit">Hitung hasil skrining</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
