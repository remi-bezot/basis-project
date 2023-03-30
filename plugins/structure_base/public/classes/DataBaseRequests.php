<?php
 
declare(strict_types=1);

class DataBaseRequests implements DataBaseRequestsInterface
{
    public function __construct($db)
    {
        $this->db=$db;
    }

    public function query($statement)
    {
       $req = $this->db->getInstanceBdd()->query();
       $datas = $req->fetchAll(PDO::FETCH_OBJ);
       return $datas;
    }
    /*
    public function prepare($statement)
    {
       $req = $this->db->prepare($statement);
       $statement_tab[]=$statement;

       return $req;
    }
    */
    public function execute($statement,$attributes,$one=false)
    {
       $req->execute($attributes);
       
       $req->debugDumpParams();

       $req->setFetchMode(PDO::FETCH_OBJ);
       if($one)
       {
           $datas = $req->fetch();
       }
       else
       {
           $datas = $req->fetchAll();
       }

       return $datas;
    }
}