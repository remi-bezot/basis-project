<?php
declare(strict_types=1);
namespace Core\hybrid\src\model ;

use \Core\hybrid\src\model\DataBaseRequestsInterface ;
use \Core\hybrid\src\model\DataBaseRequestsPDO ;

trait DataBaseRequestsPDOTrait
{
    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;

        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }
}