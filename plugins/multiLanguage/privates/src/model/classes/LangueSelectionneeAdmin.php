<?php
declare(strict_types=1);
namespace Plugins\multiLanguage\privates\src\model\classes ;

use Plugins\multiLanguage\privates\src\modelManager\interfaces\LangueSelectionneeAdminManagerInterface ;
use Plugins\multiLanguage\privates\src\modelManager\classes\LangueSelectionneeAdminManager ;
use Plugins\multiLanguage\hybrid\src\model\classes\LangueSelectionnee ;

class LangueSelectionneeAdmin extends LangueSelectionnee
{
    private $languageSelectedAdminManager;

    private function setLangueSelectionneeAdminManager(LangueSelectionneeAdminManagerInterface $languageSelectedManager)
    {
        $this->languageSelectedAdminManager=$languageSelectedAdminManager;
        return $this->languageSelectedAdminManager;
    }

    private function getLangueSelectionneeAdminManager()
    {
        return self::setLangueSelectionneeAdminManager(new LangueSelectionneeAdminManager);
    }

    public function languageSelectedFormAdmin()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,3],
            [$langageCountryAbbreviated,4],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="languagesForm">'.$this->arrays[0].' :</label>

        <select id="languagesForm" name="languagesForm">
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

    public function countriesSelectedFormAdmin()
    {
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,1],
            [$langageCountryAbbreviated,2],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="countriesForm">'.$this->arrays[0].' : </label>
        <select id="countriesForm" name = "countriesForm">
        <option value="">--'.$this->arrays[1].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option name = "countriesFormOp" value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
    
    public function languagesTranslationInterface()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,2],
            [$langageCountryAbbreviated,4],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="languagesTranslationInterface">'.$this->arrays[0].' :</label>
        <select name = "languagesTranslationInterface" id="languagesTranslationInterface">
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

    public function countriesTranslationInterface()
    {
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,7],
            [$langageCountryAbbreviated,8],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="countriesTranslationInterface">'.$this->arrays[0].' : </label>

        <select name = "countriesTranslationInterface" id="countriesTranslationInterface">
        <option value="">--'.$this->arrays[1].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
    
    public function languageTranslationForm()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesTraductionManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,2],
            [$langageCountryAbbreviated,4],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="languagesTranslationForm">'.$this->arrays[0].' :</label>
        <select name = "languagesTranslationForm" id="languagesTranslationForm">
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

    public function CountriesTranslationForm()
    {
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::languageCountryAbbreviated();
        $wordArray=[
            [$langageCountryAbbreviated,7],
            [$langageCountryAbbreviated,8],
        ];
        parent::constructArray($wordArray);
        $return = '<label for="countriesTranslationForm">'.$this->arrays[0].' : </label>

        <select name = "countriesTranslationForm" id="countriesTranslationForm">
        <option value="">--'.$this->arrays[1].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $datas) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($arrayLangages[$datas->pays_langues_pays]))
            {
                $return .= '<option value="'.$datas->pays_abrege.'">'.$datas->pays_nom.'</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
}