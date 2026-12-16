<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

use Plugins\blog\model\modelSendDatasController\interfaces\BlogAdminFormControlInterface;
use Plugins\blog\model\modelSendDatasController\classes\BlogAdminFormControl;

class BlogAdminFormControlView
{
    private $blogAdminFormControl;
    private $metaUrl;
    private $metaTitle;
    private $metaDescription;
    private $oldUrl;
    private $pageTitle;
    private $pageMessage;
    private $indexationStatus;
    private $publicationStatus;
    private $group;
    private $langageCountryId;

    protected function blogAdminFormControl(BlogAdminFormControlInterface $blogAdminFormControl)
    {
        $this->blogAdminFormControl = $blogAdminFormControl;
        return $this->blogAdminFormControl;
    }

    protected function blogAdminFormControlAffectation()
    {
        return self::blogAdminFormControl(new BlogAdminFormControl);
    }

    //begin setters
    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle = $metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;
    }

    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl = $metaUrl;
    }

    public function setOldUrl($oldUrl)
    {
        $this->oldUrl = $oldUrl;
    }

    public function setPageTitle($pageTitle)
    {
        $this->pageTitle = $pageTitle;
    }

    public function setPageMessage($pageMessage)
    {
        $this->pageMessage = $pageMessage;
    }

    public function setIndexationStatus($indexationStatus)
    {
        $this->indexationStatus = $indexationStatus;
    }

    public function setPublicationStatus($publicationStatus)
    {
        $this->publicationStatus = $publicationStatus;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    public function setLanguesPaysId($langageCountryId)
    {
        $this->langageCountryId = $langageCountryId;
    }

    //end setters

    private function nbErrorsNew()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->nbErrorsNew();
    }

    private function errorsListingNew()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->errorsListingNew();
    }

    private function nbErrorsUpdate()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->nbErrorsUpdate();
    }

    private function errorsListingUpdate()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $blogAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $blogAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $blogAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $blogAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $blogAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $blogAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $blogAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $blogAdminFormControlAffectation->errorsListingUpdate();
    }

    private function checkHomePageErrors()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageErrors();
    }

    private function checkHomePageErrorsDesactivate()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageErrorsDesactivate();
    }

    private function errorsListingDelete()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->ErrorsListingDelete();
    }

    private function checkHomePageShowDesactivate()
    {
        $blogAdminFormControlAffectation = self::blogAdminFormControlAffectation();
        $blogAdminFormControlAffectation->setGroup($this->group);
        $blogAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $blogAdminFormControlAffectation->checkHomePageShowDesactivate();
    }

    private function errorsListingDesactivate()
    {
        return self::blogAdminFormControlAffectation()->errorsListingDesactivate();
    }

    //begin part add
    public function showErrorsNew()
    {
        echo '<p>Il existe ' . self::nbErrorsNew() . ' erreurs';
        foreach (self::errorsListingNew() as $errorsEcho) {
            echo "<p>$errorsEcho</p>";
        }
    }

    //end part add

    public function showErrorsUpdate()
    {
        echo '<p>Il existe ' . self::nbErrorsUpdate() . ' erreurs';
        foreach (self::errorsListingUpdate() as $errorsEcho) {
            echo "<p>$errorsEcho</p>";
        }
    }

    //begin part delete
    public function showErrorsDelete()
    {
        echo '<p>Il existe ' . self::checkHomePageErrors() . ' erreurs';

        foreach (self::errorsListingDelete() as $errorsEcho) {
            echo "<p>$errorsEcho</p>";
        }
    }

    //begin part desactivation
    public function showErrorsDesactivate()
    {
        echo '<p>Il existe ' . self::checkHomePageErrorsDesactivate() . ' erreurs';

        foreach (self::errorsListingDesactivate() as $errorsEcho) {
            echo "<p>$errorsEcho</p>";
        }
    }
    //end part desactivation
}