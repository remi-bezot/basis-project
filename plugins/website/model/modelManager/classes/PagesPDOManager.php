<?php

declare(strict_types=1);

namespace Plugins\website\model\modelManager\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;
use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;

class PagesPDOManager implements PagesManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitleInterface;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $articlesPagesManagerPrepare;

    public function __construct($ManagementUrlTitleInterface)
    {
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
    }

    private function urlTitle()
    {
        return $this->ManagementUrlTitleInterface->urlTitle();
    }

    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = $this->getDbInstance()->prepare('SELECT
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
        $extraitArticlesAccueilManagerPrepare = $this->extraitArticlesAccueilManagerPrepare();
        $countryLanguageAbbreviated = $this->countryLanguageAbbreviated();
        $attributes = array(
            'donnees_structure_url' => '',
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $affichageExtraitArticlesAccueilManager = $this->execute($extraitArticlesAccueilManagerPrepare, $attributes);
        return $affichageExtraitArticlesAccueilManager;
    }

    private function articlesPagesManagerPrepare()
    {
        if (empty(self::$articlesPagesManagerPrepare)) {
            self::$articlesPagesManagerPrepare = $this->getDbInstance()->prepare('SELECT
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
        $articlesPagesManagerPrepare = $this->articlesPagesManagerPrepare();
        $countryLanguageAbbreviated = $this->countryLanguageAbbreviated();
        $urlTitle = $this->urlTitle();

        $attributes = array(
            'donnees_structure_url' => $urlTitle,
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $articlesPagesCommentairesManager = $this->execute($articlesPagesManagerPrepare, $attributes);
        return $articlesPagesCommentairesManager;
    }
}