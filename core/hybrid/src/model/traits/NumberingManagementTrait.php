<?php
declare(strict_types=1);

namespace Core\hybrid\src\model\traits ;

trait NumberingManagementTrait
{
    private function numberingManagement(\Core\hybrid\src\model\interfaces\NumberingManagementInterface $numberingManagement)
    {
        $this->numberingManagement=$numberingManagement;
        return $this->numberingManagement;
    }

    private function numberingManagementAllocation()
    {
        return self::numberingManagement(new \Core\hybrid\src\model\classes\NumberingManagement);
    }

    public function valueBegin($numberShow,$currentPage)
    {
        return self::numberingManagementAllocation()->valueBegin($numberShow,$currentPage);
    }
    
    public function valueEnd($numberShow,$currentPage)
    {
        return self::numberingManagementAllocation()->valueEnd($numberShow,$currentPage);
    }
}