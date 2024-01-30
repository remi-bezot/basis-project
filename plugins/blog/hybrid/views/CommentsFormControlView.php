<?php
declare(strict_types=1);

namespace Plugins\blog\hybrid\views ;

class CommentsFormControlView
{        
    private $commentsFormControl;

    private function commentsFormControlInterface(\Plugins\blog\hybrid\src\model\interfaces\CommentsFormControlInterface $commentsFormControl)
    {
        $this->commentsFormControl=$commentsFormControl;
        return $this->commentsFormControl;
    }

    private function commentsFormControlAssignment()
    {
       return self::commentsFormControlInterface(new \Plugins\blog\hybrid\src\model\classes\CommentsFormControl);
    }
}