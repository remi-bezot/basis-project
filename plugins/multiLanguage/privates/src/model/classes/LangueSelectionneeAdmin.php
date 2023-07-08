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

    public function langueSelectionneeFormulaireAdmin()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        $wordArray=[
            [$this->postLanguageCountry,3],
            [$this->postLanguageCountry,4],
        ];
        parent::constructArray($wordArray);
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

    public function paysSelectionneeFormulaireAdmin()
    {
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $wordArray=[
            [$this->postLanguageCountry,1],
            [$this->postLanguageCountry,2],
        ];
        parent::constructArray($wordArray);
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
    
    public function langueSelectionneeTraductionAdmin()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        
        $wordArray=[
            [$this->postLanguageCountry,2],
            [$this->postLanguageCountry,4],
        ];
        parent::constructArray($wordArray);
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
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $wordArray=[
            [$this->postLanguageCountry,7],
            [$this->postLanguageCountry,8],
        ];
        parent::constructArray($wordArray);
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
}