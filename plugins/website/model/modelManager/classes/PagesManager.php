<?php

declare(strict_types=1);

namespace Plugins\website\model\modelManager\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;
//use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class PagesManager implements PagesManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private $CountryLanguageInterface;
    private $ManagementUrlTitleInterface;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $articlesPagesManagerPrepare;
    private $urlTitle;
    private $countryLanguageAbbreviated;
    private $db;

    public function __construct(
            ManagementUrlTitleInterface $ManagementUrlTitleInterface,
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
    )
    {
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }

    private function urlTitle()
    {
        $this->urlTitle = $this->ManagementUrlTitleInterface->urlTitle();
    }
    
    private function countryLanguageAbbreviated()
    {
        $this->countryLanguageAbbreviated = $this->CountryLanguageInterface->countryLanguageAbbreviated();
    }

    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,pages_title,pages_message,
            pays_langues_abrege
            FROM donnees_structure
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url AND pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$extraitArticlesAccueilManagerPrepare;
    }

    public function extraitArticlesAccueilManager()
    {
        $this->countryLanguageAbbreviated();
        $extraitArticlesAccueilManagerPrepare = self::extraitArticlesAccueilManagerPrepare();
        
        $attributes = array(
            'donnees_structure_url' => '',
            'pays_langues_abrege' => $this->countryLanguageAbbreviated
        );
        $affichageExtraitArticlesAccueilManager = $this->db->execute($extraitArticlesAccueilManagerPrepare, $attributes);
        return $affichageExtraitArticlesAccueilManager;
    }

    private function articlesPagesManagerPrepare()
    {
        if (empty(self::$articlesPagesManagerPrepare)) {
            self::$articlesPagesManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,pages_title,pages_message,
            pays_langues_abrege
            FROM donnees_structure
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url AND pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$articlesPagesManagerPrepare;
    }

    public function articlesPagesManager()
    {
        $articlesPagesManagerPrepare = self::articlesPagesManagerPrepare();
        $this->countryLanguageAbbreviated();
        $this->urlTitle();
        $attributes = array(
            'donnees_structure_url' => $this->urlTitle,
            'pays_langues_abrege' => $this->countryLanguageAbbreviated
        );
        $articlesPagesCommentairesManager = $this->db->execute($articlesPagesManagerPrepare, $attributes);
        return $articlesPagesCommentairesManager;
    }

    public function test()
    {
        return "testok";
    }
}