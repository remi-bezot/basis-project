<?php
declare(strict_types=1);
namespace Core\hybrid\src\model ;

class FormatagePost
{
    public function postEmpty($post)
    {
        if(!empty($post))
        {
            $post = $post;
        }
        else
        {
            $post = null;
        }
        
        return $post;
    }
}