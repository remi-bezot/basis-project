<?php
declare(strict_types=1);
namespace Core\hybrid\src\modelManager\traits ;

use \Core\hybrid\src\modelManager\interfaces\DataBaseRequestsInterface ;
use \Core\hybrid\src\modelManager\classes\DataBaseRequestsPDO ;

trait DataBaseRequestsPDOTrait
{
    private $dbInstance;

    private static $datas;
    private static $count;
    private static $attributesStatic;

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;

        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }
    /*
    protected function execute($statement,$attributes,$countSimple=null)
    {
        return self::getDbInstance()->execute($statement,$attributes,$countSimple);
    }

    protected function rowCount($statement,$attributes,$countSimple=null)
    {
        return self::getDbInstance()->rowCount($statement,$attributes,$countSimple);
    }
    */
    public function executeRowCount($statement,$attributes=null,$countSimple=null)
    {
        if(empty(self::$datas) && empty(self::$count) OR self::$attributesStatic != $attributes)
        {
            [$datas,$count]=self::getDbInstance()->executeCount($statement,$attributes,$countSimple);
            self::$datas = $datas;
            self::$count = $count;
            self::$attributesStatic=$attributes;
        }
        return[self::$datas,self::$count];
    }

    public function execute($statement,$attributes=null,$countSimple=null)
    {
        
        [$datas,$count]=self::executeRowCount($statement,$attributes,$countSimple);
        unset($count);
        return $datas;

    }
    
    public function rowCount($statement,$attributes=null,$countSimple=null)
    {
        
        [$datas,$count]=self::executeRowCount($statement,$attributes,$countSimple);
        unset($datas);
        return $count;
         
    }
}