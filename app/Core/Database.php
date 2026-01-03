<?php

namespace Mini\Core;

use PDO;

class Database
{
    private PDO $dbh;
    private static ?Database $_instance = null;

    private function __construct()
    {
        $configData = parse_ini_file(__DIR__ . '/../config.ini');

        if ($configData === false) {
            die('Erreur : impossible de lire le fichier config.ini');
        }

        try {
            $this->dbh = new PDO(
                "mysql:host={$configData['DB_HOST']};dbname={$configData['DB_NAME']};charset=utf8",
                $configData['DB_USERNAME'],
                $configData['DB_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
        } catch (\PDOException $e) {
            die('Erreur de connexion PDO : ' . $e->getMessage());
        }
    }

    public static function getPDO(): PDO
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }

        return self::$_instance->dbh;
    }
}
