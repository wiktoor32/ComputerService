<?php


/**
 * Funkcja ładująca zmienne środowiskowe z pliku
 * @param string $path ścieżka do pliku środowiskowego
 */
function load_env(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // usuwamy spacje
        $line = trim($line);

        // odrzucamy komentarze
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        // podział key=value
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        // odrzucamy puste
        if ($name === '' || getenv($name) !== false) {
            continue;
        }

        // wyciągamy wartości z cudzysłowiów
        if (strlen($value) >= 2 && (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))) {
            $value = substr($value, 1, -1);
        }

        // zapisujemy zmienne do ENV serwerowego
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
    }
}
