<?php

function db()
{
    static $pdo = null;

    if ($pdo === null) {

        require __DIR__ . "/db.local.php";

        $dsn = "mysql:host=$host;dbname=$dbName;charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $user, $password);

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException) {
            exit("Erreur de connexion à la base de données.");
        }
    }

    return $pdo;
}