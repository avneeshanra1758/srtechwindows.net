<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seo.php';

$seo = $seo ?? [];
$currentPage = $currentPage ?? '';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php render_seo($seo); ?>
    <link rel="icon" href="<?= e(asset_url('favicon.ico')) ?>?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset_url('assets/images/favicon-32x32.png')) ?>?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e(asset_url('assets/images/favicon-16x16.png')) ?>?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset_url('assets/images/apple-touch-icon.png')) ?>?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset_url('assets/images/favicon-192x192.png')) ?>?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>?v=37">
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>
<?php require __DIR__ . '/navbar.php'; ?>
<main id="main-content">
