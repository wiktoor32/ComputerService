<?php
global $pageTitle;
global $app;
global $currentPage;
?>
<!DOCTYPE html>
<html lang="pl" data-bs-theme="light" data-bs-navbar-position="combined">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel administracyjny ComputerService">
    <title><?= e($pageTitle) ?> - <?= e($app->name) ?></title>
    <link rel="stylesheet" href="<?= e(url('dist/css/tabler.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('dist/css/tabler-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('dist/css/styles.css')) ?>">
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main-content">Przejdź do treści</a>

<div class="page">
    <header class="navbar navbar-expand-lg d-lg-none mobile-topbar d-print-none">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#employee-sidebar" aria-controls="employee-sidebar" aria-label="Otwórz nawigację">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a href="<?= e(page_url('dashboard')) ?>" class="navbar-brand text-decoration-none">
                <span class="brand-mark"><i class="ti ti-device-desktop-bolt" aria-hidden="true"></i></span>
                <span class="brand-name"><?= e($app->name) ?></span>
            </a>
            <span class="avatar avatar-sm bg-primary-lt text-primary ms-auto" aria-label="Zalogowany użytkownik: Łukasz Kowalski">ŁK</span>
        </div>
    </header>

    <?php require __DIR__ . '/../partials/sidebar.php'; ?>

    <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
        <?php require __DIR__ . '/../partials/topbar.php'; ?>
    </header>

    <div class="page-wrapper">
        <main id="main-content" class="d-flex flex-column flex-fill">
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <div class="page-pretitle">Panel administracyjny</div>
                            <h2 class="page-title"><?= e($pageTitle) ?></h2>
                            <div class="text-secondary small mt-1">Dane przykładowe</div>
                        </div>
                        <div class="col-auto ms-auto d-print-none">
                            <a href="#" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                                Nowe zgłoszenie
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <?php require $currentPage['view']; ?>
            </div>
        </main>

        <?php require __DIR__ . '/../partials/footer.php'; ?>
    </div>
</div>

<script src="<?= e(url('dist/js/tabler.min.js')) ?>"></script>
<script src="<?= e(url('dist/js/app.js')) ?>"></script>
</body>
</html>
