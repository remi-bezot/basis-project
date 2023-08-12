<?php
declare(strict_types=1);

namespace Plugins\website\privates\views ;

use \Plugins\website\privates\src\model\interfaces\PagesAdminFormControlInterface ;
use \Plugins\website\privates\src\model\classes\PagesAdminFormControl ;

class PagesAdminFormControlView
{
    private $metaUrl;
    private $metaTitle;
    private $metaDescription;
    private $pageTitle;
    private $pageMessage;
    private $indexationStatus;
    private $publicationStatus;
        
    protected function pagesAdminFormControl(PagesAdminFormControlInterface $pagesAdminFormControl)
    {
        $this->pagesAdminFormControl=$pagesAdminFormControl;
        return $this->pagesAdminFormControl;
    }

    protected function pagesAdminFormControlAffectation()
    {
       return self::pagesAdminFormControl(new PagesAdminFormControl);
    }
    
    //begin setters
    public function setMetaTitle($metaTitle)
    {
	$this->metaTitle=$metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
	$this->metaDescription=$metaDescription;
    }
    
    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl=$metaUrl;
    }
    
    public function setOldUrl($oldUrl)
    {
        $this->oldUrl=$oldUrl;
    }
    
    public function setPageTitle($pageTitle)
    {
        $this->pageTitle=$pageTitle;
    }
    
    public function setPageMessage($pageMessage)
    {
        $this->pageMessage=$pageMessage;
    }
    
    public function setIndexationStatus($indexationStatus)
    {
        $this->indexationStatus=$indexationStatus;
    }
    
    public function setPublicationStatus($publicationStatus)
    {
        $this->publicationStatus=$publicationStatus;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setLanguesPaysId($langageCountryId)
    {
        $this->langageCountryId=$langageCountryId;
    }
    //end setters
    
    private function nbErrors()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->nbErrors();
    }

    private function errorsListing()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->errorsListing();
    }

    private function checkHomePageErrors()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageErrors();
    }

    private function checkHomePageErrorsDesactivate()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageErrorsDesactivate();
    }

    private function errorsListingDelete()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->ErrorsListingDelete();
    }

    private function checkHomePageShowDesactivate()
    {
        $blogAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageShowDesactivate();
    }
    
    private function errorsListingDesactivate()
    {
        return self::blogAdminFormControlAffectation()->errorsListingDesactivate();
    }

    //begin part add
    public function showErrors()
    {
        echo '<p>Il existe '.self::nbErrors().' erreurs';
        foreach(self::errorsListing() as $errorsEcho)
        {
            echo "<p>$errorsEcho</p>";
        }
    }
    //end part add

    //begin part delete
    public function showErrorsDelete()
    {        
        echo '<p>Il existe '.self::checkHomePageErrors().' erreurs';
        
        foreach(self::errorsListingDelete() as $errorsEcho)
        {
            echo "<p>$errorsEcho</p>";
        }
    }
    //end part delete

    //begin part desactivation
    public function showErrorsDesactivate()
    {        
        echo '<p>Il existe '.self::checkHomePageErrorsDesactivate().' erreurs';
        
        foreach(self::errorsListingDesactivate() as $errorsEcho)
        {
            echo "<p>$errorsEcho</p>";
        }
    }
    //end part desactivation
}