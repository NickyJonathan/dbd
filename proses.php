<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/diagnosis.php';
startAppSession();
header('Cache-Control: no-store, private');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('skrining.php');
}

$rawAnswers = $_POST['jawaban'] ?? [];
$_SESSION['old'] = [
    'nama' => trim((string) ($_POST['nama'] ?? '')),
    'umur' => trim((string) ($_POST['umur'] ?? '')),
    'jenis_kelamin' => (string) ($_POST['jenis_kelamin'] ?? ''),
    'jawaban' => is_array($rawAnswers) ? $rawAnswers : [],
];

if (!validCsrf($_POST['csrf_token'] ?? null)) {
    flash('danger', 'Sesi formulir tidak valid. Silakan coba kembali.');
    redirect('skrining.php');
}

if (($_POST['persetujuan'] ?? '') !== '1') {
    flash('danger', 'Persetujuan harus dicentang sebelum melanjutkan.');
    redirect('skrining.php');
}

$name = trim((string) ($_POST['nama'] ?? ''));
$ageInput = trim((string) ($_POST['umur'] ?? ''));
$gender = (string) ($_POST['jenis_kelamin'] ?? '');

if (mb_strlen($name) > 100 || ($ageInput !== '' && filter_var($ageInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) || !in_array($gender, ['', 'L', 'P'], true)) {
    flash('danger', 'Informasi pengguna tidak valid. Periksa nama, umur, dan jenis kelamin.');
    redirect('skrining.php');
}

try {
    $pdo = db();
    $questions = $pdo->query('SELECT id, teks, is_red_flag FROM pertanyaan ORDER BY id')->fetchAll();
    if (count($questions) !== 25 || !is_array($rawAnswers)) {
        throw new InvalidArgumentException('Data pertanyaan tidak lengkap.');
    }

    $questionIds = array_map(static fn(array $q): int => (int) $q['id'], $questions);
    $answers = [];
    foreach ($questionIds as $id) {
        $value = $rawAnswers[$id] ?? null;
        if (!in_array($value, ['0', '1'], true)) {
            flash('danger', 'Semua pertanyaan wajib dijawab dengan Ya atau Tidak.');
            redirect('skrining.php');
        }
        $answers[$id] = (int) $value;
    }

    if (count($rawAnswers) !== 25 || array_diff(array_map('intval', array_keys($rawAnswers)), $questionIds)) {
        throw new InvalidArgumentException('Jawaban mengandung pertanyaan yang tidak valid.');
    }

    $diseases = $pdo->query('SELECT id, nama FROM penyakit ORDER BY id')->fetchAll();
    $ruleRows = $pdo->query('SELECT penyakit_id, pertanyaan_id, bobot FROM aturan')->fetchAll();
    $weights = [];
    foreach ($ruleRows as $rule) {
        $weights[(int) $rule['penyakit_id']][(int) $rule['pertanyaan_id']] = (int) $rule['bobot'];
    }
    $redFlagIds = array_map(
        static fn(array $q): int => (int) $q['id'],
        array_filter($questions, static fn(array $q): bool => (bool) $q['is_red_flag'])
    );

    $diagnosis = calculateDiagnosis($answers, $diseases, $weights, $redFlagIds);
    $primary = $diagnosis['results'][0] ?? null;
    $diseaseId = $diagnosis['status'] === 'diketahui' ? $primary['id'] : null;
    $percentage = $primary['percentage'] ?? null;

    $pdo->beginTransaction();
    $statement = $pdo->prepare('INSERT INTO pemeriksaan (nama, umur, jenis_kelamin, penyakit_id, persentase, status, ada_tanda_bahaya, detail_hasil) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $statement->execute([
        $name !== '' ? $name : null,
        $ageInput !== '' ? (int) $ageInput : null,
        $gender !== '' ? $gender : null,
        $diseaseId,
        $percentage,
        $diagnosis['status'],
        count($diagnosis['red_flags']) > 0 ? 1 : 0,
        json_encode($diagnosis['results'], JSON_THROW_ON_ERROR),
    ]);
    $examinationId = (int) $pdo->lastInsertId();

    $answerStatement = $pdo->prepare('INSERT INTO jawaban (pemeriksaan_id, pertanyaan_id, jawaban) VALUES (?, ?, ?)');
    foreach ($answers as $questionId => $answer) {
        $answerStatement->execute([$examinationId, $questionId, $answer]);
    }
    $pdo->commit();

    session_regenerate_id(true);
    unset($_SESSION['old']);
    $_SESSION['latest_examination_id'] = $examinationId;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    redirect('hasil.php?id=' . $examinationId);
} catch (InvalidArgumentException $error) {
    flash('danger', $error->getMessage());
    redirect('skrining.php');
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($error->getMessage());
    flash('danger', 'Hasil belum dapat diproses. Periksa koneksi database lalu coba kembali.');
    redirect('skrining.php');
}
