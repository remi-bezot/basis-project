<?php
declare(strict_types=1);

namespace Plugins\website\public\src\modelManager ;

use \Plugins\website\hybrid\src\modelManager\PagesManager ;

use \Plugins\website\public\src\modelManager\PagesManagerInterface ;

class PagesManager extends PagesManager implements PagesManagerInterface
{
    private function setGestionUrlTitre(GestionUrlTitreInterface $gestion_url_titre)
    {
        $this->gestion_url_titre=$gestion_url_titre;
        return $this->gestion_url_titre;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new GestionUrlTitre);
    }

    public function getTitreUrl()
    {
        return self::getGestionUrlTitre()->titreUrl();
    }
}