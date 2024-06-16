<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use Core\model\modelManager\interfaces\DataBaseConnexionInterface;
use \PDO;

class DataBaseRequestsPDO implements DataBaseRequestsInterface
{
    private $DbConnexion;
    private static $datas;
    private static $count;
    private static $attributesStatic;

    public function __construct(DataBaseConnexionInterface $DbConnexion)
    {
        $this->DbConnexion = $DbConnexion;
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
            if (!empty($datas)) {
                $datasValues = $datas;
            } else {
                $datasValues = null;
            }
        } else {
            $statement->setFetchMode(\PDO::FETCH_OBJ);
            $datas = $statement->fetch();
            if (!empty($datas)) {
                $datasValues = $datas;
            } else {
                $datasValues = null;
            }
        }
        $count = $statement->rowCount();

        return [$datasValues, $count];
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