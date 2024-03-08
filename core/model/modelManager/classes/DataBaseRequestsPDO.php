<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use Core\model\modelManager\interfaces\DataBaseConnexionInterface;
use Core\model\modelManager\classes\DataBaseConnexion;
use \PDO;

class DataBaseRequestsPDO implements DataBaseRequestsInterface
{
    private $DbConnexion;
    private static $datas;
    private static $count;
    private static $attributesStatic;

    /*
      public function __construct(DataBaseConnexionInterface $DbConnexion)
      {
      $this->DbConnexion = $DbConnexion;
      }
     */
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

    public function executeRowCount($statement, $attributes = null, $countSimple = null)
    {
        if (empty(self::$datas) && empty(self::$count) OR self::$attributesStatic != $attributes) {
            [$datas, $count] = $this->executeCount($statement, $attributes, $countSimple);
            self::$datas = $datas;
            self::$count = $count;
            self::$attributesStatic = $attributes;
        }
        return[self::$datas, self::$count];
    }

    public function execute($statement, $attributes = null, $countSimple = null)
    {
        [$datas, $count] = self::executeRowCount($statement, $attributes, $countSimple);
        unset($count);
        return $datas;
    }

    public function rowCount($statement, $attributes = null, $countSimple = null)
    {
        [$datas, $count] = self::executeRowCount($statement, $attributes, $countSimple);
        unset($datas);
        return $count;
    }
}