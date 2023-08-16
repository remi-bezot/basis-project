<?php
declare(strict_types=1);
namespace Plugins\multiLanguage\publics\src\model\classes ;

use LangueSelectionneePublicManagerInterface ;
use Plugins\multiLanguage\publics\src\modelManager\classes\LangueSelectionneePublicManager ;

class CountryLanguage extends \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage implements \Plugins\multiLanguage\publics\src\model\interfaces\CountryLanguageInterface
{    
    public function __construct()
    {
    }

    private function countryLanguageManager(\Plugins\multiLanguage\publics\src\modelManager\interfaces\CountryLanguageManagerInterface $countryLanguageManager)
    {
        $this->countryLanguageManager=$countryLanguageManager;
        return $this->countryLanguageManager;
    }

    private function countryLanguageManagerAllocation()
    {
        return self::setLangueSelectionneePublicManager(new LangueSelectionneePublicManager);
    }

    public function langueSelectionneeTraductionPublic()
    {
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        
        $wordArray=[
            [$langageCountryAbbreviated,3],
            [$langageCountryAbbreviated,4],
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

    public function paysSelectionneeTraductionPublic()
    {
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $wordArray=[
            [$langageCountryAbbreviated,1],
            [$langageCountryAbbreviated,2],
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