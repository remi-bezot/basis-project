<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\traits;

use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlTitle;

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