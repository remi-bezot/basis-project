<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\classes\ManagementUrl;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;

class ManagementUrlTitle extends ManagementUrl implements ManagementUrlTitleInterface
{
    private int $i = 1;
    private $urlTitle = '';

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
        //var_dump(parent::returnQueryParams());
        return parent::slugPart();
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

    public function explodeTitle2()
    {
        $titlePartWithoutEndSlash = $this->titlePartWithoutBeginEndSlash($this->titlePart());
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
        //$explodeTitle = self::explodeTitlePartWithoutEndSlash();
        /*
          if($this->isHomePage() === true)
          {
          $numberExplode = 0;
          }
          else
          {
          $numberExplode = $this->numberTitlePartWithoutEndSlash($this->titlePart());
          }
          return $numberExplode;

         */
    }

    public function urlTitle()
    {
        $titlePart = $this->titlePartWithoutBeginEndSlash($this->titlePart());
        $explodeTitle = $this->explodeTitlePartWithoutBeginEndSlash($titlePart);
        if (is_array($explodeTitle)) {
            foreach ($explodeTitle as $explodeTitleDatas) {
                if ($explodeTitleDatas != '' && $this->i > 1) {
                    $this->urlTitle .= '/' . $explodeTitleDatas . '';
                } else {
                    $this->urlTitle .= '' . $explodeTitleDatas . '';
                }
                $this->i++;
            }
        } else {
            $this->urlTitle = str_replace("/", "", $explodeTitle);
        }
        return $this->urlTitle;
    }

    public function firstTitle()
    {
        $titlePart = self::titlePartWithoutBeginEndSlash($this->titlePart());
        if (!empty($titlePart)) {
            $finalExplodeTitle = explode('/', $titlePart);
            $firstTitle = $finalExplodeTitle[0];
        } else {
            $firstTitle = '';
        }
        return $firstTitle;
    }
}