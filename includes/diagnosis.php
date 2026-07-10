<?php

declare(strict_types=1);

/**
 * @param array<int, int> $answers question_id => 0|1
 * @param array<int, array{id:int, nama:string}> $diseases
 * @param array<int, array<int, int>> $weights disease_id => [question_id => weight]
 * @return array{status:string, results:array<int, array<string,mixed>>, red_flags:array<int>, yes_count:int}
 */
function calculateDiagnosis(array $answers, array $diseases, array $weights, array $redFlagIds): array
{
    $results = [];
    $yesCount = array_sum($answers);
    $activeRedFlags = [];

    foreach ($redFlagIds as $questionId) {
        if (($answers[$questionId] ?? 0) === 1) {
            $activeRedFlags[] = $questionId;
        }
    }

    foreach ($diseases as $disease) {
        $diseaseWeights = $weights[$disease['id']] ?? [];
        $maximum = array_sum($diseaseWeights);
        $score = 0;
        $matched = [];

        foreach ($diseaseWeights as $questionId => $weight) {
            if (($answers[$questionId] ?? 0) === 1) {
                $score += $weight;
                $matched[] = $questionId;
            }
        }

        $results[] = [
            'id' => $disease['id'],
            'nama' => $disease['nama'],
            'score' => $score,
            'maximum' => $maximum,
            'percentage' => $maximum > 0 ? round(($score / $maximum) * 100, 2) : 0.0,
            'matched_question_ids' => $matched,
        ];
    }

    usort($results, static fn(array $a, array $b): int =>
        $b['percentage'] <=> $a['percentage'] ?: $b['score'] <=> $a['score']
    );

    $highest = $results[0]['percentage'] ?? 0;
    $second = $results[1]['percentage'] ?? 0;
    $unknown = $yesCount < 3 || $highest < 40 || ($highest - $second) < 10;

    return [
        'status' => $unknown ? 'tidak_diketahui' : 'diketahui',
        'results' => $results,
        'red_flags' => $activeRedFlags,
        'yes_count' => $yesCount,
    ];
}

function matchCategory(float $percentage): string
{
    return match (true) {
        $percentage >= 70 => 'Kecocokan tinggi',
        $percentage >= 50 => 'Kecocokan sedang',
        $percentage >= 40 => 'Kecocokan rendah',
        default => 'Belum dapat ditentukan',
    };
}
