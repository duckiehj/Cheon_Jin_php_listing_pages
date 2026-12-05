<?php

declare(strict_types=1);

function getConnection()
{
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'book_collection';
    $port = 3306;

    return mysqli_connect($hostname, $username, $password, $database, $port);
}

function query(string $query, array $bindings = [])
{
    $connection = getConnection();
    $statement = mysqli_prepare($connection, $query);
    $success = mysqli_stmt_execute($statement, $bindings);

    if (!$success) {
        return null;
    }

    return mysqli_stmt_get_result($statement);
}