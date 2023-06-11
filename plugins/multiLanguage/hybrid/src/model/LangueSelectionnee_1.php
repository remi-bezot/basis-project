<?php
declare(strict_types=1);
namespace Plugins\multiLanguage\hybrid\src\model ;

use Plugins\multiLanguage\hybrid\src\modelManager\LangueSelectionneeManagerInterface ;
use Plugins\multiLanguage\hybrid\src\modelManager\LangueSelectionneeManager ;

class LangueSelectionnee implements LangueSelectionneeInterface
{
    private $languageSelectedManager;
    protected $array;
    protected $postLanguageCountry;
    protected $arrays;
    protected $group;

    public function __construct()
    {
    }
    
    public function setTableau($array)
    {
        if(!is_array($array))
        {
            $array=array();
        }
        $this->array=$array;
    }

    public function setPostUrl($postLanguageCountry)
    {
        $this->postLanguageCountry=$postLanguageCountry;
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

    protected function setlangueSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesManager();
    }

    protected function setpaysSelectionneeFormulairesTraductionManager()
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

    protected function constructArray($wordArray)
    {
        foreach($wordArray as $wordDatas)
        {
            if(!empty($this->array[$wordDatas[0]][$wordDatas[1]]))
            {
                $array[] = $this->array[$wordDatas[0]][$wordDatas[1]];
            }
            else
            {
                $array[] = '';
            }
        }
        $this->arrays=$array;
        //return $array;
    }

    public function langueSelectionneeFormulaire()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();
        $wordArray=[
            [$this->postLanguageCountry,3],
            [$this->postLanguageCountry,4],
        ];
        self::constructArray($wordArray);
        $return = '<label for="langues_formulaires">'.$this->arrays[0].' :</label>

        <select id="langues_formulaires" name="langues_formulaires">
        <option value="">--'.$this->arrays[1].'--</option>';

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
        $wordArray=[
            [$this->postLanguageCountry,1],
            [$this->postLanguageCountry,2],
        ];
        self::constructArray($wordArray);
        $return = '<label for="pays_formulaires">'.$this->arrays[0].' : </label>
        <select id="pays_formulaires" name = "pays_formulaires">
        <option value="">--'.$this->arrays[1].'--</option>';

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
        
        $wordArray=[
            [$this->postLanguageCountry,3],
            [$this->postLanguageCountry,4],
        ];
        self::constructArray($wordArray);
        $return = '<label for="langues">'.$this->arrays[0].' :</label>
        <select id="langues">
        <option value="">--'.$this->arrays[1].'--</option>';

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
        $wordArray=[
            [$this->postLanguageCountry,1],
            [$this->postLanguageCountry,2],
        ];
        self::constructArray($wordArray);
        $return = '<label for="pays">'.$this->arrays[0].' : </label>

        <select id="pays">
        <option value="">--'.$this->arrays[1].'--</option>';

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
    
    public function langueSelectionneeTraductionAdmin()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();
        
        $wordArray=[
            [$this->postLanguageCountry,2],
            [$this->postLanguageCountry,4],
        ];
        self::constructArray($wordArray);
        $return = '<label for="langues">'.$this->arrays[0].' :</label>
        <select id="langues">
        <option value="">--'.$this->arrays[1].'--</option>';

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

    public function paysSelectionneeTraductionAdmin()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesManager();
        $wordArray=[
            [$this->postLanguageCountry,7],
            [$this->postLanguageCountry,8],
        ];
        self::constructArray($wordArray);
        $return = '<label for="pays">'.$this->arrays[0].' : </label>

        <select id="pays">
        <option value="">--'.$this->arrays[1].'--</option>';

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
        $wordArray=[
            [$this->postLanguageCountry,3],
            [$this->postLanguageCountry,4],
        ];
        self::constructArray($wordArray);
        $return = '<label for="languesFormulaireTraduction">'.$this->arrays[0].' :</label>

        <select id="languesFormulaireTraduction" name = "languesTraduction">
        <option value="">--'.$this->arrays[1].'--</option>';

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
        $wordArray=[
            [$this->postLanguageCountry,1],
            [$this->postLanguageCountry,2],
        ];
        self::constructArray($wordArray);
        $return = '<label for="paysFormulaireTraduction">'.$this->arrays[0].' : </label>

        <select id="paysFormulaireTraduction" name = "paysTraduction">
        <option value="">--'.$this->arrays[1].'--</option>';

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