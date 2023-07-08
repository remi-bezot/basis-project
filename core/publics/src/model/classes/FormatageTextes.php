<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

use Core\publics\src\model\interfaces\FormatageTextesInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;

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