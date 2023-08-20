<?php
declare(strict_types=1);

namespace Plugins\blog\privates\src\model\classes ;

use \Plugins\blog\privates\src\model\interfaces\BlogAdminFormControlInterface ;
use \Core\hybrid\src\model\interfaces\MetaDataMixteInterface ;
use \Core\hybrid\src\model\classes\MetaDataMixte ;
use \Core\hybrid\src\modelManager\interfaces\MetaDataManagerMixteInterface ;
use \Core\hybrid\src\modelManager\classes\MetaDataManagerMixte ;

class BlogAdminFormControl implements BlogAdminFormControlInterface
{
    private $metaDataMixte;
    private $metaDataManagerMixte;

    private $metaTitle;
    private $metaDescription;
    private $metaUrl;
    private $oldUrl;
    private $pageTitle;
    private $pageMessage;
    private $indexationStatus;
    private $publicationStatus;
    private $blogMessagesId;
    private $traductionUrl;
    private $group;
    private $languesPaysId;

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
    private static $errorsPageTitle;
    private static $showErrorPageTitle;
    private static $errorsPageMessage;
    private static $showErrorPageMessage;
    private static $errorsIndexationStatus;
    private static $showErrorIndexationStatus;
    private static $errorsPublicationStatus;
    private static $showErrorPublicationStatus;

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
    
