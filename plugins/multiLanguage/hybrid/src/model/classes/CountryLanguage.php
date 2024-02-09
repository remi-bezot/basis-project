<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\hybrid\src\model\classes;

use \Core\hybrid\src\model\interfaces\ManagementUrlLanguageInterface;
use \Core\hybrid\src\model\classes\ManagementUrlLanguage;

class CountryLanguage implements \Plugins\multiLanguage\hybrid\src\model\interfaces\CountryLanguageInterface
{
    private $UrlManagementLanguage;
    private $CountryLanguageManager;
    private static $countryLanguageIdDatas;
    private static $langageCountryAbbreviatedDatas;
    private static $countryLanguageCountDatas;
    private static $countryLanguageId;
    private static $countryLanguageAbbreviated;
    private static $countryLanguageCount;
    protected $array;
    protected $postLanguageCountry;
    protected $post;
    protected $group;
    private $arrays;

    public function setArray($array)
    {
        if (!is_array($array)) {
            $array = array();
        }
        $this->array = $array;
    }

    public function setPostUrl($postLanguageCountry)
    {
        $this->postLanguageCountry = $postLanguageCountry;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    private function managementUrlLanguageInterface(ManagementUrlLanguageInterface $UrlManagementLanguage)
    {
        $this->UrlManagementLanguage = $UrlManagementLanguage;
        return $this->UrlManagementLanguage;
    }

    protected function managementUrlLanguageAllocation()
    {
        return self::managementUrlLanguageInterface(new ManagementUrlLanguage);
    }

    protected function countryLanguagePart()
    {
        return self::managementUrlLanguageAllocation()->countryLanguagePart();
    }

    private function countryLanguageManagerInterface(\Plugins\multiLanguage\hybrid\src\modelManager\interfaces\CountryLanguageManagerInterface $CountryLanguageManager)
    {
        $this->CountryLanguageManager = $CountryLanguageManager;
        return $this->CountryLanguageManager;
    }

    protected function countryLanguageManagerAllocation()
    {
        return self::countryLanguageManagerInterface(new \Plugins\multiLanguage\hybrid\src\modelManager\classes\CountryLanguageManager);
    }

    public function countryLanguageAbbreviatedManager()
    {
        return self::countryLanguageManagerAllocation()->langueSelectionneePaysLanguesAbregeManager();
    }

    public function countryLanguageIdManager()
    {
        return self::countryLanguageManagerAllocation()->langueSelectionneePaysLanguesIdManager();
    }

    public function languageSelectedDefault()
    {
        return self::countryLanguageManagerAllocation()->languageSelectedDefault();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return self::countryLanguageManagerAllocation()->languageSelectedFormManager();
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return self::countryLanguageManagerAllocation()->countrySelectedFormManager();
    }

    protected function setpaysSelectionneeFormulairesTraductionManager()
    {
        return self::countryLanguageManagerAllocation()->paysSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function setlangueSelectionneeFormulairesTraductionManager()
    {
        return self::countryLanguageManagerAllocation()->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function languageSelectedUser()
    {
        return self::countryLanguageManagerAllocation()->languageSelectedValueAffectedManager();
    }

    private function countryLanguage()
    {
        if ((empty(self::$countryLanguageIdDatas) && empty(self::$langageCountryAbbreviatedDatas) && empty(self::$countryLanguageCountDatas))) {
            if (!empty(self::countryLanguagePart())) {
                $datas = self::languageSelectedUser();
                if ($datas->count == 1) {
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$countryLanguageCountDatas = $datas->count;
                    unset($datas);
                } else {
                    $datas = self::languageSelectedDefault();
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$countryLanguageCountDatas = $datas->count;
                    unset($datas);
                }
            } else {
                $datas = self::languageSelectedDefault();
                self::$countryLanguageIdDatas = $datas->pays_langues_id;
                self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                self::$countryLanguageCountDatas = $datas->count;
                unset($datas);
            }
        }
        return[self::$countryLanguageIdDatas, self::$langageCountryAbbreviatedDatas, self::$countryLanguageCountDatas];
    }

    public function countryLanguageId()
    {
        if (empty(self::$countryLanguageId)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = self::countryLanguage();
            self::$countryLanguageId = $countryLanguageIdDatas;
            unset($countryLanguageAbbreviatedDatas);
            unset($countryLanguageCountDatas);
        }
        return self::$countryLanguageId;
    }

    public function countryLanguageAbbreviated()
    {
        if (empty(self::$countryLanguageAbbreviated)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = self::countryLanguage();
            self::$countryLanguageAbbreviated = $countryLanguageAbbreviatedDatas;
            unset($countryLanguageIdDatas);
            unset($countryLanguageCountDatas);
        }
        return self::$countryLanguageAbbreviated;
    }

    public function countryLanguageCount()
    {
        if (empty(self::$countryLanguageCount)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = self::countryLanguage();
            self::$countryLanguageCount = $countryLanguageCountDatas;
            unset($countryLanguageIdDatas);
            unset($countryLanguageAbbreviatedDatas);
        }
        return self::$countryLanguageCount;
    }

    protected function constructArray($wordArray)
    {
        foreach ($wordArray as $wordDatas) {
            if (!empty($this->array[$wordDatas[0]][$wordDatas[1]])) {
                $array[] = $this->array[$wordDatas[0]][$wordDatas[1]];
            } else {
                $array[] = '';
            }
        }
        $this->arrays = $array;
        return $this->arrays;
    }

    public function CountryLanguageSelected()
    {
        if (!empty($this->post['languagesForm']) && !empty($this->post['countriesForm'])) {
            if (!empty($this->post['languagesForm'])) {
                $language = $this->post['languagesForm'];
            }
            if (!empty($this->post['countriesForm'])) {
                $country = $this->post['countriesForm'];
            }
            $countryLanguageAbbreviated = "$language-$country";
        } elseif (!empty($this->post['languagesTranslationForm']) && !empty($this->post['countriesTranslationForm'])) {
            if (!empty($this->post['languagesTranslationForm'])) {
                $language = $this->post['languagesTranslationForm'];
            }
            if (!empty($this->post['countriesTranslationForm'])) {
                $country = $this->post['countriesTranslationForm'];
            }
            $countryLanguageAbbreviated = "$language-$country";
        } else {
            $countryLanguageAbbreviated = $this->post['langue_pays_abrege'];
        }
        return $countryLanguageAbbreviated;
    }
}