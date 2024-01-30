<?php

declare(strict_types=1);

namespace Core\hybrid\src\modelManager\classes;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;
use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;

class MetaDataManagerMixte implements MetaDataManagerMixteInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private static $checkUrlAddManagerPrepare;
    private static $checkUrlManagerPrepare;
    private static $checkHomePageManagerPrepare;

    private function checkUrlAddManagerPrepare()
    {
        if (empty(self::$checkUrlAddManagerPrepare)) {
            self::$checkUrlAddManagerPrepare = self::getDbInstance()->prepare('SELECT COUNT(*)
            FROM donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url AND donnees_structure_home <> :home');
        }
        return self::$checkUrlAddManagerPrepare;
    }

    public function checkUrlAddManager($urlTitle)
    {
        $home = 1;
        $checkUrlAddManagerPrepare = self::checkUrlAddManagerPrepare();
        $attributes = array(
            'donnees_structure_url' => $urlTitle,
            'home' => $home
        );
        $checkUrlAddManager = self::execute($checkUrlAddManagerPrepare, $attributes, '');
        return $checkUrlAddManager;
    }

    private function checkUrlManagerPrepare()
    {
        if (empty(self::$checkUrlManagerPrepare)) {
            self::$checkUrlManagerPrepare = self::getDbInstance()->prepare('SELECT COUNT(*)
            FROM donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url');
        }
        return self::$checkUrlManagerPrepare;
    }

    public function checkUrlManager($urlTitle)
    {
        $checkUrlManagerPrepare = self::checkUrlManagerPrepare();
        $attributes = array(
            'donnees_structure_url' => $urlTitle
        );
        $checkUrlManager = self::execute($checkUrlManagerPrepare, $attributes, '');
        return $checkUrlManager;
    }

    private function checkHomePageManagerPrepare()
    {
        if (empty(self::$checkHomePageManagerPrepare)) {
            self::$checkHomePageManagerPrepare = self::getDbInstance()->prepare('SELECT donnees_structure_home,
            pays_langues_defaut, COUNT(donnees_structure_id) AS count
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_groupe = :donnees_structure_groupe AND donnees_structure_langue_pays=:donnees_structure_langue_pays');
        }
        return self::$checkHomePageManagerPrepare;
    }

    public function checkHomePageManager($group)
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $checkHomePageManagerPrepare = self::checkHomePageManagerPrepare();
        $attributes = array(
            'donnees_structure_groupe' => $group,
            'donnees_structure_langue_pays' => $countryLanguageAbbreviated
        );
        $checkHomePageManager = self::execute($checkHomePageManagerPrepare, $attributes);
        return $checkHomePageManager;
    }
}