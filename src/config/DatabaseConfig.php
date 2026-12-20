<?php

namespace App\Config;

/**
 * Wymagany model configu bazy danych (pomaga w poprawnym wyświetlaniu typów)
 */
final class DatabaseConfig
{
    public function __construct(
        public readonly string $driver,
        public readonly string $host,
        public readonly int $port,
        public readonly string $database,
        public readonly string $username,
        public readonly string $password,
        public readonly string $charset,
        public readonly string $collation,
    ) {}


    /**
     * Funkcja wczytująca całe dane konfiguracyjne z zmiennych środowiskowych
     */
    public static function fromEnvironment(): self
    {
        return new self(
            driver: getenv('DB_DRIVER') ?: 'mysql',
            host: getenv('DB_HOST') ?: '127.0.0.1',
            port: (int) (getenv('DB_PORT') ?: 3306),
            database: getenv('DB_DATABASE') ?: 'computerservice',
            username: getenv('DB_USERNAME') ?: 'root',
            password: getenv('DB_PASSWORD') ?: '',
            charset: getenv('DB_CHARSET') ?: 'utf8mb4',
            collation: getenv('DB_COLLATION') ?: 'utf8mb4_general_ci',
        );
    }
}
