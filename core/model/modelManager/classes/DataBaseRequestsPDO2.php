<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use Core\model\modelManager\interfaces\DataBaseConnexionInterface;
use \PDO;

class DataBaseRequestsPDO2 implements DataBaseRequestsInterface
{
    private $DbConnexion;
    private static $datas;
    private static $count;
    private static $attributesStatic;
    static $lastId = "";
    static $pdo = "";

    public function __construct(DataBaseConnexionInterface $DbConnexion)
    {
        $this->DbConnexion = $DbConnexion;
    }

    public function pdoConnexion()
    {
        return $this->DbConnexion->getInstanceDb();
    }

    public function insert($sql, $attributes = null)
    {
        if (empty(self::$pdo)) {
            self::$pdo = $this->pdoConnexion();
            $query = self::$pdo->prepare($sql);
            if ($attributes !== null) {
                $query->execute($attributes);
                unset($attributes);
            } else {
                $query->execute();
            }
            $query->setFetchMode(\PDO::FETCH_OBJ);
            $datas = $query->fetchAll();
            if (!empty($datas)) {
                $datasValues = $datas;
            } else {
                $datasValues = null;
            }
            $lastId = self::$pdo->lastInsertId();
        }

        return $lastId;
        //$count = $pdo->rowCount();
    }

    public function insertTransaction($sql, $pdo, $attributes = null)
    {
        $query = $pdo->prepare($sql);
        if ($attributes !== null) {
            $query->execute($attributes);
            unset($attributes);
        } else {
            $query->execute();
        }
        $query->setFetchMode(\PDO::FETCH_OBJ);
        $datas = $query->fetchAll();
        if (!empty($datas)) {
            $datasValues = $datas;
        } else {
            $datasValues = null;
        }
        $lastId = $pdo->lastInsertId();

        return $lastId;
        //$count = $pdo->rowCount();
    }

    public function query($sql)
    {
        $statement = $this->DbConnexion->getInstanceDb()->query($sql);
        return $statement;
    }

    public function prepare($sql)
    {
        $statement = $this->DbConnexion->getInstanceDb()->prepare($sql);
        return $statement;
    }

    private function executeCount($statement, $attributes = null, $countSimple = null)
    {
        if ($attributes !== null) {
            $statement->execute($attributes);
            unset($attributes);
        } else {
            $statement->execute();
        }

        $statement->setFetchMode(\PDO::FETCH_OBJ);
        $datas = $statement->fetchAll();
        if (!empty($datas)) {
            $datasValues = $datas;
        } else {
            $datasValues = null;
        }

        $count = $statement->rowCount();
        return [$datasValues, $count];
    }

    private function executeRowCount($statement, $attributes = null, $countSimple = null)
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
        [$datas, $count] = $this->executeRowCount($statement, $attributes, $countSimple);
        unset($count);
        return $datas;
    }

    public function rowCount($statement, $attributes = null, $countSimple = null)
    {
        [$datas, $count] = $this->executeRowCount($statement, $attributes, $countSimple);
        unset($datas);
        return $count;
    }
}