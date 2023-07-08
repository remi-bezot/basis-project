<?php
declare(strict_types=1);
namespace Core\hybrid\src\modelManager\traits ;

use \Core\hybrid\src\modelManager\interfaces\DataBaseRequestsInterface ;
use \Core\hybrid\src\modelManager\classes\DataBaseRequestsPDO ;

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