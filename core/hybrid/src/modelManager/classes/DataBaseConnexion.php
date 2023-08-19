<?php
declare(strict_types=1);
namespace Core\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\interfaces\DataBaseConnexionInterface ;
use PDO ;

class DataBaseConnexion implements DataBaseConnexionInterface
{
    private $pdo;

    public function __construct()
    {
    }

    public function getInstanceBdd()
    {
        try 
        {
            $pdo = new \PDO(SQL_DSN, SQL_USERNAME, SQL_PASSWORD, array(\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION));
            $pdo->exec("SET CHARACTER SET utf8");
            $this->pdo=$pdo;
        }
        catch (PDOException $e)
        {
            echo $e;
	}

        return $this->pdo;
    }
}