    public function setBlogMessagesId($blogMessagesId)
    {
        $this->blogMessagesId=$blogMessagesId;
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
    
    protected function metaDataMixte(MetaDataMixteInterface $metaDataMixte)
    {
        $this->metaDataMixte=$metaDataMixte;
        return $this->metaDataMixte;
    }

    protected function metaDataMixteAffectation()
    {
       return self::metaDataMixte(new MetaDataMixte);
    }
    private function urlNbAdd()
    {
        $metaDataMixteAffectation = self::metaDataMixteAffectation();
        $metaDataMixteAffectation->setMetaUrl($this->metaUrl);
        return $metaDataMixteAffectation->urlNbAdd();
    }
    
    private function urlNb()
    {
        $metaDataMixteAffectation = self::metaDataMixteAffectation();
        $metaDataMixteAffectation->setMetaUrl($this->metaUrl);
        return $metaDataMixteAffectation->urlNb();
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
    
    private function valueMetaUrl($metaUrl)
    {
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
        return $metaUrl;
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
    
    private function checkMetaUrlAdd($metaUrl)
    {
        if(empty(self::$errorsUrl) && empty(self::$showErrorUrl))
        {
            $errorsUrl=0;
            $showErrorUrl='';

            $metaUrl = self::valueMetaUrl($metaUrl);

                    if(self::urlNbAdd()>=1)
                    {
                        $errorsUrl++;
                        $showErrorUrl = 'L\'url existe déjà<br/>';
                    }
                    if($metaUrl == '')
                    {
                        $errorsUrl++;
                        $showErrorUrl .= 'L\'url est vide, vous devez la remplir<br/>';
                    }
                
                self::$errorsUrl=$errorsUrl;
                self::$showErrorUrl=$showErrorUrl;
            
        }
        return [self::$errorsUrl,self::$showErrorUrl];
    }

    private function metaUrlErrorsAdd($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrlAdd($metaUrl);
        unset($showError);
        return $errors;
    }

    private function metaUrlShowErrorsAdd($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrlAdd($metaUrl);
        unset($errors);
        return $showError;
    }

    private function checkMetaUrlUpdate($metaUrl)
    {
        if(empty(self::$errorsUrl) && empty(self::$showErrorUrl))
        {
            $errorsUrl=0;
            $showErrorUrl='';

            $metaUrl = self::valueMetaUrl($metaUrl);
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
                /*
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
                */
            self::$errorsUrl=$errorsUrl;
            self::$showErrorUrl=$showErrorUrl;
        }
        return [self::$errorsUrl,self::$showErrorUrl];
    }
    
    private function metaUrlErrorsUpdate($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrlUpdate($metaUrl);
        unset($showError);
        return $errors;
    }

    private function metaUrlShowErrorsUpdate($metaUrl)
    {
        [$errors,$showError]=self::checkMetaUrlUpdate($metaUrl);
        unset($errors);
        return $showError;
    }

    private function checkPageTitle($pageTitle)
    {
        if(empty(self::$errorsPageTitle) && empty(self::$showErrorPageTitle))
        {
        $showErrorPageTitle='';
        $errorsPageTitle=0;
        
        if(!empty($this->pageTitle))
        {
            $pageTitle = $this->pageTitle;
        }
        elseif(!empty($pageTitle))
        {
            $pageTitle = $pageTitle;
        }
        else
        {
            $pageTitle = null;
        }
        
        if(empty($pageTitle))
	{
            $errorsPageTitle++;
            $showErrorPageTitle = 'Titre de la page Vide<br/>';
	}
        self::$errorsPageTitle=$errorsPageTitle;
        self::$showErrorPageTitle=$showErrorPageTitle;
        }
        return [self::$errorsPageTitle,self::$showErrorPageTitle];
    }
    
    private function checkPageMessage($pageMessage)
    {
        if(empty(self::$errorsPageMessage) && empty(self::$showErrorPageMessage))
        {
        $showErrorPageMessage='';
        $errorsPageMessage=0;
        
        if(!empty($this->pageMessage))
        {
            $pageMessage = $this->pageMessage;
        }
        elseif(!empty($pageMessage))
        {
            $pageMessage = $pageMessage;
        }
        else
        {
            $pageMessage = null;
        }

        if(empty($pageMessage))
	{
            $errorsPageMessage++;
            $showErrorPageMessage = 'Texte de la page Vide<br/>';
	}
        self::$errorsPageMessage=$errorsPageMessage;
        self::$showErrorPageMessage=$showErrorPageMessage;
        }
        return [self::$errorsPageMessage,self::$showErrorPageMessage];
    }
    
    private function checkIndexationStatus($indexationStatus)
    {
        if(empty(self::$errorsIndexationStatus) && empty(self::$showErrorIndexationStatus))
        {
        $showErrorIndexationStatus='';
        $errorsIndexationStatus=0;
        
        if(!empty($this->indexationStatus))
        {
            $indexationStatus = $this->indexationStatus;
        }
        elseif(!empty($indexationStatus))
        {
            $indexationStatus = $indexationStatus;
        }
        else
        {
            $indexationStatus = null;
        }
        
        if(empty($indexationStatus))
	{
            $errorsIndexationStatus++;
            $showErrorIndexationStatus = 'Aucun choix pour l\'indexation<br/>';
	}
        self::$errorsIndexationStatus=$errorsIndexationStatus;
        self::$showErrorIndexationStatus=$showErrorIndexationStatus;
        }
        return [self::$errorsIndexationStatus,self::$showErrorIndexationStatus];
    }
    
    private function checkPublicationStatus($publicationStatus)
    {
        if(empty(self::$errorsPublicationStatus) && empty(self::$showErrorPublicationStatus))
        {
        $showErrorPublicationStatus='';
        $errorsPublicationStatus=0;
        
        if(!empty($this->publicationStatus))
        {
            $publicationStatus = $this->publicationStatus;
        }
        elseif(!empty($publicationStatus))
        {
            $publicationStatus = $publicationStatus;
        }
        else
        {
            $publicationStatus = null;
        }
        
        if(empty($publicationStatus))
	{
            $errorsPublicationStatus++;
            $showErrorPublicationStatus = 'Aucun choix pour la publication<br/>';
	}
        self::$errorsPublicationStatus=$errorsPublicationStatus;
        self::$showErrorPublicationStatus=$showErrorPublicationStatus;
        }
        return [self::$errorsPublicationStatus,self::$showErrorPublicationStatus];
    }

    private function pageTitleErrors($pageTitle)
    {
        [$errors,$showError]=self::checkPageTitle($pageTitle);
        unset($showError);
        return $errors;
    }
    
    private function pageTitleShowErrors($pageTitle)
    {
        [$errors,$showError]=self::checkPageTitle($pageTitle);
        unset($errors);
        return $showError;
    }
    
    private function pageMessageErrors($pageMessage)
    {
        [$errors,$showError]=self::checkPageMessage($pageMessage);
        unset($showError);
        return $errors;
    }
    
    private function pageMessageShowErrors($pageMessage)
    {
        [$errors,$showError]=self::checkPageMessage($pageMessage);
        unset($errors);
        return $showError;
    }
    
    private function indexationStatusErrors($indexationStatus)
    {
        [$errors,$showError]=self::checkIndexationStatus($indexationStatus);
        unset($showError);
        return $errors;
    }
    
    private function indexationStatusShowErrors($indexationStatus)
    {
        [$errors,$showError]=self::checkIndexationStatus($indexationStatus);
        unset($errors);
        return $showError;
    }
    
    private function publicationStatusErrors($publicationStatus)
    {
        [$errors,$showError]=self::checkPublicationStatus($publicationStatus);
        unset($showError);
        return $errors;
    }
    
    private function publicationStatusShowErrors($publicationStatus)
    {
        [$errors,$showError]=self::checkPublicationStatus($publicationStatus);
        unset($errors);
        return $showError;
    }
    
    public function nbErrors($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $nbError[]=self::metaTitleErrors($metaTitle);
        $nbError[]=self::metaDescriptionErrors($metaDescription);
        //$nbError[]=self::metaUrlErrors($metaUrl);
        $nbError[]=self::pageTitleErrors($pageTitle);
        $nbError[]=self::pageMessageErrors($pageMessage);
        $nbError[]=self::indexationStatusErrors($indexationStatus);
        $nbError[]=self::publicationStatusErrors($publicationStatus);
        //$nbErrors = array_sum($nbError);
        return $nbError;
    }
    
    public function errorsListing($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $errors[]=self::metaTitleShowErrors($metaTitle);
        $errors[]=self::metaDescriptionShowErrors($metaDescription);
        //$errors[]= self::metaUrlShowErrors($metaUrl);
        $errors[]= self::pageTitleShowErrors($pageTitle);
        $errors[]= self::pageMessageShowErrors($pageMessage);
        $errors[]= self::indexationStatusShowErrors($indexationStatus);
        $errors[]= self::publicationStatusShowErrors($publicationStatus);
        return $errors;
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
            $showErrorDelete='Vous ne pouvez pas supprimer la page d\'accueil quand il existe des articles dans la même langue<br/>';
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
    
    public function noErrorsValidationAdd()
    {
        if(self::nbErrorsAdd()==0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    public function noErrorsValidationUpdate()
    {
        if(self::nbErrorsUpdate()==0)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    
    
    //add
    //desactivate
    //delete
    //translate
    public function nbErrorsAdd($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $nbError=self::nbErrors();
        $nbError[]=self::metaUrlErrorsAdd($metaUrl);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function errorsListingAdd($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $errors=self::errorsListing();
        $errors[]=self::metaUrlShowErrorsAdd($metaUrl);
        return $errors;
    }
    
    public function nbErrorsUpdate($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $nbError=self::nbErrors();
        $nbError[]=self::metaUrlErrorsUpdate($metaUrl);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function errorsListingUpdate($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $errors=self::errorsListing();
        $errors[]=self::metaUrlShowErrorsUpdate($metaUrl);
        return $errors;
    }
    
    public function nbErrorsTranslate($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $nbError=self::nbErrors();
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }

    public function errorsListingTranslate($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $errors=self::errorsListing();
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

    public function checkHomePageErrorsDesactivate($group=null,$languesPaysId=null)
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