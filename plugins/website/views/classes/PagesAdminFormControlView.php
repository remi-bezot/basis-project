<?php

declare(strict_types=1);

namespace Plugins\website\views\classes;

use Plugins\website\model\modelSendDatasController\interfaces\PagesAdminFormControlInterface;
use Plugins\website\model\modelSendDatasController\classes\PagesAdminFormControl;

class PagesAdminFormControlView
{
    private $pagesAdminFormControl;
    private $metaTitle;
    private $metaDescription;
    private $metaUrl;
    private $oldUrl;
    private $pageTitle;
    private $pageMessage;
    private $indexationStatus;
    private $publicationStatus;
    private $group;
    private $langageCountryId;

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

    public function setCountryLanguageId($langageCountryId)
    {
        $this->langageCountryId = $langageCountryId;
    }

    //end setters

    protected function pagesAdminFormControl(PagesAdminFormControlInterface $pagesAdminFormControl)
    {
        $this->pagesAdminFormControl = $pagesAdminFormControl;
        return $this->pagesAdminFormControl;
    }

    protected function pagesAdminFormControlAffectation()
    {
        return self::pagesAdminFormControl(new PagesAdminFormControl);
    }

    private function nbErrorsNew()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $pagesAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $pagesAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $pagesAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $pagesAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $pagesAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $pagesAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $pagesAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $pagesAdminFormControlAffectation->nbErrorsNew();
    }

    private function errorsListingNew()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $pagesAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $pagesAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $pagesAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $pagesAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $pagesAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $pagesAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $pagesAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $pagesAdminFormControlAffectation->errorsListingNew();
    }

    private function nbErrorsUpdate()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $pagesAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $pagesAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $pagesAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $pagesAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $pagesAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $pagesAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $pagesAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $pagesAdminFormControlAffectation->nbErrorsUpdate();
    }

    private function errorsListingUpdate()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setMetaTitle($this->metaTitle);
        $pagesAdminFormControlAffectation->setMetaDescription($this->metaDescription);
        $pagesAdminFormControlAffectation->setMetaUrl($this->metaUrl);
        $pagesAdminFormControlAffectation->setOldUrl($this->oldUrl);
        $pagesAdminFormControlAffectation->setPageTitle($this->pageTitle);
        $pagesAdminFormControlAffectation->setPageMessage($this->pageMessage);
        $pagesAdminFormControlAffectation->setIndexationStatus($this->indexationStatus);
        $pagesAdminFormControlAffectation->setPublicationStatus($this->publicationStatus);
        return $pagesAdminFormControlAffectation->errorsListingUpdate();
    }

    private function checkHomePageErrors()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setGroup($this->group);
        $pagesAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $pagesAdminFormControlAffectation->checkHomePageErrors();
    }

    private function checkHomePageErrorsDesactivate()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setGroup($this->group);
        $pagesAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $pagesAdminFormControlAffectation->checkHomePageErrorsDesactivate();
    }

    private function errorsListingDelete()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setGroup($this->group);
        $pagesAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $pagesAdminFormControlAffectation->ErrorsListingDelete();
    }

    private function checkHomePageShowDesactivate()
    {
        $pagesAdminFormControlAffectation = self::pagesAdminFormControlAffectation();
        $pagesAdminFormControlAffectation->setGroup($this->group);
        $pagesAdminFormControlAffectation->setLanguesPaysId($this->langageCountryId);
        return $pagesAdminFormControlAffectation->checkHomePageShowDesactivate();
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