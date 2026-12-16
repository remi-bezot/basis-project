<?php

namespace Core\model\modelCheckDatas\classes;

class ManagementStructuralsCheck implements \Core\model\modelCheckDatas\interfaces\ManagementStructuralsCheckInterface
{
    public function methodListingCheckBox($post)
    {
        if (!empty($post)) {
            return true;
        }
        return false;
    }
}