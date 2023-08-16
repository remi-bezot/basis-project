<?php
declare(strict_types=1);

namespace Core\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class MetaDataManagerMixte implements MetaDataManagerMixteInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    private static $verificationUrlPrepare;
    private static $verificationUrlCreatingPrepare;
    private static $checkHomePagePrepare;

    private function verificationUrlPrepare()
    {
        if(empty(self::$verificationUrlPrepare))
        {
            self::$verificationUrlPrepare = self::getDbInstance()->prepare('SELECT COUNT(*)
            FROM donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url AND donnees_structure_home <> :home');
        }
        return self::$verificationUrlPrepare;
    }

    public function verificationUrlExecute($var_titre_url)
    {
        $home = 1;
        $verificationUrlPrepare=self::verificationUrlPrepare();

        $attributes = array(
            'donnees_structure_url'=>$var_titre_url,
            'home'=>$home
            );

        $nb_total = self::execute($verificationUrlPrepare,$attributes,'');

        return $nb_total;
    }
    
    private function verificationUrlCreatingPrepare()
    {
        if(empty(self::$verificationUrlCreatingPrepare))
        {
            self::$verificationUrlCreatingPrepare = self::getDbInstance()->prepare('SELECT COUNT(*)
            FROM donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url');
        }
        return self::$verificationUrlCreatingPrepare;
    }

    public function verificationUrlCreatingExecute($var_titre_url)
    {
        $verificationUrlCreatingPrepare=self::verificationUrlCreatingPrepare();

        $attributes = array(
            'donnees_structure_url'=>$var_titre_url
            );

        $nb_total = self::execute($verificationUrlCreatingPrepare,$attributes,'');
        //$nb_total = self::getDbInstance()->rowCount($plugins_verif);
        return $nb_total;
    }
    
    private function checkHomePagePrepare()
    {
        if(empty(self::$checkHomePagePrepare))
        {
            self::$checkHomePagePrepare = self::getDbInstance()->prepare('SELECT donnees_structure_home,
            pays_langues_defaut, COUNT(donnees_structure_id) AS count
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_groupe = :donnees_structure_groupe AND donnees_structure_langue_pays=:donnees_structure_langue_pays');
        }
        return self::$checkHomePagePrepare;
    }

    public function checkHomePageExecute($groupe)
    {
        $countryLanguageAbbreviated=self::countryLanguageAbbreviated();
        $checkHomePagePrepare=self::checkHomePagePrepare();

        $attributes = array(
            'donnees_structure_groupe'=>$groupe,
            'donnees_structure_langue_pays'=>$countryLanguageAbbreviated
            );

        $nb_total = self::execute($checkHomePagePrepare,$attributes);
        return $nb_total;
    }
}