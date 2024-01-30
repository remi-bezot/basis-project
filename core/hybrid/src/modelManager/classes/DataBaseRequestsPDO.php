<?php

declare(strict_types=1);

namespace Core\hybrid\src\modelManager\classes;

use \Core\hybrid\src\modelManager\interfaces\DataBaseRequestsInterface;
use \Core\hybrid\src\modelManager\interfaces\DataBaseConnexionInterface;
use \Core\hybrid\src\modelManager\classes\DataBaseConnexion;
use \PDO;

class DataBaseRequestsPDO implements DataBaseRequestsInterface
{
    private $DbConnexion;

    private function dbConnexion(DataBaseConnexionInterface $DbConnexion)
    {
        return $this->DbConnexion = $DbConnexion;
    }

    public function getDbConnexion()
    {
        return self::dbConnexion(new DataBaseConnexion)->getInstanceDb();
    }

    public function query($sql)
    {
        $statement = self::getDbConnexion()->query($sql);
        return $statement;
    }

    public function prepare($sql)
    {
        $statement = self::getDbConnexion()->prepare($sql);
        return $statement;
    }

    public function executeCount($statement, $attributes = null, $countSimple = null)
    {
        if ($attributes !== null) {
            $statement->execute($attributes);
        } else {
            $statement->execute();
        }
        if ($countSimple === null) {
            $statement->setFetchMode(\PDO::FETCH_OBJ);
            $datas = $statement->fetchAll();
        } else {
            $statement->setFetchMode(\PDO::FETCH_OBJ);
            $datas = $statement->fetch();
        }
        $count = $statement->rowCount();
        return [$datas, $count];
    }
}