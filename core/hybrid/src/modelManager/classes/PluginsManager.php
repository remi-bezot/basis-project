<?php

declare(strict_types=1);

namespace Core\hybrid\src\modelManager\classes;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;
use \Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface;
use \Core\hybrid\src\model\classes\ManagementUrlTitle;
use \Core\hybrid\src\modelManager\interfaces\PluginsManagerInterface;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;

class PluginsManager implements PluginsManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitle;
    private int $status = 1;
    private int $default = 1;
    public int $affichage_multiple = 0;
    private static $plugindefaultManagerPrepare;
    private static $checkPluginsManagerPrepare;

    private function managementUrlTitleInterface(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        $this->ManagementUrlTitle = $ManagementUrlTitle;
        return $this->ManagementUrlTitle;
    }

    protected function managementurlTitleAssignment()
    {
        return self::managementUrlTitleInterface(new ManagementUrlTitle);
    }

    public function explodeTitle()
    {
        return self::managementurlTitleAssignment()->explodeTitle2();
    }

    public function titlePart()
    {
        return self::managementurlTitleAssignment()->titlePart();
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

    protected function plugindefaultManager()
    {
        $plugindefaultManagerPrepare = self::plugindefaultManagerPrepare();
        $attributes = array(
            'plugins_etat' => $this->status,
            'plugins_defaut' => $this->default
        );
        $plugindefaultManager = self::execute($plugindefaultManagerPrepare, $attributes);
        return $plugindefaultManager;
    }

    protected function pluginDefault()
    {
        $pluginsDefault = self::plugindefaultManager();
        foreach ($pluginsDefault as $plugins) {
            return $plugins->plugins_id;
        }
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
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $checkPluginsManagerPrepare = self::checkPluginsManagerPrepare();
        $explodeTitle = self::explodeTitle();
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
                $pluginId = self::pluginDefault();
            }
        }
        unset($pluginsIdArray);
        unset($ii);
        return[$checkPluginsManagerCount, $pluginId];
    }
}