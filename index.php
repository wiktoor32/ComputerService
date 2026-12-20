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
];

$currentPage = $pages[$page] ?? $pages['home'];
$pageTitle = $currentPage['title'];

require $currentPage['layout'];
