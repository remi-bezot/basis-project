<?php
declare(strict_types=1);
namespace Core\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\interfaces\DataBaseRequestsInterface ;
use \Core\hybrid\src\modelManager\interfaces\DataBaseConnexionInterface ;
use \Core\hybrid\src\modelManager\classes\DataBaseConnexion ;
use \PDO ;

class DataBaseRequestsPDO implements DataBaseRequestsInterface
{
    private $dbConnexion;

    private function setDbConnexion(DataBaseConnexionInterface $dbConnexion)
    {
        return $this->dbConnexion=$dbConnexion;
    }

    public function getDbConnexion()
    {
        return self::setDbConnexion(new DataBaseConnexion)->getInstanceBdd();
    }

    public function query($sql)
    {
       $statement = self::getDbConnexion()->query($sql);
       //$datas = $req->fetchAll(\PDO::FETCH_OBJ);
       return $statement;
    }

    public function prepare($sql)
    {
        $statement=self::getDbConnexion()->prepare($sql);
        return $statement;
    }
    /*
    public function execute($statement,$attributes=null,$countSimple=null)
    {
       //$req = $statement;
       if($attributes !== null)
       {
           //if(!empty($attributes))
           $statement->execute($attributes);
       }
       else
       {
           $statement->execute();
       }
       if($countSimple===null)
       {
           $statement->setFetchMode(\PDO::FETCH_OBJ);

           $datas = $statement->fetchAll();
       }
       else
       {
           $statement->setFetchMode(\PDO::FETCH_OBJ);

           $datas = $statement->fetch();
       }

       return $datas;
    }
*/
    public function executeCount($statement,$attributes=null,$countSimple=null)
    {
        if($attributes !== null)
       {
           //if(!empty($attributes))
           $statement->execute($attributes);
       }
       else
       {
           $statement->execute();
       }
       if($countSimple===null)
       {
           $statement->setFetchMode(\PDO::FETCH_OBJ);

           $datas = $statement->fetchAll();
       }
       else
       {
           $statement->setFetchMode(\PDO::FETCH_OBJ);

           $datas = $statement->fetch();
       }
       
       $count=$statement->rowCount();

       return [$datas,$count];
    }
    /*
    public function execute($statement,$attributes,$countSimple=null)
    {
        [$datas,$count]=self::executeCount($statement,$attributes,$countSimple);
        unset($count);
        return $datas;
    }
    
    public function rowCount($statement,$attributes,$countSimple=null)
    {
        [$datas,$count]=self::executeCount($statement,$attributes,$countSimple);
        unset($datas);
        return $count;
    }
     */
/*
    public function rowCount($datas)
    {
        if(is_countable($datas))
        {
            $count = count($datas);
        }
        else
        {
            $count = 1;
        }
        return $count;
    }
    */
}