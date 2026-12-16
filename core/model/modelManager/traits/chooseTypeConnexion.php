<?php

namespace Core\model\modelManager\traits;

trait chooseTypeConnexion
{
    private function dbChoose($db)
    {
        switch ($db) {
            
            case "SQL":
                return 1;
        }
    }

    public function dbReturn($db)
    {
        switch ($this->dbChoose($db)) {
            case 1:
                return "xxx";

            default :

                //$retour = "new \Core\hybrid\src\modelManager\classes\DataBaseRequestsPDO";
                //return $retour;
                return new \Core\model\modelManager\classes\DataBaseRequestsPDO;

            //return $db;
        }
    }
}