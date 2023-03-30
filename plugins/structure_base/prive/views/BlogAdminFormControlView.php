<?php
declare(strict_types=1);

class BlogAdminFormControlView
{
    private $metaUrl;
    private $metaTitle;
    private $metaDescription;
        
    protected function blogAdminFormControl(BlogAdminFormControlInterface $blogAdminFormControl)
    {
        $this->blogAdminFormControl=$blogAdminFormControl;
        return $this->blogAdminFormControl;
    }

    protected function blogAdminFormControlAffectation()
    {
       return self::blogAdminFormControl(new BlogAdminFormControl);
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
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setLanguesPaysId($languesPaysId)
    {
        $this->languesPaysId=$languesPaysId;
    }
    //end setters
    
    private function nbErrors()
    {
        return $this->blogAdminFormControlAffectation()->nbErrors($this->metaTitle,$this->metaDescription,$this->metaUrl);
    }

    private function errorsListing()
    {
        return $this->blogAdminFormControlAffectation()->errorsListing($this->metaTitle,$this->metaDescription,$this->metaUrl);
    }

    private function checkHomePageErrors()
    {
        return $this->blogAdminFormControlAffectation()->checkHomePageErrors($this->group,$this->languesPaysId);
    }

    private function checkHomePageErrorsDesactivate()
    {
        return $this->blogAdminFormControlAffectation()->checkHomePageErrorsDesactivate($this->group,$this->languesPaysId);
    }

    private function errorsListingDelete()
    {
        return $this->blogAdminFormControlAffectation()->ErrorsListingDelete($this->group,$this->languesPaysId);
    }

    private function checkHomePageShowDesactivate()
    {
        return $this->blogAdminFormControlAffectation()->checkHomePageShowDesactivate($this->group,$this->languesPaysId);
    }
    
    private function errorsListingDesactivate()
    {
        return $this->blogAdminFormControlAffectation()->errorsListingDesactivate();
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