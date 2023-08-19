<?php
declare(strict_types=1);

namespace Plugins\blog\hybrid\views ;

//use \Plugins\blog\hybrid\src\model\interfaces\CommentsFormControlInterface ;
//use \Plugins\blog\hybrid\src\model\classes\CommentsFormControl ;

class CommentsFormControlView
{        
    private $commentsFormControl;

    private function commentsFormControl(\Plugins\blog\hybrid\src\model\interfaces\CommentsFormControlInterface $commentsFormControl)
    {
        $this->commentsFormControl=$commentsFormControl;
        return $this->commentsFormControl;
    }

    private function commentsFormControlAffectation()
    {
       return self::commentsFormControl(new \Plugins\blog\hybrid\src\model\classes\CommentsFormControl);
    }
}