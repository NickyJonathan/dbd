<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/diagnosis.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('GAGAL: ' . $message);
    }
    echo "LULUS: {$message}\n";
}

$diseases = [
    ['id' => 1, 'nama' => 'A'],
    ['id' => 2, 'nama' => 'B'],
];
$weights = [
    1 => [1 => 3, 2 => 2, 3 => 1, 4 => 1],
    2 => [1 => 1, 2 => 1, 3 => 3, 4 => 3],
];

$clear = calculateDiagnosis([1 => 1, 2 => 1, 3 => 0, 4 => 1], $diseases, $weights, [4]);
check($clear['status'] === 'diketahui', 'hasil dominan dapat ditentukan');
check($clear['results'][0]['id'] === 1, 'penyakit dengan persentase tertinggi menjadi hasil utama');
check($clear['red_flags'] === [4], 'tanda bahaya terdeteksi');

$tooFew = calculateDiagnosis([1 => 1, 2 => 1, 3 => 0, 4 => 0], $diseases, $weights, [4]);
check($tooFew['status'] === 'tidak_diketahui', 'kurang dari tiga jawaban Ya menghasilkan status tidak diketahui');

$tie = calculateDiagnosis([1 => 1, 2 => 0, 3 => 1, 4 => 1], $diseases, [
    1 => [1 => 1, 2 => 1, 3 => 1, 4 => 1],
    2 => [1 => 1, 2 => 1, 3 => 1, 4 => 1],
], []);
check($tie['status'] === 'tidak_diketahui', 'selisih kurang dari 10 persen menghasilkan status tidak diketahui');
check(matchCategory(70) === 'Kecocokan tinggi', 'kategori tinggi benar');
check(matchCategory(50) === 'Kecocokan sedang', 'kategori sedang benar');
check(matchCategory(40) === 'Kecocokan rendah', 'kategori rendah benar');
check(matchCategory(39.99) === 'Belum dapat ditentukan', 'kategori di bawah ambang benar');

$sql = file_get_contents(__DIR__ . '/../database.sql');
preg_match("/INSERT INTO pertanyaan .*?VALUES\n(.*?);/s", $sql, $questionBlock);
preg_match_all('/^\(\d+, /m', $questionBlock[1] ?? '', $questionRows);
check(count($questionRows[0]) === 25, 'database berisi tepat 25 pertanyaan');

preg_match("/INSERT INTO penyakit .*?VALUES\n(.*?);/s", $sql, $diseaseBlock);
preg_match_all('/^\(\d+, /m', $diseaseBlock[1] ?? '', $diseaseRows);
check(count($diseaseRows[0]) === 5, 'database berisi tepat 5 penyakit');

preg_match('/INSERT INTO aturan .*?VALUES\n(.*?);/s', $sql, $ruleBlock);
preg_match_all('/\((\d+),(\d+),(\d+)\)/', $ruleBlock[1] ?? '', $ruleRows, PREG_SET_ORDER);
$seedWeights = [];
$uniqueRules = [];
foreach ($ruleRows as $row) {
    [$all, $diseaseId, $questionId, $weight] = $row;
    $diseaseId = (int) $diseaseId;
    $questionId = (int) $questionId;
    $weight = (int) $weight;
    check($weight >= 1 && $weight <= 3, "bobot aturan {$diseaseId}-{$questionId} berada pada rentang 1-3");
    $uniqueRules["{$diseaseId}-{$questionId}"] = true;
    $seedWeights[$diseaseId][$questionId] = $weight;
}
check(count($uniqueRules) === count($ruleRows), 'tidak ada pasangan aturan yang duplikat');
check(array_keys($seedWeights) === [1, 2, 3, 4, 5], 'kelima penyakit memiliki aturan');

$seedDiseases = [
    ['id' => 1, 'nama' => 'DBD'],
    ['id' => 2, 'nama' => 'Malaria'],
    ['id' => 3, 'nama' => 'Chikungunya'],
    ['id' => 4, 'nama' => 'Tifoid'],
    ['id' => 5, 'nama' => 'Demam Kuning'],
];
foreach ($seedDiseases as $disease) {
    $answers = array_fill(1, 25, 0);
    foreach (array_keys($seedWeights[$disease['id']]) as $questionId) {
        $answers[$questionId] = 1;
    }
    $result = calculateDiagnosis($answers, $seedDiseases, $seedWeights, [14, 18, 19, 20, 23, 24, 25]);
    check($result['results'][0]['id'] === $disease['id'], "pola lengkap {$disease['nama']} menempatkan penyakitnya di urutan pertama");
    check($result['results'][0]['percentage'] === 100.0, "pola lengkap {$disease['nama']} mencapai kecocokan 100 persen");
}

echo "\nSemua pemeriksaan berhasil.\n";
