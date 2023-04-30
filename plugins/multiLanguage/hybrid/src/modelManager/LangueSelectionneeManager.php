<?php
declare(strict_types=1);
namespace StructureBase\mixte\classesManager ;

interface LangueSelectionneeManagerInterface
{
    public function langueSelectionneeNb($debut_url);
}

class LangueSelectionneeManager implements LangueSelectionneeManagerInterface
{
    private int $pays_langues_defaut = 1;
    private int $etat = 1;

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

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;

        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    private function langeSelectionneeDefautPrepare()
    {
        if(empty(self::$langue_region_defaut))
        {
        $db = PDO2::getInstance();

        self::$langue_region_defaut = $db->prepare('SELECT pays_langues_id,pays_langues_abrege FROM pays_langues
        WHERE pays_langues_defaut = :pays_langues_defaut');
        }
        return self::$langue_region_defaut;
    }

    private function langueSelectionneeDefautResultat()
    {
        $langue_region_defaut = self::langeSelectionneeDefautPrepare();
        $langue_region_defaut->bindParam(':pays_langues_defaut', $this->pays_langues_defaut, PDO::PARAM_INT);

        $langue_region_defaut->execute();

        $langue_region_defaut_d = $langue_region_defaut->fetch(PDO::FETCH_ASSOC);

        $langue_region_defaut->closeCursor();

        return $langue_region_defaut_d;
    }

    private function langueSelectionneeValeurAttribueePrepare()
    {
        if(empty(self::$select_langues_pays))
        {
            $db = PDO2::getInstance();

            self::$select_langues_pays = $db->prepare('SELECT pays_langues_id,pays_langues_abrege FROM pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$select_langues_pays;
    }

    private function langueSelectionneeValeurAttribuee($debut_url)
    {
        $select_langues_pays = self::langueSelectionneeValeurAttribueePrepare();
        $select_langues_pays->bindParam(':pays_langues_abrege', $debut_url, PDO::PARAM_STR);

        $select_langues_pays->execute();
        unset($debut_url);

        $select_langues_pays_do = $select_langues_pays->fetch(PDO::FETCH_ASSOC);

        $select_langues_pays->closeCursor();

        return $select_langues_pays_do;
    }

    public function langueSelectionneePaysLanguesAbregeManager()
    {
        $langue_region_defaut_d = self::langueSelectionneeDefautResultat();
        $pays_langues_abrege = $langue_region_defaut_d['pays_langues_abrege'];
        return $pays_langues_abrege;
    }

    public function langueSelectionneePaysLanguesIdManager()
    {
        $langue_region_defaut_d = self::langueSelectionneeDefautResultat();
        $pays_langues_id = $langue_region_defaut_d['pays_langues_id'];
        return $pays_langues_id;
    }

    private function langueSelectionneeFormulairesTraductionManagerPrepare()
    {
        if(empty(self::$langueTraductionManagerPrepare))
        {
            self::$langueTraductionManagerPrepare = self::getDbInstance()->prepare('SELECT pays_langues_langue,langues_abrege,langues_nom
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
            'langues_etat'=>$this->etat,
            'group'=>$group,
            'home'=>$un
            );

        $langueManager = self::getDbInstance()->execute($langueTraductionManagerPrepare,$attributes);

        return $langueManager;
    }

    private function langueSelectionneeFormulairesManagerPrepare()
    {
        if(empty(self::$langueManagerPrepare))
        {
            self::$langueManagerPrepare = self::getDbInstance()->prepare('SELECT pays_langues_langue,langues_abrege,langues_nom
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
            'langues_etat'=>$this->etat,
            );

        $langueManager = self::getDbInstance()->execute($langueManagerPrepare,$attributes);

        return $langueManager;
    }

    private function paysSelectionneeFormulairesManagerPrepare()
    {
        if(empty(self::$paysManagerPrepare))
        {
            self::$paysManagerPrepare = self::getDbInstance()->prepare('SELECT pays_langues_pays,pays_abrege,pays_nom FROM pays_langues
            LEFT JOIN pays ON pays_langues_pays = pays_id
            WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat');
        }
        return self::$paysManagerPrepare;
    }

    public function paysSelectionneeFormulairesManager()
    {
        $paysManagerPrepare=self::paysSelectionneeFormulairesManagerPrepare();

        $attributes = array(
            'pays_etat'=>$this->etat,
            );

        $paysManager = self::getDbInstance()->execute($paysManagerPrepare,$attributes);

        return $paysManager;
    }
    
    private function paysSelectionneeFormulairesTraductionManagerPrepare()
    {
        if(empty(self::$paysTraductionManagerPrepare))
        {
            self::$paysTraductionManagerPrepare = self::getDbInstance()->prepare('SELECT pays_langues_pays,pays_abrege,pays_nom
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
            'pays_etat'=>$this->etat,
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
            $db = PDO2::getInstance();

            self::$verification_langue_url = $db->prepare('SELECT pays_langues_abrege FROM pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$verification_langue_url;
    }

    public function langueSelectionneeNb($debut_url)
    {
        $verification_langue_url = self::langueSelectionneeNbPrepare();

        $verification_langue_url->bindParam(':pays_langues_abrege', $debut_url, PDO::PARAM_STR);

        $verification_langue_url->execute();
        unset($debut_url);
        $nb_pays_langue = $verification_langue_url->rowCount();
        $verification_langue_url->closeCursor();

        return $nb_pays_langue;
    }
}
?>