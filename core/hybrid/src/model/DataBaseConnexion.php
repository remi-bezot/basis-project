<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

interface DataBaseConnexionInterface
{
    public function getInstanceBdd();
}

class DataBaseConnexion implements DataBaseConnexionInterface
{

    public function __construct()
    {
	}

    public function getInstanceBdd()
    {
            try 
            {
            $pdo = new PDO(SQL_DSN, SQL_USERNAME, SQL_PASSWORD, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
		    $pdo->exec("SET CHARACTER SET utf8");
            $this->pdo=$pdo;
            }
            catch (PDOException $e)
            {
				echo $e;
				//trigger_error($e->getMessage(), E_USER_ERROR);
			}
        //var_dump($this->pdo);
        return $this->pdo;
    }
}