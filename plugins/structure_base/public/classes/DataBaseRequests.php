<?php
declare(strict_types=1);
namespace Plugins\StructureBase\Public\Classes ;
class DataBaseRequests implements DataBaseRequestsInterface
{
    public function __construct($db)
    {
        $this->db=$db;
    }

    public function query($statement)
    {
       $statement = $this->db->getInstanceBdd()->query();
       $datas = $statement->fetchAll(PDO::FETCH_OBJ);
       return $datas;
    }

    public function execute($statement,$attributes,$one=false)
    {
       $statement->execute($attributes);
       
       $statement->debugDumpParams();

       $statement->setFetchMode(PDO::FETCH_OBJ);
       if($one)
       {
           $datas = $statement->fetch();
       }
       else
       {
           $datas = $statement->fetchAll();
       }

       return $datas;
    }
}