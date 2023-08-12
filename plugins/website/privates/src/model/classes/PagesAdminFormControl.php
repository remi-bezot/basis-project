<?php
declare(strict_types=1);

namespace Plugins\website\privates\src\model\classes ;

use \Plugins\website\privates\src\model\interfaces\PagesAdminFormControlInterface ;
use \Core\hybrid\src\model\interfaces\MetaDataMixteInterface ;
use \Core\hybrid\src\model\classes\MetaDataMixte ;
use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface ;
use \Core\hybrid\src\modelManager\classes\MetaDataManagerMixte ;

class PagesAdminFormControl implements PagesAdminFormControlInterface
{
    private $metaUrl;
    private $oldUrl;
    private $traductionUrl;

    private static $nbErrors;
    private static $showError;
    private static $errorsTitle;
    private static $showErrorTitle;
    private static $nbErrorsDelete;
    private static $showErrorDelete;
    private static $errorsDescription;
    private static $showErrorDescription;
    private static $errorsUrl;
    private static $showErrorUrl;
        
    protected function metaDataMixte(MetaDataMixteInterface $metaDataMixte)
    {
        $this->metaDataMixte=$metaDataMixte;
        return $this->metaDataMixte;
    }

    protected function metaDataMixteAffectation()
    {
       return self::metaDataMixte(new MetaDataMixte);
    }
    
    protected function metaDataManagerMixte(MetaDataManagerMixteInterface $metaDataManagerMixte)
    {
        $this->metaDataManagerMixte=$metaDataManagerMixte;
        return $this->metaDataManagerMixte;
    }

    protected function metaDataMixteManagerAffectation()
    {
       return self::metaDataManagerMixte(new MetaDataManagerMixte);
    }
    
    //debut setters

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
    
    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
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
    
