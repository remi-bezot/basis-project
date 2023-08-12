<?php
declare(strict_types=1);
namespace Plugins\multiLanguage\publics\src\model\classes ;

use Plugins\multiLanguage\publics\src\modelManager\interfaces\LangueSelectionneePublicManagerInterface ;
use Plugins\multiLanguage\publics\src\modelManager\classes\LangueSelectionneePublicManager ;
use Plugins\multiLanguage\publics\src\model\interfaces\LangueSelectionneePublicInterface ;
use Plugins\multiLanguage\hybrid\src\model\classes\LangueSelectionnee ;

class LangueSelectionneePublic extends LangueSelectionnee implements LangueSelectionneePublicInterface
{
    private $languageSelectedPublicManager;
    
    public function __construct()
    {
        $this->countryLanguageAbbreviated=self::languageCountryAbbreviated();
    }

    private function setLangueSelectionneePublicManager(LangueSelectionneePublicManagerInterface $languageSelectedManager)
    {
        $this->languageSelectedPublicManager=$languageSelectedPublicManager;
        return $this->languageSelectedPublicManager;
    }

    private function getLangueSelectionneePublicManager()
    {
        return self::setLangueSelectionneePublicManager(new LangueSelectionneePublicManager);
    }

    public function langueSelectionneeTraductionPublic()
    {
        $langueSelectionneeFormulairesManager=parent::setlangueSelectionneeFormulairesManager();
        
        $wordArray=[
            [$this->countryLanguageAbbreviated,3],
            [$this->countryLanguageAbbreviated,4],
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
        $paysSelectionneeFormulairesManager=parent::setpaysSelectionneeFormulairesManager();
        $wordArray=[
            [$this->countryLanguageAbbreviated,1],
            [$this->countryLanguageAbbreviated,2],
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