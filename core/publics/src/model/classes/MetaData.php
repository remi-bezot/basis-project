<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\MetaDataManagerInterface;
use \Core\publics\src\modelManager\classes\MetaDataManager;

class MetaData implements \Core\publics\src\model\interfaces\MetaDataInterface
{
    private $MetaDataManager;
    private $urlTitle;
    private $queryParams;
    private $url;
    private $metaTitle = '';
    private $description = '';
    private $includes = '';
    private $bots = '';
    private $canonical = '';
    private $redirect = '';
    private $count;

    public function __construct()
    {
        
    }

    //setter modifications et controle
    public function setTitleUrl($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setQueryParams($queryParams)
    {
        $this->queryParams = $queryParams;
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    private function description($description)
    {
        return $this->description = $description;
    }

    private function metaDataManagerInterface(MetaDataManagerInterface $MetaDataManager)
    {
        $this->MetaDataManager = $MetaDataManager;
        return $this->MetaDataManager;
    }

    private function metaDataManagerAssignment()
    {
        return self::metaDataManagerInterface(new MetaDataManager);
    }

    private function MetaDataDisplayExecute()
    {
        $meta = $this->metaDataManagerAssignment();
        $meta->setUrlTitle($this->urlTitle);
        return $meta->MetaDataDisplayExecute();
    }

    public function MetaDataDisplay()
    {
        $metaData = self::MetaDataDisplayExecute();
        if (!empty($metaData)) {

            foreach ($metaData as $metaDataDisplayData) {
                $this->metaTitle = $metaDataDisplayData->donnees_structure_titre_meta;
                $this->description = self::description($metaDataDisplayData->donnees_structure_description_meta);
                $this->includes = $metaDataDisplayData->donnees_structure_fichier;
                $this->url = $metaDataDisplayData->donnees_structure_url;
                if ($metaDataDisplayData->donnees_structure_etat_indexation == 2 OR (empty($this->queryParams))) {
                    $this->bots = '<meta name="robots" content="noindex" />';
                }
                if (!empty($metaDataDisplayData->canonical_nouveau_url) && ($this->url != $metaDataDisplayData->canonical_nouveau_url)) {
                    $this->canonical = '<link rel="canonical" href="$meta_data_display_data->canonical_nouveau_url"/>';
                }
                if ($metaDataDisplayData->donnees_structure_etat == 2) {
                    $urlActivate = $this->url;
                }
                if (($this->urlTitle == $this->url) && ($metaDataDisplayData->donnees_structure_etat == 1 OR $metaDataDisplayData->donnees_structure_etat == 3 OR $metaDataDisplayData->donnees_structure_etat == 4)) {
                    $currentUrl = $this->url;
                }
            }
        }
        if (!empty($currentUrl)) {
            $this->redirect = header("Status: 301 Moved Permanently", false, 301);
            $this->redirect .= header("Location: http://jeuv1/fr-FR/$urlActivate");
        } else {
            $this->redirect = '';
        }

        return [$this->count, $this->metaTitle, $this->description, $this->bots, $this->canonical, $this->includes, $this->redirect];
    }

    public function metaTitle()
    {
        [$count, $metaTitle, $description, $bots, $canonical, $includes, $redirect] = self::MetaDataDisplay();

        return $metaTitle;
    }
    
    public function metaDescription()
    {
        [$count, $metaTitle, $description, $bots, $canonical, $includes, $redirect] = self::MetaDataDisplay();

        return $description;
    }
}