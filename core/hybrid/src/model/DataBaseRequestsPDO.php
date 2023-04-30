<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

class DataBaseRequestsPDO implements DataBaseRequestsInterface
{
    private function setDbConnexion(DataBaseConnexionInterface $dbConnexion)
    {
        return $this->dbConnexion=$dbConnexion;
    }

    public function getDbConnexion()
    {
        return self::setDbConnexion(new DataBaseConnexion)->getInstanceBdd();
    }

    public function query($statement)
    {
       $req = self::getDbConnexion()->query();
       $datas = $req->fetchAll(PDO::FETCH_OBJ);
       return $datas;
    }

    public function prepare($statement)
    {
        $req=self::getDbConnexion()->prepare($statement);
        return $req;
    }
    
    public function execute($statement,$attributes=null,$countSimple=null)
    {
       $req = $statement;

       if($attributes !== null)
       {
           $req->execute($attributes);
       }
       else
       {
           $req->execute();
       }
       if($countSimple===null)
       {
           $req->setFetchMode(PDO::FETCH_OBJ);

           $datas = $req->fetchAll();
       }
       else
       {
           $datas=$req->rowCount();
       }

       return $datas;
    }
    
    public function executeUnic($statement,$attributes=null,$countSimple=null)
    {
       $req = $statement;

       if($attributes !== null)
       {
           $req->execute($attributes);
       }
       else
       {
           $req->execute();
       }
       if($countSimple===null)
       {
           $req->setFetchMode(PDO::FETCH_OBJ);

           $datas = $req->fetch();
       }
       else
       {
           $datas=$req->rowCount();
       }

       return $datas;
    }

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
}