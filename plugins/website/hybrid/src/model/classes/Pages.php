<?php
declare(strict_types=1);

namespace Plugins\website\hybrid\src\model\classes ;

use \Plugins\website\hybrid\src\modelManager\interfaces\PagesManagerInterface ;
use \Plugins\website\hybrid\src\modelManager\classes\PagesManager ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\publics\src\model\interfaces\FormatageTextesInterface ;
use \Core\publics\src\model\classes\FormatageTextes ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\traits\NumberingManagementTrait ;

class Pages
{
    use CountryLanguageTrait,NumberingManagementTrait;

    private $pagesManager;
    private $FormatageTextes;
    private $GestionBbCode;

    private static $GetGestionBbCode;

    protected $numberPages;
    protected $suivant_lien='';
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

    public function setSuivantLien($suivant_lien)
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

    public function setUrlTitle($titre_url)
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

    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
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

    protected function bbcode_include($formulaire,$champsReception)
    {
        $langueAbrege=self::CountryLanguageAbbreviated();
        return $this->getGestionBbCode()->bbcode_include($langueAbrege,$formulaire,$champsReception,$this->racine);
    }

    public function setTraductionStatiquePages($traductionStatique)
    {
        //$traductionStatique = $this->traduction_statique_pages[$this->langageCountryAbbreviated];
        $this->traductionStatique = $traductionStatique;
    }
}