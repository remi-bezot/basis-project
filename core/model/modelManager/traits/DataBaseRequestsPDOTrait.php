<?php

declare(strict_types=1);

namespace Core\model\modelManager\traits;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use Core\model\modelManager\classes\DataBaseRequestsPDO;

trait DataBaseRequestsPDOTrait
{
    private $DbInstance;
    private static $datas;
    private static $count;
    private static $attributesStatic;

    private function dbInstance(DataBaseRequestsInterface $DbInstance)
    {
        $this->DbInstance = $DbInstance;
        return $this->DbInstance;
    }

    protected function getDbInstance()
    {
        return self::dbInstance(new DataBaseRequestsPDO);
    }

    public function executeRowCount($statement, $attributes = null, $countSimple = null)
    {
        if (empty(self::$datas) && empty(self::$count) OR self::$attributesStatic != $attributes) {
            [$datas, $count] = self::getDbInstance()->executeCount($statement, $attributes, $countSimple);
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