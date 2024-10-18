<?php

declare(strict_types=1);

namespace Plugins\website\model\modelManager\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;
use Core\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class PagesManager implements PagesManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private $CountryLanguageInterface;
    private static $homePageDatasPrepare;
    private static $articlesPagesManagerPrepare;
    private $countryLanguageAbbreviated;
    private $db;

    public function __construct(
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
    )
    {
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }

    private function countryLanguageAbbreviated()
    {
        $this->countryLanguageAbbreviated = $this->CountryLanguageInterface->countryLanguageAbbreviated();
    }

    private function homePageDatasPrepare()
    {
        if (empty(self::$homePageDatasPrepare)) {
            self::$homePageDatasPrepare = $this->db->prepare('SELECT
                donnees_structure_url,pages_title,pages_message,
            pays_langues_abrege
            FROM donnees_structure
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url AND pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$homePageDatasPrepare;
    }

    public function homePageDatas($countryLanguage)
    {
        $this->countryLanguageAbbreviated();
        $homePageDatasPrepare = $this->homePageDatasPrepare();

        $attributes = array(
            'donnees_structure_url' => '',
            'pays_langues_abrege' => $countryLanguage
        );
        $homePageDatas = $this->db->execute($homePageDatasPrepare, $attributes);
        return $homePageDatas;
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

    public function articlesPagesManager($slugName)
    {
        $articlesPagesManagerPrepare = self::articlesPagesManagerPrepare();
        $this->countryLanguageAbbreviated();
        $attributes = array(
            'donnees_structure_url' => $slugName,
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