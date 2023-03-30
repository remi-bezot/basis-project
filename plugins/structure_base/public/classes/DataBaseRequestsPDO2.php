<?php
 
declare(strict_types=1);

class DataBaseRequestsPDO2 implements DataBaseRequestsInterface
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
    
    public function executeCount($statement,$attributes,$one=false)
    {
       $req = $statement;
       $nb_count=true;
       if($attributes != '')
       {
           $req->execute($attributes);
       }
       else
       {
           $req->execute();
       }
       if($nb_count)
       {
       $count = $req->rowCount();
       }
       $req->setFetchMode(PDO::FETCH_OBJ);
       
       if($one)
       {
           $datas = $req->fetch();
       }
       else
       {
           $datas = $req->fetchAll();
       }
       if($nb_count)
       {
       return [$datas,$count];
       }
       else
       {
           return $datas;
       }
    }

    public function setPluginsIdNb($statement,$attributes)
    {
        [$datas,$count] = self::executeCount($statement,$attributes);

        return[$datas,$count];
    }
    public function execute($statement,$attributes)
    {
        [$datas,$count] = self::setPluginsIdNb($statement,$attributes);

        return $datas;
    }

    public function rowCount()
    {
        [$datas,$count] = self::setPluginsIdNb($statement=false,$attributes=false);

        return $count;
    }
}