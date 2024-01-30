<?php

/**
 * Classe implémentant le singleton pour PDO
 * @author Savageman
 */

namespace Core\hybrid\src\modelManager\pdo2;

class Pdo2 extends PDO
{
    private static $_instance;

    /* Constructeur : héritage public obligatoire par héritage de PDO */

    public function __construct()
    {
        
    }

    // End of PDO2::__construct() */

    /* Singleton */
    public static function getInstance()
    {

        if (!isset(self::$_instance)) {

            try {

                self::$_instance = new PDO(SQL_DSN, SQL_USERNAME, SQL_PASSWORD, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC));
                self::$_instance->exec("SET CHARACTER SET utf8");
            } catch (PDOException $e) {

                echo $e;
                //trigger_error($e->getMessage(), E_USER_ERROR);
            }
        }
        return self::$_instance;
    }

    // End of PDO2::getInstance() */
}
// end of file */