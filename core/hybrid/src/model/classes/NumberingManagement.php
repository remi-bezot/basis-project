<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

use Core\hybrid\src\model\interfaces\NumberingManagementInterface ;

class NumberingManagement implements NumberingManagementInterface
{
    public function __construct()
    {
    }
    
    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    /*
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
    }
*/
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
    public function next()
    {
        return $this->currentPage+1;
    }
    
    public function submitPrevious()
    {
        return '<input type="submit" value="'.ucfirst('Précédent').'">';
    }
    
    public function submitNext()
    {
        return '<input type="submit" value="'.ucfirst('Suivant').'">';
    }
    
    public function numberShowPages($nb)
    {
        return ceil($nb/$this->numberShow);
    }
    
    public function valueBeginEnd($numberShow,$currentPage)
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
    
    public function valueBegin($numberShow,$currentPage)
    {
        [$begin,$end]=self::valueBeginEnd($numberShow,$currentPage);
        unset($end);
        return $begin;
    }

    public function valueEnd($numberShow,$currentPage)
    {
        [$begin,$end]=self::valueBeginEnd($numberShow,$currentPage);
        unset($begin);
        return $end;
    }
}