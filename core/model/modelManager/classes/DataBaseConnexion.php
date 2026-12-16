<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseConnexionInterface;
use \PDO;

class DataBaseConnexion implements DataBaseConnexionInterface
{
    private static $pdo;

    public function getInstanceDb()
    {
        if (empty(self::$pdo)) {
            try {
                $pdo = new \PDO(SQL_DSN, SQL_USERNAME, SQL_PASSWORD, array(\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION));
                $pdo->exec("SET CHARACTER SET utf8");
                self::$pdo = $pdo;
            } catch (PDOException $e) {
                echo $e;
            }
        }
        return self::$pdo;
    }
}