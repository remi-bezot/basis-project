<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use Core\hybrid\src\model\classes\ManagementUrl;
use Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface;

class ManagementUrlTitle extends ManagementUrl implements ManagementUrlTitleInterface
{
    private int $i = 1;

    private function titlePart()
    {
        $queryParams = parent::decompositionUrlServerConcatenation();
        if (!empty($queryParams)) {
            if (!empty($queryParams['titre_url'])) {
                $urlTitle = $queryParams['titre_url'];
            } else {
                $urlTitle = '';
            }
        } else {
            $urlTitle = '';
        }
        $urlTitle = rtrim($urlTitle, '/');
        return $urlTitle;
    }

    private function explodeTitle()
    {
        $titlePart = self::titlePart();
        if (!empty($titlePart)) {
            $finalExplodeTitle = explode('/', $titlePart);
        } else {
            $finalExplodeTitle = '';
        }
        return $finalExplodeTitle;
    }

    public function explodeTitle2()
    {
        $titlePart = self::titlePart();
        if (!empty($titlePart)) {
            $finalExplodeTitle = explode('/', $titlePart);
            if (count($finalExplodeTitle) == 1) {
                $finalExplodeTitle = $titlePart;
            }
        } elseif (empty($titlePart)) {
            $finalExplodeTitle = '';
        } else {
            $finalExplodeTitle = $titlePart;
        }
        return $finalExplodeTitle;
    }

    public function nbTitle()
    {
        $explodeTitle = self::explodeTitle2();
        if (is_array($explodeTitle)) {
            $numberExplode = count($explodeTitle);
        } elseif ($explodeTitle == '') {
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
        $titlePart = self::titlePart();
        $explodeTitle = self::explodeTitle2($titlePart);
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

    public function explodeTitleRoot()
    {
        $titlePart = self::titlePart();
        if (!empty($titlePart)) {
            $finalExplodeTitle = explode('/', $titlePart);
            $root = $finalExplodeTitle[0];
        } else {
            $root = '';
        }
        return $root;
    }
}