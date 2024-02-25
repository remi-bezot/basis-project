<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\classes\ManagementUrl;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;

class ManagementUrlTitle extends ManagementUrl implements ManagementUrlTitleInterface
{
    private int $i = 1;

    private function hasQueryParamsUrlTitle()
    {
        if (parent::hasQueryParams() === true) {
            if (!empty(parent::returnQueryParams()['titre_url'])) {
                return true;
            }
        }
        return false;
    }

    private function titlePart()
    {
        if ($this->hasQueryParamsUrlTitle() === true) {
            return parent::returnQueryParams()['titre_url'];
        } else {
            return '';
        }
    }

    public function isHomePage()
    {
        if ($this->titlePart() == '') {
            return true;
        }
        return false;
    }

    private function titlePartWithoutEndSlash()
    {
        return rtrim($this->titlePart(), '/');
    }

    private function explodeTitlePartWithoutEndSlash()
    {
        return explode('/', $this->titlePartWithoutEndSlash());
    }

    private function numberTitlePartWithoutEndSlash()
    {
        return count($this->explodeTitlePartWithoutEndSlash());
    }

    public function explodeTitle2()
    {
        $titlePartWithoutEndSlash = $this->titlePartWithoutEndSlash();
        //print_r($titlePartWithoutEndSlash);
        $finalExplodeTitle = $titlePartWithoutEndSlash;
        if ($this->isHomePage() === false) {
            $finalExplodeTitle = explode('/', $titlePartWithoutEndSlash);
        } else {
            $finalExplodeTitle = $titlePartWithoutEndSlash;
        }

        return $finalExplodeTitle;
    }

    public function nbTitle()
    {
        $explodeTitle = self::explodeTitlePartWithoutEndSlash();
        if (is_array($explodeTitle)) {
            $numberExplode = $this->numberTitlePartWithoutEndSlash();
        } elseif ($this->isHomePage() === true) {
            $numberExplode = 0;
        } else {
            $numberExplode = 1;
        }
        return $numberExplode;
    }

    public function urlTitle()
    {
        $urlTitle = '';
        $i = $this->i;
        $titlePart = $this->titlePartWithoutEndSlash();
        $explodeTitle = $this->explodeTitlePartWithoutEndSlash($titlePart);
        if (is_array($explodeTitle)) {
            foreach ($explodeTitle as $explodeTitleDatas) {
                if ($explodeTitleDatas != '' && $i > 1) {
                    $urlTitle .= '/' . $explodeTitleDatas . '';
                } else {
                    $urlTitle .= '' . $explodeTitleDatas . '';
                }
                $i++;
            }
        } else {
            $urlTitle = str_replace("/", "", $explodeTitle);
        }

        return $urlTitle;
    }

    public function firstTitle()
    {
        $titlePart = self::titlePartWithoutEndSlash();
        if (!empty($titlePart)) {
            $finalExplodeTitle = explode('/', $titlePart);
            $firstTitle = $finalExplodeTitle[0];
        } else {
            $firstTitle = '';
        }
        return $firstTitle;
    }
}