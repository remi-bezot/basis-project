<?php
declare(strict_types=1);

namespace Core\hybrid\src\model\classes ;

use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface;
use \Core\hybrid\src\modelManager\classes\MetaDataManagerMixte;

class MetaDataMixte implements MetaDataMixteInterface
{
    public function __construct()
    {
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
    
    public function urlNb($metaUrl,$blogMessagesId)
    {
        $nb_total = $this->metaDataManagerMixteAffectation()->verificationUrlExecute($metaUrl,$blogMessagesId);
        return $nb_total;
    }
    
    public function urlNbCreating($metaUrl)
    {
        $nb_total = $this->metaDataManagerMixteAffectation()->verificationUrlCreatingExecute($metaUrl);
        return $nb_total;
    }
    
    public function CheckNbHomePage($groupe,$langue_pays)
    {
        $nb_total = $this->metaDataManagerMixteAffectation()->checkHomePageExecute($groupe,$langue_pays);
        return $nb_total;
    }
}