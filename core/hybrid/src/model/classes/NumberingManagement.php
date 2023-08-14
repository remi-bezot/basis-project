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
    
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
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
    public function previous()
    {
        return $this->currentPage-1;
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
    
    public function valueBeginEnd()
    {
        $previous = self::previous();
        if($this->numberShow == 1)
        {
            $begin = $this->currentPage;
            $end = $this->currentPage;
        }

        if($this->numberShow > 1 && $this->currentPage == 1)
        {
            $begin = 1;
            $end = $begin*$this->numberShow;
        }
        elseif($this->numberShow > 1 && $this->currentPage != 1)
        {
            $begin = ($previous * $this->numberShow)+1;
            $end = ($previous * $this->numberShow)+$this->numberShow;
        }
        return [$begin,$end];
    }
    
    public function valueBegin()
    {
        [$begin,$end]=self::valueBeginEnd();
        unset($end);
        return $begin;
    }

    public function valueEnd()
    {
        [$begin,$end]=self::valueBeginEnd();
        unset($begin);
        return $end;
    }
}