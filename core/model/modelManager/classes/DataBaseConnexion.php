<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseConnexionInterface;
use \PDO;

class DataBaseConnexion implements DataBaseConnexionInterface
{
    private $pdo;

    public function getInstanceDb()
    {
        try {
            $pdo = new \PDO(SQL_DSN, SQL_USERNAME, SQL_PASSWORD, array(\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION));
            $pdo->exec("SET CHARACTER SET utf8");
            $this->pdo = $pdo;
        } catch (PDOException $e) {
            echo $e;
        }
        return $this->pdo;
    }
}