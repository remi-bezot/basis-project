<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlTitle;
use Core\model\modelManager\interfaces\PluginsManagerInterface;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;

class PluginsManager implements PluginsManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitle;
    private int $status = 1;
    private int $default = 1;
    private int $type = 1;
    private int $home = 1;
    public int $affichage_multiple = 0;
    private static $plugindefaultManagerPrepare;
    private static $checkPluginsManagerPrepare;
    private static $findPluginIdWithUrlPrepare;
    private static $findPluginIdHomePageManagerPrepare;
    private static $pluginEverywhereManagerPrepare;

    /*
      public function __construct(ManagementUrlTitleInterface $ManagementUrlTitle)
      {
      $this->ManagementUrlTitle = $ManagementUrlTitle;
      }
     */
    private function managementUrlTitleInterface(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        return $this->ManagementUrlTitle = $ManagementUrlTitle;
    }

    protected function managementurlTitleAssignment()
    {
        return $this->managementUrlTitleInterface(new ManagementUrlTitle);
    }

    private function explodeTitle()
    {
        return $this->managementurlTitleAssignment()->explodeTitle2();
    }

    private function titlePart()
    {
        return $this->managementurlTitleAssignment()->titlePart();
    }

    private function plugindefaultManagerPrepare()
    {
        if (empty(self::$plugindefaultManagerPrepare)) {
            self::$plugindefaultManagerPrepare = self::getDbInstance()->prepare('SELECT plugins_id
                FROM plugins
            WHERE plugins_etat = :plugins_etat AND plugins_defaut=:plugins_defaut');
        }
        return self::$plugindefaultManagerPrepare;
    }

    public function plugindefaultManager()
    {
        $attributes = array(
            'plugins_etat' => $this->status,
            'plugins_defaut' => $this->default
        );
        $plugindefaultManager = self::execute($this->plugindefaultManagerPrepare(), $attributes);
        return $plugindefaultManager;
    }

    private function pluginEverywhereManagerPrepare()
    {
        if (empty(self::$pluginEverywhereManagerPrepare)) {
            self::$pluginEverywhereManagerPrepare = self::getDbInstance()->prepare('SELECT plugins_id
                FROM plugins
            WHERE plugins_etat = :plugins_etat AND plugins_type=:plugins_type');
        }
        return self::$pluginEverywhereManagerPrepare;
    }

    public function pluginEverywhereManager()
    {
        $attributes = array(
            'plugins_etat' => $this->status,
            'plugins_type' => $this->type
        );
        return self::execute($this->pluginEverywhereManagerPrepare(), $attributes);
        //return $plugindefaultManager;
    }

    protected function pluginDefault()
    {
        $pluginsDefault = $this->plugindefaultManager();
        foreach ($pluginsDefault as $plugins) {
            return $plugins->plugins_id;
        }
    }

    private function findPluginIdWithUrlPrepare()
    {
        if (empty(self::$findPluginIdWithUrlPrepare)) {
            self::$findPluginIdWithUrlPrepare = self::getDbInstance()->prepare('SELECT plugins_id
            FROM plugins
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
            LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
            WHERE plugins_etat = :plugins_etat AND plugins_traduction_url=:plugins_traduction_url AND
            pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$findPluginIdWithUrlPrepare;
    }

    public function findPluginIdWithUrlExecute($explodeTitle)
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes = array(
            'plugins_etat' => $this->status,
            'plugins_traduction_url' => $explodeTitle,
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $findPluginIdWithUrlExecute = self::execute($this->findPluginIdWithUrlPrepare(), $attributes);
        //print_r($findPluginIdWithUrlExecute);
        return $findPluginIdWithUrlExecute;
    }

    private function findPluginIdHomePageManagerPrepare()
    {
        if (empty(self::$findPluginIdHomePageManagerPrepare)) {
            self::$findPluginIdHomePageManagerPrepare = self::getDbInstance()->prepare('SELECT plugins_id
            FROM homepage
            LEFT JOIN pays_langues ON pays_langues_id = homepage_country_language
            LEFT JOIN plugins ON plugins_id = homepage_plugin
            WHERE plugins_etat = :plugins_etat AND homepage_status = :homepage_status
            AND pays_langues_abrege = :pays_langues_abrege ORDER BY homepage_order');
        }
        return self::$findPluginIdHomePageManagerPrepare;
    }

    public function findPluginIdHomePageManager()
    {
        //$explodeTitle = $this->explodeTitle();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes = array(
            'plugins_etat' => $this->status,
            'homepage_status' => $this->status,
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $findPluginIdHomePageManagerPrepare = self::execute($this->findPluginIdHomePageManagerPrepare(), $attributes);
        //print_r($findPluginIdWithUrlExecute);
        return $findPluginIdHomePageManagerPrepare;
    }

    private function checkPluginsManagerPrepare()
    {
        if (empty(self::$checkPluginsManagerPrepare)) {
            self::$checkPluginsManagerPrepare = self::getDbInstance()->prepare('SELECT plugins_id
            FROM plugins
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
            LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
            WHERE plugins_etat = :plugins_etat AND plugins_traduction_url=:plugins_traduction_url AND
            pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$checkPluginsManagerPrepare;
    }

    public function checkPluginsManager()
    {
        //$this->findPluginIdWithUrlExecute();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $checkPluginsManagerPrepare = $this->checkPluginsManagerPrepare();
        $explodeTitle = $this->explodeTitle();
        $ii = 0;
        if (is_array($explodeTitle)) {
            foreach ($explodeTitle as $explodeTitleData) {
                $attributes = array(
                    'plugins_etat' => $this->status,
                    'plugins_traduction_url' => $explodeTitleData,
                    'pays_langues_abrege' => $countryLanguageAbbreviated
                );
                $checkPluginsManager = self::execute($checkPluginsManagerPrepare, $attributes);
                unset($explodeTitleData);
                $checkPluginsManagerCount = self::rowCount($checkPluginsManagerPrepare, $attributes);
                if ($checkPluginsManagerCount >= 1) {
                    $ii = 1;
                    foreach ($checkPluginsManager as $checkPluginsManagerData) {
                        $pluginsIdArray[] = $checkPluginsManagerData->plugins_id;
                    }
                }
            }
            if (!empty($pluginsIdArray)) {
                $pluginId = end($pluginsIdArray);
            }
        } else {
            $attributes = array(
                'plugins_etat' => $this->status,
                'plugins_traduction_url' => $explodeTitle,
                'pays_langues_abrege' => $countryLanguageAbbreviated
            );
            $checkPluginsManager = self::execute($checkPluginsManagerPrepare, $attributes);
            $checkPluginsManagerCount = self::rowCount($checkPluginsManagerPrepare, $attributes);
        }
        unset($explodeTitle);
        unset($countryLanguageAbbreviated);
        if ($ii != 1) {
            if ($checkPluginsManagerCount != 0) {
                $i = 0;
                foreach ($checkPluginsManager as $checkPluginsManagerData) {
                    if ($checkPluginsManagerCount > 1) {
                        if (empty($pluginsIdArray[$checkPluginsManagerData->plugins_id])) {
                            if ($i == 0) {
                                $pluginId = $checkPluginsManagerData->plugins_id;
                            } else {
                                $pluginId .= ',' . $checkPluginsManagerData->plugins_id . '';
                            }
                            $pluginsIdArray[$checkPluginsManagerData->plugins_id] = 1;
                            $i++;
                        }
                    } else {
                        $pluginId = $checkPluginsManagerData->plugins_id;
                    }
                }
            } else {
                $pluginId = $this->pluginDefault();
            }
        }
        unset($pluginsIdArray);
        unset($ii);
        return[$checkPluginsManagerCount, $pluginId];
    }
}