<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

class LangueSelectionnee implements LangueSelectionneeInterface
{
    private $languageSelectedManager;
    private $array;
    private $postUrl;

    public function __construct()
    {
    }
    
    public function setTableau($array)
    {
        $this->array=$array;
    }

    public function setPostUrl($postUrl)
    {
        $this->postUrl=$postUrl;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }

    private function setLangueSelectionneeManager(LangueSelectionneeManagerInterface $languageSelectedManager)
    {
        $this->languageSelectedManager=$languageSelectedManager;
        return $this->languageSelectedManager;
    }

    private function getLangueSelectionneeManager()
    {
        return self::setLangueSelectionneeManager(new LangueSelectionneeManager);
    }

    public function setPaysLanguesAbrege()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneePaysLanguesAbregeManager();
    }

    public function setPaysLanguesId()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneePaysLanguesIdManager();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesManager();
    }

    public function setlangueSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesManager();
    }

    public function setpaysSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesTraductionManager($this->group);
    }

    public function langueSelectionneePaysLanguesAbregeDisplay()
    {
        $countryLangageAbbreviated = self::setPaysLanguesAbrege();

        return $countryLangageAbbreviated;
    }

    public function langueSelectionneePaysLanguesIdDisplay()
    {
        $countryLangageId = self::setPaysLanguesId();

        return $countryLangageId;
    }

    public function langueSelectionneeFormulaire()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();

        $return = '<label for="langues_formulaires">'.$this->array[$this->postUrl][3].' :</label>

        <select id="langues_formulaires" name="langues_formulaires">
        <option value="">--'.$this->array[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $datas)
        {
            if(empty($arrayLangages[$datas->pays_langues_langue]))
            {
                $return .= '<option value="'.$datas->langues_abrege.'">'.$datas->langues_nom.'</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function paysSelectionneeFormulaire()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesManager();

        $return = '<label for="pays_formulaires">'.$this->array[$this->postUrl][1].' : </label>

        <select id="pays_formulaires" name = "pays_formulaires">
        <option value="">--'.$this->array[$this->postUrl][2].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option name = "pays_select_formulaires" value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function langueSelectionneeTraduction()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();

        $return = '<label for="langues">'.$this->array[$this->postUrl][2].' :</label>

        <select id="langues">
        <option value="">--'.$this->array[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $datas)
        {
            if(empty($arrayLangages[$datas->pays_langues_langue]))
            {
                $return .= '<option value="'.$datas->langues_abrege.'">'.$datas->langues_nom.'</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function paysSelectionneeTraduction()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesManager();

        $return = '<label for="pays">'.$this->array[$this->postUrl][7].' : </label>

        <select id="pays">
        <option value="">--'.$this->array[$this->postUrl][8].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option name = "pays_select" value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
    
    public function langueSelectionneeFormulaireTraduction()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesTraductionManager();

        $return = '<label for="languesFormulaireTraduction">'.$this->array[$this->postUrl][3].' :</label>

        <select id="languesFormulaireTraduction" name = "languesTraduction">
        <option value="">--'.$this->array[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $datas)
        {
            if(empty($arrayLangages[$datas->pays_langues_langue]))
            {
                $return .= '<option value="'.$datas->langues_abrege.'">'.$datas->langues_nom.'</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function paysSelectionneeFormulaireTraduction()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesTraductionManager();

        $return = '<label for="paysFormulaireTraduction">'.$this->array[$this->postUrl][1].' : </label>

        <select id="paysFormulaireTraduction" name = "paysTraduction">
        <option value="">--'.$this->array[$this->postUrl][2].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option name = "pays_select" value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
}