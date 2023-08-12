<?php
declare(strict_types=1);
namespace Plugins\multiLanguage\hybrid\src\model\classes ;

use \Core\hybrid\src\model\interfaces\GestionUrlLanguesInterface ;
use \Core\hybrid\src\model\classes\GestionUrlLangues ;

use Plugins\multiLanguage\hybrid\src\modelManager\interfaces\LangueSelectionneeManagerInterface ;
use Plugins\multiLanguage\hybrid\src\modelManager\classes\LangueSelectionneeManager ;
use Plugins\multiLanguage\hybrid\src\model\interfaces\LangueSelectionneeInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class LangueSelectionnee implements LangueSelectionneeInterface
{
    use CountryLanguageTrait;

    private $languageSelectedManager;
    private $countryLanguageAbbreviated;

    private static $countryLanguageIdDatas;
    private static $langageCountryAbbreviatedDatas;
    private static $langageCountryCountDatas;

    protected $array;
    protected $postLanguageCountry;
    protected $post;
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
    
    public function setPost($post)
    {
        $this->post=$post;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setLanguePaysAbrege($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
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

    private function setLangueSelectionneeManager(LangueSelectionneeManagerInterface $languageSelectedManager)
    {
        $this->languageSelectedManager=$languageSelectedManager;
        return $this->languageSelectedManager;
    }

    protected function getLangueSelectionneeManager()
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
    
    public function langueSelectionneeDefautResultat()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeDefautResultat();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesManager();
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesManager();
    }

    protected function setpaysSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesTraductionManager($this->group);
    }
    
    protected function setlangueSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesTraductionManager($this->group);
    }
    
    protected function langueSelectionneeValeurAttribuee()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeValeurAttribueeManager();
    }

    private function languageCountry()
    {
        if((empty(self::$countryLanguageIdDatas) && empty(self::$langageCountryAbbreviatedDatas) && empty(self::$langageCountryCountDatas)))
        {
            if(!empty(self::languageCountryPart()))
            {
                $datas = self::langueSelectionneeValeurAttribuee();
                if($datas->count == 1)
                {
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$langageCountryCountDatas = $datas->count;
                    unset($datas);
                }
                else
                {
                    $datas = self::langueSelectionneeDefautResultat();
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$langageCountryCountDatas = $datas->count;
                    unset($datas);
                }
            }
            else
            {
                $datas = self::langueSelectionneeDefautResultat();
                self::$countryLanguageIdDatas = $datas->pays_langues_id;
                self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                self::$langageCountryCountDatas = $datas->count;
                unset($datas);
            }
        }
        return[self::$countryLanguageIdDatas,self::$langageCountryAbbreviatedDatas,self::$langageCountryCountDatas];
    }
    
    public function languageCountryId()
    {
        [$countryLanguageIdDatas,$langageCountryAbbreviatedDatas,$langageCountryCountDatas] = self::languageCountry();
        unset($langageCountryAbbreviatedDatas);
        unset($langageCountryCountDatas);
        return $this->countryLanguageId = $countryLanguageIdDatas;
    }

    public function languageCountryAbbreviated()
    {
        [$countryLanguageIdDatas,$langageCountryAbbreviatedDatas,$langageCountryCountDatas] = self::languageCountry();
        unset($countryLanguageIdDatas);
        unset($langageCountryCountDatas);
        return $this->langageCountryAbbreviated = $langageCountryAbbreviatedDatas;
    }
    
    public function languageCountryCount()
    {
        [$countryLanguageIdDatas,$langageCountryAbbreviatedDatas,$langageCountryCountDatas] = self::languageCountry();
        unset($countryLanguageIdDatas);
        unset($langageCountryAbbreviatedDatas);
        return $this->langageCountryCount = $langageCountryCountDatas;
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
    
    public function languageCountrySelected()
    {
        if(!empty($this->post['languagesForm']) && !empty($this->post['countriesForm']))
        {
            if(!empty($this->post['languagesForm']))
            {
                $langue = $this->post['languagesForm'];
            }
            if(!empty($this->post['countriesForm']))
            {
                $pays = $this->post['countriesForm'];
            }
            $langageCountryAbbreviated = "$langue-$pays";
        }
        elseif(!empty($this->post['languagesTranslationForm']) && !empty($this->post['countriesTranslationForm']))
        {
            if(!empty($this->post['languagesTranslationForm']))
            {
                $langue = $this->post['languagesTranslationForm'];
            }
            if(!empty($this->post['countriesTranslationForm']))
            {
                $pays = $this->post['countriesTranslationForm'];
            }
            $langageCountryAbbreviated = "$langue-$pays";
        }
        else
        {
            $langageCountryAbbreviated = $this->post['langue_pays_abrege'];
        }
        return $langageCountryAbbreviated;
    }
}