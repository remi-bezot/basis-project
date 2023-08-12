<?php
declare(strict_types=1);

namespace Plugins\multiLanguage\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\hybrid\src\model\interfaces\GestionUrlLanguesInterface ;
use \Core\hybrid\src\model\classes\GestionUrlLangues ;

use \Plugins\multiLanguage\hybrid\src\modelManager\interfaces\LangueSelectionneeManagerInterface ;

class LangueSelectionneeManager implements LangueSelectionneeManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private int $valueCountryLanguageDefault = 1;
    private int $status = 1;

    private static $langue_region_defaut;
    private static $verification_langue_url;
    private static $select_langues_pays;
    private static $langueManagerPrepare;
    private static $paysManagerPrepare;
    private static $langueTraductionManagerPrepare;
    private static $paysTraductionManagerPrepare;

    public function __construct()
    {
    }

    private function gestionUrlCountryLanguageInterface(GestionUrlLanguesInterface $gestionUrlLangues)
    {
        $this->gestionUrlLangues=$gestionUrlLangues;
        return $this->gestionUrlLangues;
    }
    
    protected function gestionUrlCountryLanguage()
    {
        return self::gestionUrlCountryLanguageInterface(new GestionUrlLangues);
    }
    
    protected function languageCountryPart()
    {
        return self::gestionUrlCountryLanguage()->languageCountryPart();
    }

    private function langeSelectionneeDefautPrepare()
    {
        if(empty(self::$langue_region_defaut))
        {
            self::$langue_region_defaut = self::getDbInstance()->prepare('SELECT
                pays_langues_id,pays_langues_abrege,
                (SELECT COUNT(pays_langues_id) FROM pays_langues
                WHERE pays_langues_defaut = :pays_langues_defaut) AS count
                FROM pays_langues
                WHERE pays_langues_defaut = :pays_langues_defaut');
        }
        return self::$langue_region_defaut;
    }

    public function langueSelectionneeDefautResultat()
    {
        $langue_region_defaut = self::langeSelectionneeDefautPrepare();
        
        $attributes = array(
            'pays_langues_defaut'=>$this->valueCountryLanguageDefault
            );

        $langue_region_defaut_d = self::getDbInstance()->execute($langue_region_defaut,$attributes,1);

        return $langue_region_defaut_d;
    }

    private function langueSelectionneeValeurAttribueePrepare()
    {
        if(empty(self::$select_langues_pays))
        {
            self::$select_langues_pays = self::getDbInstance()->prepare('SELECT
                pays_langues_id,pays_langues_abrege,
                (SELECT COUNT(pays_langues_id) FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege) AS count
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$select_langues_pays;
    }

    public function langueSelectionneeValeurAttribueeManager()
    {
        $select_langues_pays = self::langueSelectionneeValeurAttribueePrepare();

        $attributes = array(
            'pays_langues_abrege'=>self::languageCountryPart()
            );

        $select_langues_pays_do = self::getDbInstance()->execute($select_langues_pays,$attributes,1);

        return $select_langues_pays_do;
    }

    public function langueSelectionneePaysLanguesAbregeManager()
    {
        $langue_region_defaut_d = self::langueSelectionneeDefautResultat();
        $pays_langues_abrege = $langue_region_defaut_d['pays_langues_abrege'];
        //$pays_langues_abrege = 'fr-FR';
        return $pays_langues_abrege;
    }

    public function langueSelectionneePaysLanguesIdManager()
    {
        $langue_region_defaut_d = self::langueSelectionneeDefautResultat();
        $pays_langues_id = $langue_region_defaut_d['pays_langues_id'];
        //$pays_langues_id = 1;
        return $pays_langues_id;
    }

    private function langueSelectionneeFormulairesManagerPrepare()
    {
        if(empty(self::$langueManagerPrepare))
        {
            self::$langueManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_langue,
                langues_abrege,langues_nom
                FROM pays_langues
                LEFT JOIN langues ON pays_langues_langue = langues_id
                WHERE langues_etat = :langues_etat AND pays_langues_etat = :langues_etat');
        }
        return self::$langueManagerPrepare;
    }

    public function langueSelectionneeFormulairesManager()
    {
        $langueManagerPrepare=self::langueSelectionneeFormulairesManagerPrepare();

        $attributes = array(
            'langues_etat'=>$this->status,
            );

        $langueManager = self::getDbInstance()->execute($langueManagerPrepare,$attributes);

        return $langueManager;
    }

    private function paysSelectionneeFormulairesManagerPrepare()
    {
        if(empty(self::$paysManagerPrepare))
        {
            self::$paysManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_pays,pays_abrege,pays_nom
                FROM pays_langues
                LEFT JOIN pays ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat');
        }
        return self::$paysManagerPrepare;
    }

    public function paysSelectionneeFormulairesManager()
    {
        $paysManagerPrepare=self::paysSelectionneeFormulairesManagerPrepare();

        $attributes = array(
            'pays_etat'=>$this->status,
            );

        $paysManager = self::getDbInstance()->execute($paysManagerPrepare,$attributes);

        return $paysManager;
    }
    
        private function langueSelectionneeFormulairesTraductionManagerPrepare()
    {
        if(empty(self::$langueTraductionManagerPrepare))
        {
            self::$langueTraductionManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_langue,langues_abrege,langues_nom
                FROM pays_langues
                LEFT JOIN langues ON pays_langues_langue = langues_id
                WHERE langues_etat = :langues_etat AND pays_langues_etat = :langues_etat AND
                pays_langues_id NOT IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_groupe = :group)
                AND pays_langues_id IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_home=:home)');
        }
        return self::$langueTraductionManagerPrepare;
    }

    public function langueSelectionneeFormulairesTraductionManager($group)
    {
        $langueTraductionManagerPrepare=self::langueSelectionneeFormulairesTraductionManagerPrepare();
        $un = 1;
        $attributes = array(
            'langues_etat'=>$this->status,
            'group'=>$group,
            'home'=>$un
            );

        $langueManager = self::getDbInstance()->execute($langueTraductionManagerPrepare,$attributes);

        return $langueManager;
    }
    
    private function paysSelectionneeFormulairesTraductionManagerPrepare()
    {
        if(empty(self::$paysTraductionManagerPrepare))
        {
            self::$paysTraductionManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_pays,
                pays_abrege,pays_nom
                FROM pays_langues
                LEFT JOIN pays ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat AND
                pays_langues_id NOT IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_groupe = :group)
                AND pays_langues_id IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_home=:home)');
        }
        return self::$paysTraductionManagerPrepare;
    }

    public function paysSelectionneeFormulairesTraductionManager($group)
    {
        $paysTraductionManagerPrepare=self::paysSelectionneeFormulairesTraductionManagerPrepare();
        $un = 1;
        $attributes = array(
            'pays_etat'=>$this->status,
            'group'=>$group,
            'home'=>$un
            );

        $paysManager = self::getDbInstance()->execute($paysTraductionManagerPrepare,$attributes);

        return $paysManager;
    }

    private function langueSelectionneeNbPrepare()
    {
        if(empty(self::$verification_langue_url))
        {
            self::$verification_langue_url = self::getDbInstance()->prepare('SELECT
                pays_langues_abrege
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$verification_langue_url;
    }

    public function langueSelectionneeNb($debut_url)
    {
        $verification_langue_url = self::langueSelectionneeNbPrepare();

        $attributes = array(
            'pays_langues_abrege'=>$debut_url,
            );

        $pays_langue = self::getDbInstance()->execute($verification_langue_url,$attributes);
        $nb_pays_langue = rowCount($pays_langue);
        return $nb_pays_langue;
    }
}