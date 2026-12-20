<?php

namespace App\Db;

use App\Config\DatabaseConfig;
use PDO;
use PDOException;
use RuntimeException;

final class Connection
{
    private static ?PDO $pdo = null;

    public static function get(DatabaseConfig $config): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        if ($config->driver !== 'mysql') {
            throw new RuntimeException('Nieobsługiwany sterownik bazy danych.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config->host,
            $config->port,
            $config->database,
            $config->charset
        );

        try {
            self::$pdo = new PDO($dsn, $config->username, $config->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => sprintf(
                    'SET NAMES %s COLLATE %s',
                    $config->charset,
                    $config->collation
                ),
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException(
                'Nie udało się połączyć z bazą danych.',
                (int) $exception->getCode(),
                $exception
            );
        }

        return self::$pdo;
    }

    /**
     * Funkcja opakowująca operację w transkacje
     * @param callable $callback funkcja operacji
     * @param DatabaseConfig $config config połączenia z bazą danych
     * @throws \Throwable błąd transakcji
     */
    public static function transaction(callable $callback, DatabaseConfig $config): mixed
    {
        $pdo = self::get($config);
        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);
            $pdo->commit();

            return $result;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }
}
