<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

use \Core\publics\src\modelManager\interfaces\MetaDataManagerInterface ;
use \Core\publics\src\modelManager\classes\MetaDataManager ;

class MetaData
{
    private string $_urlTitle;
    private $_queryParams;
    private $_url;
    private $_countryLangageAbbreviated;

    public function __construct()
    {
    }
    //setter modifications et controle
    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        $this->_countryLangageAbbreviated=$countryLangageAbbreviated;
    }
    
    public function setTitreUrl($urlTitle)
    {
        $this->_urlTitle=$urlTitle;
    }
    
    public function setQueryParams($queryParams)
    {
        $this->_queryParams=$queryParams;
    }
    
    public function setUrl($url)
    {
        $this->_url=$url;
    }
    
    /*
    get return pour utilisation externe
    public function getLanguePaysAbrege()
    {
        return $this->countryLangageAbbreviated;
    }
    */
    private function setMetaDataManager(MetaDataManagerInterface $meta_data_manager)
    {
        $this->meta_data_manager=$meta_data_manager;
        return $this->meta_data_manager;
    }

    private function getMetaDataManager()
    {
        return self::setMetaDataManager(new MetaDataManager);
    }
    
    private function MetaDataDisplayExecute()
    {
        $meta=$this->getMetaDataManager();
        $meta->setLanguePaysAbrege($this->_countryLangageAbbreviated);
        $meta->setTitreUrl($this->_urlTitle);
        return $meta->MetaDataDisplayExecute();
    }

    public function MetaDataDisplay()
    {
        $metaTitle = '';
        $description = '';
        $includes = '';
        $robots = '';
        $canonical = '';
        $metaData = self::MetaDataDisplayExecute();

        if(!empty($metaData))
        {
            foreach($metaData as $meta_data_display_data)
            {
                $metaTitle = $meta_data_display_data->donnees_structure_titre_meta;
                $description = $meta_data_display_data->donnees_structure_description_meta;
                $includes = $meta_data_display_data->donnees_structure_fichier;
                $url = $meta_data_display_data->donnees_structure_url;

                if($meta_data_display_data->donnees_structure_etat_indexation == 2 OR (empty($this->_queryParams)))
                {
                    $robots = '<meta name="robots" content="noindex" />';
                }
                if(!empty($meta_data_display_data->canonical_nouveau_url) && ($this->_url != $meta_data_display_data->canonical_nouveau_url))
                {
                    $canonical = '<link rel="canonical" href="$meta_data_display_data->canonical_nouveau_url"/>';
                }
                if($meta_data_display_data->donnees_structure_etat == 2)
                {
                    $urlActivate = $url;
                }
                if(($this->_urlTitle == $url) && ($meta_data_display_data->donnees_structure_etat == 1 OR $meta_data_display_data->donnees_structure_etat == 3 OR $meta_data_display_data->donnees_structure_etat == 4))
                {
                    $currentUrl = $url;
                }
            }
        }
        if(!empty($currentUrl))
        {
            $redirect = header("Status: 301 Moved Permanently", false, 301);
            $redirect .= header("Location: http://cmsv2/fr-FR/$urlActivate");
//$ok .= exit();
        }
        else
        {
            $redirect = '';
        }
        $count = '';

        return [$count,$metaTitle,$description,$robots,$canonical,$includes,$redirect];
    }
}