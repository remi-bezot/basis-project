<?php

namespace Core\model\modelCheckDatas\classes;

use \Core\model\modelManager\interfaces\MetaDataManagerInterface;
use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;

class MetaData implements \Core\model\modelCheckDatas\interfaces\MetaDataInterface
{
    private $MetaDataManagerInterface;
    private $ManagementUrlInterface;
    private $metaTitle;
    private $description;
    private $includes;
    private $url;
    private $bots;
    private $redirect;
    private $urlTitle;
    private $canonical;
    private $countryLanguage;

    public function __construct(
            MetaDataManagerInterface $MetaDataManagerInterface,
            ManagementUrlInterface $ManagementUrlInterface
            )
    {
        $this->MetaDataManagerInterface = $MetaDataManagerInterface;
        $this->ManagementUrlInterface = $ManagementUrlInterface;
    }

    public function data()
    {
        return $this->MetaDataManagerInterface->metaDataExecute();
    }

    private function metaDataDisplayExecute()
    {
        return $this->MetaDataManagerInterface->metaDataExecute();
    }

    private function metaDataDisplay()
    {
        $metaData = self::metaDataDisplayExecute();
        if (!empty($metaData)) {

            foreach ($metaData as $metaDataDisplayData) {
                $this->metaTitle = $metaDataDisplayData->donnees_structure_titre_meta;
                $this->description = $metaDataDisplayData->donnees_structure_description_meta;
                $this->includes = $metaDataDisplayData->donnees_structure_fichier;
                $this->url = $metaDataDisplayData->donnees_structure_url;
                $this->countryLanguage = $metaDataDisplayData->pays_langues_abrege;
                if ($metaDataDisplayData->donnees_structure_etat_indexation == 2 OR (empty($this->ManagementUrlInterface->returnQueryParams()))) {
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

        return [$this->metaTitle, $this->description, $this->bots, $this->canonical, $this->includes, $this->redirect, $this->countryLanguage];
    }

    public function metaTitle()
    {
        return $this->metaDataDisplay()[0];
    }

    public function metaDescription()
    {
        return $this->metaDataDisplay()[1];
    }

    public function metaBots()
    {
        return $this->metaDataDisplay()[2];
    }

    public function metaCanonical()
    {
        return $this->metaDataDisplay()[3];
    }

    public function metaCountryLanguage()
    {
        return $this->metaDataDisplay()[6];
    }
}