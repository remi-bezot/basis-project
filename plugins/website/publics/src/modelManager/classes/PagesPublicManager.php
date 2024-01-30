<?php

declare(strict_types=1);

namespace Plugins\website\publics\src\modelManager\classes;

use \Plugins\website\hybrid\src\modelManager\classes\PagesManager;
use \Plugins\website\publics\src\modelManager\interfaces\PagesManagerInterface;

class PagesPublicManager extends PagesManager implements PagesManagerInterface
{
    private $gestion_url_titre;

    private function setGestionUrlTitre(\Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface $gestion_url_titre)
    {
        $this->gestion_url_titre = $gestion_url_titre;
        return $this->gestion_url_titre;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new \Core\hybrid\src\model\classes\ManagementUrlTitle);
    }

    public function getTitreUrl()
    {
        return self::getGestionUrlTitre()->titreUrl();
    }
}