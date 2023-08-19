<?php
declare(strict_types=1);

namespace Plugins\blog\publics\views ;

//use \Plugins\blog\publics\src\model\interfaces\CommentsFormControlInterface ;
//use \Plugins\blog\publics\src\model\classes\CommentsFormControl ;

class CommentsFormControlView extends \Plugins\blog\hybrid\views\CommentsFormControlView
{
    private $commentsFormControl;

    private $username;
    private $message;
    private $adress1;
    private $adress2;
    private $adress3;
        
    protected function commentsFormControl(\Plugins\blog\publics\src\model\interfaces\CommentsFormControlInterface $commentsFormControl)
    {
        $this->commentsFormControl=$commentsFormControl;
        return $this->commentsFormControl;
    }

    protected function commentsFormControlAffectation()
    {
       return self::commentsFormControl(new \Plugins\blog\publics\src\model\classes\CommentsFormControl);
    }
    
    //begin setters
    public function setUsername($username)
    {
	$this->username=$username;
    }
    
    public function setMessage($message)
    {
        $this->message=$message;
    }
    
    public function setAdress1($adress1)
    {
        $this->adress1=$adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2=$adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3=$adress3;
    }
    //end setters
    
    private function nbErrors()
    {
        $blogAdminFormControlAffectation = self::commentsFormControlAffectation();
        $blogAdminFormControlAffectation->setUsername($this->username);
        $blogAdminFormControlAffectation->setMessage($this->message);
        $blogAdminFormControlAffectation->setAdress1($this->adress1);
        $blogAdminFormControlAffectation->setAdress2($this->adress2);
        $blogAdminFormControlAffectation->setAdress3($this->adress3);
        return $blogAdminFormControlAffectation->nbErrors();
    }

    private function errorsListing()
    {
        $blogAdminFormControlAffectation = self::commentsFormControlAffectation();
        $blogAdminFormControlAffectation->setUsername($this->username);
        $blogAdminFormControlAffectation->setMessage($this->message);
        $blogAdminFormControlAffectation->setAdress1($this->adress1);
        $blogAdminFormControlAffectation->setAdress2($this->adress2);
        $blogAdminFormControlAffectation->setAdress3($this->adress3);
        return $blogAdminFormControlAffectation->errorsListing();
    }

    public function showErrors()
    {
        $return='<p>Il existe '.self::nbErrors().' erreurs';
        foreach(self::errorsListing() as $errorsEcho)
        {
            $return.="<p>$errorsEcho</p>";
        }
        return $return;
    }
}