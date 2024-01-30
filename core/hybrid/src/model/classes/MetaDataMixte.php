<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface;
use \Core\hybrid\src\modelManager\classes\MetaDataManagerMixte;
use \Core\hybrid\src\model\interfaces\MetaDataMixteInterface;

class MetaDataMixte implements MetaDataMixteInterface
{
    private $MetaDataManagerMixte;
    public $metaUrl;

    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl = $metaUrl;
    }

    protected function metaDataManagerMixte(MetaDataManagerMixteInterface $MetaDataManagerMixte)
    {
        $this->MetaDataManagerMixte = $MetaDataManagerMixte;
        return $this->MetaDataManagerMixte;
    }

    protected function metaDataManagerMixteAssignment()
    {
        return self::metaDataManagerMixte(new MetaDataManagerMixte);
    }

    public function urlNbAdd()
    {
        $nb_total = self::metaDataManagerMixteAssignment()->checkUrlAdd($this->metaUrl);
        foreach ($nb_total as $datas) {
            return $datas;
        }
    }

    public function urlNb()
    {
        $nb_total = self::metaDataManagerMixteAssignment()->checkUrlExecute($this->metaUrl);
        foreach ($nb_total as $datas) {
            return $datas;
        }
    }

    public function CheckNbHomePage()
    {
        $nb_total = $this->metaDataManagerMixteAssignment()->checkHomePageExecute($this->groupe, $this->langue_pays);
        return $nb_total;
    }
}