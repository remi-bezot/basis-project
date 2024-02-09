<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\MetaDataManagerInterface;
use \Core\publics\src\modelManager\classes\MetaDataManager;

class MetaData implements \Core\publics\src\model\interfaces\MetaDataInterface
{
    private $MetaDataManager;
    private $urlTitle;
    private $url;
    private $metaTitle = '';
    private $description = '';
    private $includes = '';
    private $bots = false;
    private $canonical = '';
    private $redirect = '';

    //setter modifications et controle

    private function metaDataManagerInterface(MetaDataManagerInterface $MetaDataManager)
    {
        $this->MetaDataManager = $MetaDataManager;
        return $this->MetaDataManager;
    }

    private function metaDataManagerAssignment()
    {
        return self::metaDataManagerInterface(new MetaDataManager);
    }

    private function MetaDataDisplayExecute($urlTitle, $countryLanguageAbbreviated)
    {
        $meta = $this->metaDataManagerAssignment();
        return $meta->MetaDataDisplayExecute($urlTitle, $countryLanguageAbbreviated);
    }

    private function MetaDataDisplay($urlTitle, $countryLanguageAbbreviated, $queryParams)
    {
        $metaData = self::MetaDataDisplayExecute($urlTitle, $countryLanguageAbbreviated);
        if (!empty($metaData)) {

            foreach ($metaData as $metaDataDisplayData) {
                $this->metaTitle = $metaDataDisplayData->donnees_structure_titre_meta;
                $this->description = $metaDataDisplayData->donnees_structure_description_meta;
                $this->includes = $metaDataDisplayData->donnees_structure_fichier;
                $this->url = $metaDataDisplayData->donnees_structure_url;
                if ($metaDataDisplayData->donnees_structure_etat_indexation == 2 OR (empty($queryParams))) {
                    //$this->bots = '<meta name="robots" content="noindex" />';
                    $this->bots = true;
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

        return [$this->metaTitle, $this->description, $this->bots, $this->canonical, $this->includes, $this->redirect];
    }

    public function metaTitle($urlTitle, $countryLanguageAbbreviated, $queryParams)
    {
        [$metaTitle, $description, $bots, $canonical, $includes, $redirect] = self::MetaDataDisplay($urlTitle, $countryLanguageAbbreviated, $queryParams);

        return $metaTitle;
    }

    public function metaDescription($urlTitle, $countryLanguageAbbreviated, $queryParams)
    {
        [$metaTitle, $description, $bots, $canonical, $includes, $redirect] = self::MetaDataDisplay($urlTitle, $countryLanguageAbbreviated, $queryParams);

        return $description;
    }

    public function metaBots($urlTitle, $countryLanguageAbbreviated, $queryParams)
    {
        [$metaTitle, $description, $bots, $canonical, $includes, $redirect] = self::MetaDataDisplay($urlTitle, $countryLanguageAbbreviated, $queryParams);

        return $bots;
    }
}