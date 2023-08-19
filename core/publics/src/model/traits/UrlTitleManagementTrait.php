<?php
declare(strict_types=1);

namespace Core\publics\src\model\traits ;

use \Core\hybrid\src\model\interfaces\GestionUrlTitreInterface ;
use \Core\hybrid\src\model\classes\GestionUrlTitre ;

trait UrlTitleManagementTrait
{
    private $urlTitleManagement;

    private function gestionUrlTitreInterface(GestionUrlTitreInterface $urlTitleManagement)
    {
        $this->urlTitleManagement=$urlTitleManagement;
        return $this->urlTitleManagement;
    }

    private function gestionUrlTitre()
    {
        return self::gestionUrlTitreInterface(new GestionUrlTitre);
    }

    public function titreUrl()
    {
        return self::gestionUrlTitre()->titreUrl();
    }
}