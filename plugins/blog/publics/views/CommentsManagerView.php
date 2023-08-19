<?php
declare(strict_types=1);
namespace Plugins\blog\publics\views ;

//use \Plugins\blog\hybrid\views\CommentsViews ;

use \Plugins\blog\publics\src\modelManager\interfaces\CommentsManagerInterface ;
use \Plugins\blog\publics\src\modelManager\classes\CommentsManager ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class CommentsManagerView
{
    use CountryLanguageTrait;
    
    private $commentsManager;
    
    private $username;
    private $message;
    private $urlTitle;

    public function setUsername($username)
    {
	$this->username=$username;
    }
    
    public function setMessage($message)
    {
        $this->message=$message;
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function commentsManagerInterface(CommentsManagerInterface $commentsManager)
    {
        $this->commentsManager=$commentsManager;
        return $this->commentsManager;
    }

    public function commentsManager()
    {
        return self::commentsManagerInterface(new CommentsManager);
    }

    private function insertCommentsManager()
    {
        $commentsManager = self::commentsManager();
        $commentsManager->setUsername($this->username);
        $commentsManager->setMessage($this->message);
        $commentsManager->setUrlTitle($this->urlTitle);
        return $commentsManager->insertCommentsManager();
    }

    public function showInsertComments()
    {
        //$languageCountryAbbreviated = self::languageCountryAbbreviated();
        $count = self::insertCommentsManager();

        if($count > 0)
        {
            $return = 'Ajout effectué avec succès';
        }
        else
        {
            $return='Erreur dans l\'ajout';
        }

        return $return;
    }

    public function showErrorsAddComments()
    {
        echo '<p>Il existe '.self::checkErrorsAddComments().' erreurs';
        
        foreach(self::errorsListingAddComments() as $errorsEcho)
        {
            echo "<p>$errorsEcho</p>";
        }
    }
}