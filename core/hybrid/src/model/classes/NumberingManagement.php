<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

use Core\hybrid\src\model\interfaces\NumberingManagementInterface ;

class NumberingManagement implements NumberingManagementInterface
{
    public function __construct()
    {
    }
    public function mini($currentPage)
    {
        $mini = $currentPage-2;
        return $this->mini=$mini;
    }
    public function maxi($currentPage)
    { 
        $maxi = $currentPage+2;
        return $this->maxi=$maxi;
    }
    public function previous($currentPage)
    {
        return $currentPage-1;
    }
    public function next($currentPage)
    {
        return $currentPage+1;
    }
    
    public function submitPrevious()
    {
        return '<input type="submit" value="'.ucfirst('Précédent').'">';
    }
    
    public function submitNext()
    {
        return '<input type="submit" value="'.ucfirst('Suivant').'">';
    }
    
    public function numberShowPages($nb,$numberShow)
    {
        return ceil($nb/$numberShow);
    }
    
    public function valueBeginEnd($currentPage,$numberShow)
    {
        $previous = self::previous($currentPage);
        if($numberShow == 1)
        {
            $begin = $currentPage;
            $end = $currentPage;
        }

        if($numberShow > 1 && $currentPage == 1)
        {
            $begin = 1;
            $end = $begin*$numberShow;
        }
        elseif($numberShow > 1 && $currentPage != 1)
        {
            $begin = ($previous * $numberShow)+1;
            $end = ($previous * $numberShow)+$numberShow;
        }
        return [$begin,$end];
    }
    
    public function valueBegin($currentPage,$numberShow)
    {
        [$begin,$end]=self::valueBeginEnd($currentPage,$numberShow);
        unset($end);
        return $begin;
    }

    public function valueEnd($currentPage,$numberShow)
    {
        [$begin,$end]=self::valueBeginEnd($currentPage,$numberShow);
        unset($begin);
        return $end;
    }
}