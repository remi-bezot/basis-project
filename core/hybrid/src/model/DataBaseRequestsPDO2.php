<?php
declare(strict_types=1);
namespace Core\hybrid\src\model ;

use \PDO ;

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
    
    public function execute($statement,$attributes=null,$countSimple=null)
    {
       //$req = $statement;
       if($attributes !== null)
       {
           foreach($attributes as $datasAttributes)
           {
               if(array_key_last($datasAttributes) >= 2)
               {
                   if($datasAttributes[2] == 'string')
                   {
                       $params = 'PDO::PARAM_STR';
                   }
                   elseif($datasAttributes[2] == 'int')
                   {
                       $params = 'PDO::PARAM_INT';  
                   }
                   $statement->bindParam($datasAttributes[0],$datasAttributes[1],$params);
               }
           }
           //var_dump($statement);
           //if(!empty($attributes))
           //$sth->bindParam('calories', $calories, PDO::PARAM_INT);
           $statement->execute();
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
    
    public function executeUnic($statement,$attributes=null,$countSimple=null)
    {
       if($attributes !== null)
       {
           $statement->execute($attributes);
       }
       else
       {
           $statement->execute();
       }
       if($countSimple===null)
       {
           $statement->setFetchMode(\PDO::FETCH_OBJ);

           $datas = $statement->fetch();
       }
       else
       {
           $datas=$statement->rowCount();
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