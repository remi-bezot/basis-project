<?php

declare(strict_types=1);

namespace Plugins\website\hybrid\src\model\classes;

use \Plugins\website\hybrid\src\modelManager\interfaces\PagesManagerInterface;
use \Plugins\website\hybrid\src\modelManager\classes\PagesManager;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;
use \Core\publics\src\model\interfaces\FormatingTextInterface;
use \Core\publics\src\model\classes\FormatingText;
use \Core\hybrid\src\model\interfaces\ManagementBbCodeInterface;
use \Core\hybrid\src\model\classes\ManagementBbCode;
use \Core\hybrid\src\model\traits\NumberingManagementTrait;

class Pages
{
    use CountryLanguageTrait;
    use NumberingManagementTrait;
    
    private $pagesManager;
    private $FormatingText;
    private $GestionBbCode;
    private static $GetGestionBbCode;
    protected $numberPages;
    protected $suivant_lien = '';
    protected $precedent_lien = '';
    protected $titre_url;
    protected $langageCountryAbbreviated;
    protected int $precedent;
    protected int $suivant;
    private $donneesStructureId;
    private $group;
    protected $currentPage;
    protected $numberShow = 2;
    protected $traductionStatique;
    protected $pagesId;
    protected $pluginId;
    protected $action;
    protected $sousAction;
    protected $post;
    protected $racine;
    protected $debut;
    protected $end;
    protected $categorie;

    public function __construct()
    {
        
    }

    //debut setters
    public function setSuivantLien($suivant_lien)
    {
        $this->suivant_lien = $suivant_lien;
    }

    public function setPrecedent($precedent)
    {
        $this->precedent = $precedent;
    }

    public function setSuivant($suivant)
    {
        $this->suivant = $suivant;
    }

    public function setUrlTitle($titre_url)
    {
        $this->titre_url = $titre_url;
    }

    public function setCountryLanguageAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated = $langageCountryAbbreviated;
    }

    public function setPagesId($pagesId)
    {
        $this->pagesId = $pagesId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId = $donneesStructureId;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    public function setAction($action)
    {
        $this->action = $action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction = $sousAction;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setRacine($racine)
    {
        $this->racine = $racine;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    public function setBegin($debut)
    {
        $this->debut = $debut;
    }

    public function setEnd($end)
    {
        $this->end = $end;
    }

    public function setCategorie($categorie)
    {
        $this->categorie = $categorie;
    }

    //fin setters
    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setPagesManager(PagesManagerInterface $pagesManager)
    {
        $this->pagesManager = $pagesManager;
        return $this->pagesManager;
    }

    public function getPagesManager()
    {
        return self::setPagesManager(new PagesManager);
    }

    public function setExtraitPages()
    {
        return self::getPagesManager()->extraitPagesManager($this->langageCountryAbbreviated);
    }

    public function setPages()
    {
        return self::getPagesManager()->pagesManager();
    }

    public function setPagesAdmin()
    {
        return self::getPagesManager()->pagesManagerAdmin($this->langageCountryAbbreviated, $this->pluginId);
    }

    public function setGestionPagesAdmin()
    {
        return self::getPagesManager()->gestionPagesAdminManager($this->pagesId);
    }

    public function setGestionArticlesTraductionBlogAdmin()
    {
        return self::getPagesManager()->gestionTraductionPagesAdminManager($this->pagesId);
    }

    private function formatingText(FormatingTextInterface $FormatingText)
    {
        $this->FormatingText = $FormatingText;
        return $this->FormatingText;
    }

    public function formatingTextAllocation()
    {
        return $this->formatingText(new FormatingText);
    }

    public function ajoutCode($texte)
    {
        return $this->formatingTextAllocation()->traitementAjoutCode($texte);
    }

    public function setGestionBbCode(ManagementBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode = $GestionBbCode;
        return $this->GestionBbCode;
    }

    public function getGestionBbCode()
    {
        if (empty(self::$GetGestionBbCode)) {
            self::$GetGestionBbCode = $this->setGestionBbCode(new ManagementBbCode);
        }
        return self::$GetGestionBbCode;
    }

    public function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    protected function bbcode_include($formulaire, $champsReception)
    {
        $langueAbrege = self::CountryLanguageAbbreviated();
        return $this->getGestionBbCode()->bbcodeInclude($langueAbrege, $formulaire, $champsReception, $this->racine);
    }

    public function setTraductionStatiquePages($traductionStatique)
    {
        //$traductionStatique = $this->traduction_statique_pages[$this->langageCountryAbbreviated];
        $this->traductionStatique = $traductionStatique;
    }
}