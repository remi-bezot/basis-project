<?php
declare(strict_types=1);

namespace Plugins\website\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Plugins\website\hybrid\src\modelManager\interfaces\PagesManagerInterface ;

class PagesManager implements PagesManagerInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    public int $menu_disposition;

    //debut variables setters getters
    protected int $pluginId;
    protected $files;
    protected $url;
    protected $donneesStructureId;
    protected $metaTitle;
    protected $metaDescription;
    protected $message;
    protected $etatIndexation;
    protected $oldUrl;
    protected $etatPublication;
    protected $pays_langues_abrege;
    //fin variables setters getters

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

    //setters
    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId=$donneesStructureId;
    }

    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
    }

    public function setFichiers($files)
    {
        $this->files=$files;
    }

    public function setUrl($url)
    {
        $this->url=$url;
    }

    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle=$metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription=$metaDescription;
    }

    public function setTitrePage($titrePage)
    {
        $this->titrePage=$titrePage;
    }

    public function setMessage($message)
    {
        $this->message=$message;
    }

    public function setEtatIndexation($etatIndexation)
    {
        $this->etatIndexation=$etatIndexation;
    }

    public function setOldUrl($oldUrl)
    {
        $this->oldUrl=$oldUrl;
    }

    public function setEtatPublication($etatPublication)
    {
        $this->etatPublication=$etatPublication;
    }

    public function setPaysLanguesAbrege($pays_langues_abrege)
    {
        $this->pays_langues_abrege=$pays_langues_abrege;
    }
    //fin setters

    public function pagesCount($count)
    {
        $nb_total = self::getDbInstance()->rowCount($count);
        return $nb_total;
    }

}