    public function setTraductionUrl($traductionUrl)
    {
        $this->traductionUrl=$traductionUrl;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setLanguesPaysId($languesPaysId)
    {
        $this->languesPaysId=$languesPaysId;
    }
    
    //fin setters
    
    private function urlNb()
    {
        $metaDataMixteAffectation = self::metaDataMixteAffectation();
        $metaDataMixteAffectation->setMetaUrl($this->metaUrl);
        return $metaDataMixteAffectation->urlNb();
    }
    
    private function urlNbCreating()
    {
        $metaDataMixteAffectation = self::metaDataMixteAffectation();
        $metaDataMixteAffectation->setMetaUrl($this->metaUrl);
        return $metaDataMixteAffectation->urlNbCreating();
    }
    
    private function checkHomePage($group = null,$languesPaysId=null)
    {
        if(!empty($this->group))
        {
            $group = $this->group;
        }
        elseif(!empty($group))
        {
            $group = $group;
        }
        else
        {
            $group = null;
        }
        if(!empty($this->languesPaysId))
        {
            $languesPaysId = $this->languesPaysId;
        }
        elseif(!empty($languesPaysId))
        {
            $languesPaysId = $languesPaysId;
        }
        else
        {
            $languesPaysId = null;
        }

        $datas = self::metaDataMixteManagerAffectation()->checkHomePageExecute($group,$languesPaysId);

        return $datas;
    }

    private function checkMetaTitle($metaTitle)
    {
        if(empty(self::$errorsTitle) && empty(self::$showErrorTitle))
        {
            $showErrorTitle='';
            $errorsTitle=0;
            if(!empty($this->metaTitle))
            {
                $metaTitle = $this->metaTitle;
            }
            elseif(!empty($metaTitle))
            {
                $metaTitle = $metaTitle;
            }
            else
            {
                $metaTitle = null;
            }
            if(empty($metaTitle))
            {
                $errorsTitle++;
                $showErrorTitle = 'Meta Title Vide<br/>';
            }
            self::$errorsTitle = $errorsTitle;
            self::$showErrorTitle = $showErrorTitle;
        }
        return [self::$errorsTitle,self::$showErrorTitle];
    }

    private function metaTitleErrors($metaTitle)
    {
        [$errors,$showError]=self::CheckMetaTitle($metaTitle);
        unset($showError);
        return $errors;
    }

    private function metaTitleShowErrors($metaTitle)
    {
        [$errors,$showError]=self::checkMetaTitle($metaTitle);
        unset($errors);
        return $showError;
    }

    private function checkMetaDescription($metaDescription)
    {
        if(empty(self::$errorsDescription) && empty(self::$showErrorDescription))
        {
            $showErrorDescription='';
            $errorsDescription=0;

            if(!empty($this->metaDescription))
            {
                $metaDescription = $this->metaDescription;
            }
            elseif(!empty($metaDescription))
            {
                $metaDescription = $metaDescription;
            }
            else
            {
                $metaDescription = null;
            }
            if(empty($metaDescription))
            {
                $errorsDescription++;
                $showErrorDescription = 'Meta metaDescription Vide<br/>';
            }
            self::$errorsDescription=$errorsDescription;
            self::$showErrorDescription=$showErrorDescription;
        }
        return [self::$errorsDescription,self::$showErrorDescription];
    }

    private function metaDescriptionErrors($metaDescription)
    {
        [$errors,$showError]=self::checkMetaDescription($metaDescription);
        unset($showError);
        return $errors;
    }

    private function metaDescriptionShowErrors($metaDescription)
    {
        [$errors,$showError]=self::checkMetaDescription($metaDescription);
        unset($errors);
        return $showError;
    }

    private function checkMetaUrl($metaUrl)
    {
        if(empty(self::$errorsUrl) && empty(self::$showErrorUrl))
        {
            $errorsUrl=0;
            $showErrorUrl='';

            if(!empty($this->metaUrl))
            {
                $metaUrl = $this->metaUrl;
            }
            elseif(!empty($metaUrl))
            {
                $metaUrl = $metaUrl;
            }
            else
            {
                $metaUrl = null;
            }
            if($this->oldUrl != $metaUrl)
            {
                if($this->oldUrl !== null)
                {
                    if(self::urlNb()>=1)
                    {
                        $errorsUrl++;
                        $showErrorUrl = 'L\'url existe déjà<br/>';
                    }
                    if(($this->oldUrl != '' && $metaUrl == ''))
                    {
                        $errorsUrl++;
                        $showErrorUrl = 'L\'url est vide, vous devez la remplir<br/>';
                    }
                }
                elseif($this->oldUrl===null)
                {
                    if(self::urlNbCreating()>=1)
                    {
                        $errorsUrl++;
                        $showErrorUrl = 'L\'url existe déjà<br/>';
                    }
                    if($this->oldUrl===null && $metaUrl == '')
                    {
                        $errorsUrl++;
                        $showErrorUrl = 'L\'url est vide, vous devez la remplir<br/>';
                    }
                }
                elseif($this->traductionUrl == '' && $metaUrl != '')
                {
                    $errorsUrl++;
                    $showErrorUrl = 'L\'url n\'est pas vide, vous devez la vider<br/>';
                }
                self::$errorsUrl=$errorsUrl;
                self::$showErrorUrl=$showErrorUrl;
            }
        }
        return [self::$errorsUrl,self::$showErrorUrl];
    }
    
    private function metaUrlErrors($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrl($metaUrl);
        unset($showError);
        return $errors;
    }
    
    private function metaUrlShowErrors($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrl($metaUrl);
        unset($errors);
        return $showError;
    }

    public function nbErrors($metaTitle=null,$metaDescription=null,$metaUrl=null)
    {
        $nbError[]=self::metaTitleErrors($metaTitle);
        $nbError[]=self::metaDescriptionErrors($metaDescription);
        $nbError[]=self::metaUrlErrors($metaUrl);
        $nbErrors = array_sum($nbError);
        unset($nbError);
        return $nbErrors;
    }

    private function checkHomePageNbShow($group=null,$languesPaysId=null)
    {
        if(empty(self::$nbErrorsDelete) && empty(self::$showErrorDelete))
        {
            $datas=self::CheckHomePage($group,$languesPaysId);

            $nbErrorsDelete=0;
            $showErrorDelete='';
            if($datas[0]->count > 1 && $datas[0]->donnees_structure_home == 1)
            {
                $nbErrorsDelete++;
                $showErrorDelete='Vous ne pouvez pas supprimer la page d\'accueil quand il existe des pages dans la même langue<br/>';
            }
            if($datas[0]->donnees_structure_home == 1 && $datas[0]->pays_langues_defaut==1 && $datas[0]->count==1)
            {
                $nbErrorsDelete++;
                $showErrorDelete='Vous ne pouvez pas supprimer la page d\'accueil de la langue par défaut<br/>';
            }
            self::$nbErrorsDelete = $nbErrorsDelete;
            self::$showErrorDelete = $showErrorDelete;
        }
        return [self::$nbErrorsDelete,self::$showErrorDelete];
    }

    public function checkHomePageErrors($group=null,$languesPaysId=null)
    {
        [$errors,$showError]=self::checkHomePageNbShow($group,$languesPaysId);
        unset($showError);
        return $errors;
    }

    private function checkHomePageShow($group=null,$languesPaysId=null)
    {
        [$errors,$showError]=self::checkHomePageNbShow($group,$languesPaysId);
        unset($errors);
        return $showError;
    }

    public function verificationDeleteTrue()
    {
        if(self::checkHomePageErrors()==0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function noErrorsValidation()
    {
        if(self::nbErrors()==0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function errorsListing($metaTitle=null,$metaDescription=null,$metaUrl=null)
    {
        $errors[]=self::metaTitleShowErrors($metaTitle);
        $errors[]=self::metaDescriptionShowErrors($metaDescription);
        $errors[]= self::metaUrlShowErrors($metaUrl);
        return $errors;
    }

    public function ErrorsListingDelete($group,$languesPaysId)
    {
        $errors[]=self::checkHomePageShow($group,$languesPaysId);
        return $errors;
    }

    //partie désactivation

    private function checkHomePageNbShowDesactivate()
    {
        if(empty(self::$nbErrors) && empty(self::$showError))
        {
            $datas=self::CheckHomePage();
            $nbErrors=0;
            $showError='';
            if($datas[0]->count > 1 && $datas[0]->donnees_structure_home == 1)
            {
                $nbErrors++;
                $showError='Vous ne pouvez pas désactiver la page d\'accueil quand il existe des articles dans la même langue<br/>';
            }
            if($datas[0]->donnees_structure_home == 1 && $datas[0]->pays_langues_defaut==1 && $datas[0]->count==1)
            {
                $nbErrors++;
                $showError='Vous ne pouvez pas désactiver la page d\'accueil de la langue par défaut<br/>';
            }
            self::$nbErrors = $nbErrors;
            self::$showError = $showError;
        }
        return [self::$nbErrors,self::$showError];
    }

    public function checkHomePageErrorsDesactivate()
    {
        [$nbErrors,$showError]=self::checkHomePageNbShowDesactivate();
        unset($showError);
        return $nbErrors;
    }
    
    private function checkHomePageShowDesactivate()
    {
        [$nbErrors,$showError]=self::checkHomePageNbShowDesactivate();
        unset($nbErrors);
        return $showError;
    }

    public function errorsListingDesactivate()
    {
        $errors[]=self::checkHomePageShowDesactivate();
        return $errors;
    }

    public function verificationDesactivateTrue()
    {
        if(self::checkHomePageErrorsDesactivate()==0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
}