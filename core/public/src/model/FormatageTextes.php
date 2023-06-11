<?php
declare(strict_types=1);
namespace Core\public\src\model ;

use Core\public\src\model\FormatageTextesInterface ;
use \Core\hybrid\src\model\GestionBbCode ;
use \Core\hybrid\src\model\GestionBbCodeInterface ;

class FormatageTextes implements FormatageTextesInterface
{
    private $gestionBbCode;

    private function gestionBbCodeInterface(GestionBbCodeInterface $gestionBbCode)
    {
        $this->gestionBbCode=$gestionBbCode;
        return $this->gestionBbCode;
    }
    
    protected function gestionBbCode()
    {
        return self::gestionBbCodeInterface(new GestionBbCode);
    }
    public function traitementTitre($titre_meta)
    {
        echo'<title>'.$titre_meta.'</title>';
    }

    public function traitementDescription($description)
    {
        echo'<meta name="description" content="'.$description.'"/>';
    }

    public function traitementAjoutCode($texte)
    {
        return self::gestionBbCode()->code($texte);
    }

}