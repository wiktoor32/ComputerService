<?php

use App\Db\Connection;

/**
 * Wykonuje przygotowane zapytanie SQL.
 * @param array $params parametry zapytania
 */
function db_query(string $sql, array $params = []): \PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement;
}

/**
 * Pobiera jeden wiersz albo null, gdy nic nie znaleziono.
 */
function db_fetch(string $sql, array $params = []): ?array
{
    $row = db_query($sql, $params)->fetch();

    return $row === false ? null : $row;
}

/**
 * Pobiera wszystkie wiersze zapytania.
 */
function db_fetch_all(string $sql, array $params = []): array
{
    return db_query($sql, $params)->fetchAll();
}

/**
 * Wykonuje zapytanie zmieniające dane i zwraca liczbę zmienionych wierszy.
 */
function db_execute(string $sql, array $params = []): int
{
    return db_query($sql, $params)->rowCount();
}

/**
 * Wstawia rekord i zwraca identyfikator ostatniego wstawienia.
 */
function db_insert(string $sql, array $params = []): int
{
    db_query($sql, $params);

    return (int) db()->lastInsertId();
}

/**
 * Opakowuje operację w transakcję na aktualnym połączeniu.
 * @throws Throwable
 */
function db_transaction(callable $callback): mixed
{
    global $database;

    return Connection::transaction($callback, $database);
}
