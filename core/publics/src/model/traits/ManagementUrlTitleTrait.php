<?php

declare(strict_types=1);

namespace Core\publics\src\model\traits;

use \Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface;
use \Core\hybrid\src\model\classes\ManagementUrlTitle;

trait ManagementUrlTitleTrait
{
    private $ManagementUrlTitle;

    private function managementUrlTitleInterface(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        $this->ManagementUrlTitle = $ManagementUrlTitle;
        return $this->ManagementUrlTitle;
    }

    private function managementUrlTitleAssignment()
    {
        return self::managementUrlTitleInterface(new ManagementUrlTitle);
    }

    public function urlTitle()
    {
        return self::managementUrlTitleAssignment()->urlTitle();
    }
}