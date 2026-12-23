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

/**
 * Sprawdza, czy bieżące żądanie to POST.
 */
function is_post(): bool
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST';
}

/**
 * Pobiera przycięty tekst z POST albo GET.
 */
function request_string(string $key, string $source = 'post'): string
{
    $bag = strtolower($source) === 'get' ? $_GET : $_POST;

    if (!isset($bag[$key]) || is_array($bag[$key])) {
        return '';
    }

    return trim((string) $bag[$key]);
}

/**
 * Pobiera liczbę całkowitą z POST albo GET.
 */
function request_int(string $key, string $source = 'get'): ?int
{
    $value = request_string($key, $source);

    if ($value === '' || !preg_match('/^-?\d+$/', $value)) {
        return null;
    }

    return (int) $value;
}

/**
 * Przekierowuje użytkownika i kończy żądanie.
 */
function redirect(string $url, int $status = 302): never
{
    header('Location: ' . $url, true, $status);
    exit;
}

/**
 * Zapisuje komunikat flash w sesji.
 */
function flash_set(string $key, string $message): void
{
    $_SESSION['_flash'][$key] = $message;
}

/**
 * Odczytuje i usuwa komunikat flash z sesji.
 */
function flash_get(string $key): ?string
{
    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }

    $message = (string) $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);

    return $message;
}

/**
 * Zwraca token CSRF dla bieżącej sesji.
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Tworzy ukryte pole formularza z tokenem CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Sprawdza token CSRF z formularza albo podanej wartości.
 */
function csrf_verify(?string $token = null): bool
{
    $token ??= request_string('_csrf');
    $sessionToken = $_SESSION['_csrf'] ?? '';

    return is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $token);
}

/**
 * Tworzy ukryte pole formularza pozwalające wykryć wpisywanie danych przez skrypt
 */
function honeypot_field(): string
{
    return '<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
        <label for="website">Nie wypełniaj tego pola</label>
        <input
            type="text"
            id="website"
            name="website"
            value=""
            tabindex="-1"
            autocomplete="off"
        >
    </div>';
}

function is_spam_submission(): bool
{
    return !empty($_POST['website']);
}

/**
 * Usuwa spacje z kodu odbioru, np. 12 34 56 -> 123456.
 */
function normalize_pickup_code(string $code): string
{
    return str_replace(' ', '', trim($code));
}

/**
 * Formatuje kod odbioru do postaci 482 731.
 */
function format_pickup_code(string $code): string
{
    $normalized = normalize_pickup_code($code);

    if ($normalized === '') {
        return '';
    }

    return trim(chunk_split($normalized, 3, ' '));
}

/**
 * Generuje kod odbioru o długości PICKUP_CODE_LENGTH.
 */
function generate_pickup_code(): string
{
    $max = (10 ** PICKUP_CODE_LENGTH) - 1;

    return str_pad((string) random_int(0, $max), PICKUP_CODE_LENGTH, '0', STR_PAD_LEFT);
}

/**
 * Buduje numer zlecenia z prefiksem, np. ZS#1049.
 */
function format_order_no(int $id): string
{
    return ORDER_NO_PREFIX . $id;
}

/**
 * Formatuje kwotę w złotych, np. 450,00 zł.
 */
function format_money(float|int|string $amount): string
{
    return number_format((float) $amount, 2, ',', ' ') . ' zł';
}

/**
 * Formatuje datę i czas albo zwraca pusty tekst.
 */
function format_datetime(?string $value): string
{
    if ($value === null || trim($value) === '') {
        return '';
    }

    $timestamp = strtotime($value);

    if ($timestamp === false) {
        return '';
    }

    return date('d.m.Y H:i', $timestamp);
}
