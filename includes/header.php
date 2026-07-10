<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Skrining Penyakit Demam';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Aplikasi skrining awal penyakit demam berbasis gejala.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="Beranda Skrining Demam">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span>Skrining Demam</span>
        </a>
        <span class="nav-note">Skrining awal, bukan diagnosis</span>
    </div>
</header>
<main>
