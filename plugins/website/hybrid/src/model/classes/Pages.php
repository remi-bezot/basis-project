<?php
declare(strict_types=1);

namespace Plugins\website\hybrid\src\model\classes ;

use \Plugins\website\hybrid\src\modelManager\interfaces\PagesManagerInterface ;
use \Plugins\website\hybrid\src\modelManager\classes\PagesManager ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\publics\src\model\interfaces\FormatageTextesInterface ;
use \Core\publics\src\model\classes\FormatageTextes ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;

class Pages
{
    use CountryLanguageTrait;

    private static $GetGestionBbCode;

    protected $numberPages;
    private $suivant_lien='';
    protected $titre_url;
    protected $langageCountryAbbreviated;
    protected int $precedent;
    protected int $suivant;
    private $donneesStructureId;
    private $group;
    protected $currentPage;
    protected $numberShow = 2;
    protected $traductionStatique;

    public function __construct()
    {
    }

    public function setSuivantLien()
    {
        $this->suivant_lien=$suivant_lien;
    }

    public function setPrecedent($precedent)
    {
        $this->precedent=$precedent;
    }

    public function getTitreUrl()
    {
        return $this->titre_url;
    }

    public function setSuivant($suivant)
    {
        $this->suivant=$suivant;
    }
    //debut setters

    public function setTitreUrl($titre_url)
    {
        $this->titre_url=$titre_url;
    }

    public function setCountryLanguageAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated=$langageCountryAbbreviated;
    }

    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId=$donneesStructureId;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

    public function setAction($action)
    {
        $this->action=$action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction=$sousAction;
    }

    public function setPost($post)
    {
        $this->post=$post;
    }

    public function setRacine($racine)
    {
        $this->racine=$racine;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    //fin setters

    public function getLanguePaysAbrege()
    {
        return $this->langue_pays_abrege;
    }

    public function setPagesManager(PagesManagerInterface $pagesManager)
    {
        $this->pagesManager=$pagesManager;
        return $this->pagesManager;
    }

    public function getPagesManager()
    {
        return self::setPagesManager(new PagesManager);
    }

    public function setExtraitPages()
    {
        return $this->getPagesManager()->extraitPagesManager($this->langageCountryAbbreviated);
    }

    public function setPages()
    {
        return $this->getPagesManager()->pagesManager();
    }

    public function setPagesAdmin()
    {
        return $this->getPagesManager()->pagesManagerAdmin($this->langageCountryAbbreviated,$this->pluginId);
    }

    public function setGestionPagesAdmin()
    {
        return $this->getPagesManager()->gestionPagesAdminManager($this->pagesId);
    }
    
    public function setGestionArticlesTraductionBlogAdmin()
    {
        return $this->getPagesManager()->gestionTraductionPagesAdminManager($this->pagesId);
    }

    public function pagesCount($datas)
    {
        return $this->getPagesManager()->pagesCount($datas);
    }

    public function setFormatageTextes(FormatageTextesInterface $FormatageTextes)
    {
        $this->FormatageTextes=$FormatageTextes;
        return $this->FormatageTextes;
    }

    public function getFormatageTextes()
    {
        return $this->setFormatageTextes(new FormatageTextes);
    }

    public function ajoutCode($texte)
    {
        return $this->getFormatageTextes()->traitementAjoutCode($texte);
    }

    public function setGestionBbCode(GestionBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode=$GestionBbCode;
        return $this->GestionBbCode;
    }

    public function getGestionBbCode()
    {
        if(empty(self::$GetGestionBbCode))
        {
            self::$GetGestionBbCode=$this->setGestionBbCode(new GestionBbCode);
        }
        return self::$GetGestionBbCode;
    }

    public function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    private function bbcode_include($formulaire,$champsReception)
    {
        $langueAbrege=self::languageCountryAbbreviated();
        return $this->getGestionBbCode()->bbcode_include($langueAbrege,$formulaire,$champsReception,$this->racine);
    }
    
    public function setBegin($debut)
    {
        $this->debut=$debut;
    }

    public function getBegin()
    {
        return $this->debut;
    }

    public function setEnd($end)
    {
        $this->end=$end;
    }

    public function setCategorie($categorie)
    {
        $this->categorie=$categorie;
    }

    public function setPageActuelle($currentPage)
    {
        $this->currentPage=$currentPage;
    }

    public function setTraductionStatiquePages($traductionStatique)
    {
        $traductionStatique = $this->traduction_statique_pages[$this->langageCountryAbbreviated];
        $this->traductionStatique = $traductionStatique;
    }
    
    private function setNumberingManagement(NumberingManagementInterface $NumberingManagement)
    {
        $this->NumberingManagement=$NumberingManagement;
        return $this->NumberingManagement;
    }

    private function getNumberingManagement()
    {
        return self::setNumberingManagement(new NumberingManagement);
    }
    
    public function mini()
    {
        return $this->getNumberingManagement()->mini($this->currentPage);
    }

    public function maxi()
    {
        return $this->getNumberingManagement()->maxi($this->currentPage);
    }

    public function previous()
    {
        return $this->getNumberingManagement()->previous($this->currentPage);
    }

    public function next()
    {
        return $this->getNumberingManagement()->next($this->currentPage);
    }

    public function submitPrevious()
    {
        return $this->getNumberingManagement()->submitPrevious();
    }
    
    public function submitNext()
    {
        return $this->getNumberingManagement()->submitNext();
    }
    
    public function numberShowPages($nb)
    {
        return $this->getNumberingManagement()->numberShowPages($nb,$this->numberShow);
    }

    public function valueBegin()
    {
        return $this->begin = $this->getNumberingManagement()->valueBegin($this->currentPage,$this->numberShow);
    }

    public function valueEnd()
    {
        return $this->end = $this->getNumberingManagement()->valueEnd($this->currentPage,$this->numberShow);
    }
}