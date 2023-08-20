<?php
declare(strict_types=1);

namespace Core\hybrid\src\model\classes ;

use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface;
use \Core\hybrid\src\modelManager\classes\MetaDataManagerMixte;
use \Core\hybrid\src\model\interfaces\MetaDataMixteInterface;

class MetaDataMixte implements MetaDataMixteInterface
{
    private $metaDataManagerMixte;
    
    protected $metaUrl;

    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl=$metaUrl;
    }

    protected function metaDataManagerMixte(MetaDataManagerMixteInterface $metaDataManagerMixte)
    {
        $this->metaDataManagerMixte=$metaDataManagerMixte;
        return $this->metaDataManagerMixte;
    }

    protected function metaDataManagerMixteAffectation()
    {
       return self::metaDataManagerMixte(new MetaDataManagerMixte);
    }
    
    public function urlNbAdd()
    {
        $nb_total = self::metaDataManagerMixteAffectation()->checkUrlAdd($this->metaUrl);
        foreach($nb_total as $datas)
        {
            return $datas;
        }
        //return $nb_total;
    }
    
    public function urlNb()
    {
        $nb_total = self::metaDataManagerMixteAffectation()->checkUrlExecute($this->metaUrl);

        foreach($nb_total as $datas)
        {
            return $datas;
        }
    }
    
    public function CheckNbHomePage()
    {
        $nb_total = $this->metaDataManagerMixteAffectation()->checkHomePageExecute($this->groupe,$this->langue_pays);
        return $nb_total;
    }
}