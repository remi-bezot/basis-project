<?php

namespace Core\model\modelCheckDatas\classes;

class PluginsCheck implements \Core\model\modelCheckDatas\interfaces\PluginsCheckInterface
{
    private int $pluginNameNumberError = 0;
    private int $pluginFolderNumberError = 0;
    private int $pluginPathNumberError = 0;
    private int $pluginEverytimeNumberError = 0;
    private int $pluginStatusNumberError = 0;
    private $pluginHomeNumberError = 0;
    private int $pluginSlugUrlNumberError = 0;
    private static $pluginNameError;
    private static $pluginFolderError;
    private static $pluginPathError;
    private static $pluginEverytimeError;
    private static $pluginStatusError;
    private static $nbErrors;
    private static $pluginSlugUrlError;
    private static $pluginHomeError;
    

    public function pluginName($pluginName)
    {
        if (empty(self::$pluginNameError)) {
            if (!empty($pluginName)) {
                $lenght = strlen($pluginName);
                $pattern = '%[a-zA-Z0-9_-]%';
                $pluginNameMatch = preg_replace($pattern, "", $pluginName);
                if (!is_string($pluginName)) {
                    $this->pluginNameNumberError++;
                } if ($lenght < 4 OR $lenght > 100) {
                    $this->pluginNameNumberError++;
                }
                if ($pluginNameMatch !== "") {
                    $this->pluginNameNumberError++;
                }
            } elseif (empty($pluginName)) {
                $this->pluginNameNumberError++;
            }

            self::$pluginNameError = $this->pluginNameNumberError;
        }

        return self::$pluginNameError;
    }

    public function pluginFolder($pluginFolder)
    {
        if (empty(self::$pluginFolderError)) {
            if (!empty($pluginFolder)) {
                $lenght = strlen($pluginFolder);
                $pattern = '%[a-zA-Z0-9_-]%';
                $pluginFolderMatch = preg_replace($pattern, "", $pluginFolder);
                if (!is_string($pluginFolder)) {
                    $this->pluginFolderNumberError++;
                } if ($lenght < 4 OR $lenght > 100) {
                    $this->pluginFolderNumberError++;
                }
                if ($pluginFolderMatch !== "") {
                    $this->pluginFolderNumberError++;
                }
            } elseif (empty($pluginFolder)) {
                $this->pluginFolderNumberError++;
            }
            self::$pluginFolderError = $this->pluginFolderNumberError;
        }
        return self::$pluginFolderError;
    }

    public function pluginPath($pluginPath)
    {
        if (empty(self::$pluginPathError)) {
            if (!empty($pluginPath)) {
                $pattern = '%[/a-zA-Z0-9._-]+%';
                $pluginPathMatch = preg_replace($pattern, "", $pluginPath);
                if ($pluginPathMatch !== "") {
                    $this->pluginPathNumberError++;
                }
            } elseif (empty($pluginPath)) {
                $this->pluginPathNumberError++;
            }
            self::$pluginPathError = $this->pluginPathNumberError;
        }
        return self::$pluginPathError;
    }

    public function pluginEverytime($pluginEverytime)
    {
        if (empty(self::$pluginEverytimeError)) {
            if (!isset($pluginEverytime)) {
                $this->pluginEverytimeNumberError++;
            }
            self::$pluginEverytimeError = $this->pluginEverytimeNumberError;
        }
        return self::$pluginEverytimeError;
    }

    public function pluginStatus($pluginStatus)
    {
        if (empty(self::$pluginStatusError)) {
            if (empty($pluginStatus)) {
                $this->pluginStatusNumberError++;
            }
            self::$pluginStatusError = $this->pluginStatusNumberError;
        }
        return self::$pluginStatusError;
    }
    
    public function pluginSlugUrl($pluginSlugUrl)
    {
        if (empty(self::$pluginSlugUrlError)) {
            if (!empty($pluginSlugUrl)) {
                $lenght = strlen($pluginSlugUrl);
                $pattern = '%[a-zA-Z0-9_-]%';
                $pluginSlugUrlMatch = preg_replace($pattern, "", $pluginSlugUrl);
                if (!is_string($pluginSlugUrl)) {
                    $this->pluginSlugUrlNumberError++;
                } if ($lenght < 4 OR $lenght > 100) {
                    $this->pluginSlugUrlNumberError++;
                }
                if ($pluginSlugUrlMatch !== "") {
                    $this->pluginSlugUrlNumberError++;
                }
            } elseif (empty($pluginSlugUrl)) {
                $this->pluginNameNumberError++;
            }
            self::$pluginSlugUrlError = $this->pluginSlugUrlNumberError;
        }
        return self::$pluginSlugUrlError;
    }
    
    public function pluginHome($pluginHome)
    {
        if (empty(self::$pluginHomeError)) {
            if (!isset($pluginHome)) {
                $this->pluginHomeNumberError++;
            }
            self::$pluginHomeError = $this->pluginHomeNumberError;
        }
        return self::$pluginHomeError;
    }
}