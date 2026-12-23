<?php

require __DIR__ . '/src/bootstrap.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) ? $requestPath : '/';
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$basePath = dirname($scriptName);

if ($basePath !== '/' && $basePath !== '.') {
    $basePath = rtrim($basePath, '/');

    if ($requestPath === $basePath || str_starts_with($requestPath, $basePath . '/')) {
        $requestPath = substr($requestPath, strlen($basePath));
    }
}

$page = trim(rawurldecode($requestPath), '/');

if ($page === '' || $page === 'index.php') {
    $page = (string) ($_GET['page'] ?? 'home');
}

$pages = [
    'home' => [
        'title' => 'Serwis komputerowy',
        'view' => __DIR__ . '/src/views/pages/home.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ],
    'dashboard' => [
        'title' => 'Dashboard',
        'view' => __DIR__ . '/src/views/pages/dashboard.php',
        'layout' => __DIR__ . '/src/views/layouts/app.php',
    ],
    'report' => [
        'title' => 'Zgłoś naprawę',
        'view' => __DIR__ . '/src/views/pages/report.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ],
    'report-success' => [
        'title' => 'Potwierdzenie zgłoszenia',
        'view' => __DIR__ . '/src/views/pages/report-success.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ],
    'status-lookup' => [
        'title' => 'Status naprawy',
        'view' => __DIR__ . '/src/views/pages/status-lookup.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ],
];

$statusCode = null;
$statusHeading = '';
$statusMessage = '';
$statusDetail = null;

if (isset($pages[$page])) {
    $currentPage = $pages[$page];
    $pageTitle = $currentPage['title'];
} else {
    http_response_code(404);
    $statusCode = 404;
    $statusHeading = 'Nie znaleźliśmy tej strony';
    $statusMessage = 'Adres może być nieaktualny albo strona została przeniesiona.';
    $pageTitle = 'Nie znaleziono strony';
    $currentPage = [
        'title' => $pageTitle,
        'view' => __DIR__ . '/src/views/pages/status.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ];
}

try {
    ob_start();
    require $currentPage['layout'];
    ob_end_flush();
} catch (Throwable $exception) {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code(500);
    $statusCode = 500;
    $statusHeading = 'Wystąpił błąd serwera';
    $statusMessage = 'Nie udało się teraz wyświetlić tej strony. Wróć na stronę główną i spróbuj ponownie później.';
    $pageTitle = 'Błąd serwera';

    // na czas developmentu aplikacji chcemy żeby wyświetlały nam się błedy
    $projectRoot = str_replace('\\', '/', __DIR__);
    $exceptionFile = str_replace('\\', '/', $exception->getFile());
    if (str_starts_with($exceptionFile, $projectRoot . '/')) {
        $exceptionFile = substr($exceptionFile, strlen($projectRoot) + 1);
    }
    $statusDetail = [
        'type' => $exception::class,
        'message' => $exception->getMessage(),
        'file' => $exceptionFile,
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString(),
    ];
    error_log(sprintf(
        '%s: %s in %s:%d',
        $statusDetail['type'],
        $statusDetail['message'],
        $exception->getFile(),
        $exception->getLine()
    ));
    $currentPage = [
        'title' => $pageTitle,
        'view' => __DIR__ . '/src/views/pages/status.php',
        'layout' => __DIR__ . '/src/views/layouts/public.php',
    ];

    require $currentPage['layout'];
}
