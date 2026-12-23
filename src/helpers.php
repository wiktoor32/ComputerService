<?php

use App\Db\Connection;

/**
 * Funkcja pomocnicza do sanityzacji znaków specjalnych
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Funkcja pomocnicza do tworzenia url od rootu apki
 */
function url(string $path = ''): string
{
    global $app;

    $baseUrl = $app->baseUrl;

    if ($baseUrl === './') {
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $basePath = dirname($scriptName);
        $baseUrl = ($basePath === '/' || $basePath === '.') ? '/' : rtrim($basePath, '/') . '/';
    } else {
        $baseUrl = rtrim($baseUrl, '/') . '/';
    }

    return $baseUrl . ltrim($path, '/');
}

/**
 * Tworzy lokalny link do strony aplikacji.
 * @param array $query tablica asocjacyjna gdzie każdy wpis odpowiada danemu finalnemu query param
 */
function page_url(string $page, array $query = []): string
{
    $url = $page === 'home' ? url() : url(rawurlencode($page));

    return $query ? $url . '?' . http_build_query($query) : $url;
}

/**
 * Sprawdza, czy aktualna strona odpowiada podanemu route.
 */
function is_page(string $route): bool
{
    global $page;

    return $page === $route;
}

/**
 * Funkcja tworząca połączenie do db
 */
function db(): \PDO
{
    global $database;

    return Connection::get($database);
}
