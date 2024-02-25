<?php

declare(strict_types=1);

namespace Plugins\website\model\modelManager\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;
use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;

class PagesManager implements PagesManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitleInterface;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $articlesPagesManagerPrepare;

    private function managementUrlTitleInterface(\Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface $ManagementUrlTitleInterface)
    {
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
        return $this->ManagementUrlTitleInterface;
    }

    protected function managementUrlTitleAssignment()
    {
        return self::managementUrlTitleInterface(new \Core\model\modelSendDatasController\classes\ManagementUrlTitle);
    }

    public function urlTitle()
    {
        return self::managementUrlTitleAssignment()->urlTitle();
    }

    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = self::getDbInstance()->prepare('SELECT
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
        $extraitArticlesAccueilManagerPrepare = self::extraitArticlesAccueilManagerPrepare();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes = array(
            'donnees_structure_url' => '',
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $affichageExtraitArticlesAccueilManager = self::execute($extraitArticlesAccueilManagerPrepare, $attributes);
        return $affichageExtraitArticlesAccueilManager;
    }

    private function articlesPagesManagerPrepare()
    {
        if (empty(self::$articlesPagesManagerPrepare)) {
            self::$articlesPagesManagerPrepare = self::getDbInstance()->prepare('SELECT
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
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $urlTitle = self::urlTitle();
        $attributes = array(
            'donnees_structure_url' => $urlTitle,
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $articlesPagesCommentairesManager = self::execute($articlesPagesManagerPrepare, $attributes);
        return $articlesPagesCommentairesManager;
    }
    
    public function test()
    {
        return "testok";
    }
}