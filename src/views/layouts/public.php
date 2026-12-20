<?php
global $pageTitle;
global $app;
global $currentPage;
?>
<!DOCTYPE html>
<html lang="pl" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($app->name) ?> - profesjonalny serwis komputerów i laptopów. Zgłoś naprawę online i śledź jej postęp.">
    <title><?= e($pageTitle) ?> - <?= e($app->name) ?></title>
    <link rel="stylesheet" href="<?= e(url('dist/css/tabler.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('dist/css/tabler-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('dist/css/styles.css')) ?>">
</head>
<body class="public-site">
<a class="visually-hidden-focusable skip-link" href="#main-content">Przejdź do treści</a>

<div class="page">
    <?php require __DIR__ . '/../partials/public-header.php'; ?>

    <div class="page-wrapper">
        <main id="main-content" class="d-flex flex-column flex-fill">
            <?php require $currentPage['view']; ?>
        </main>

        <?php require __DIR__ . '/../partials/public-footer.php'; ?>
    </div>
</div>

<script src="<?= e(url('dist/js/tabler.min.js')) ?>"></script>
<script src="<?= e(url('dist/js/app.js')) ?>"></script>
</body>
</html>
