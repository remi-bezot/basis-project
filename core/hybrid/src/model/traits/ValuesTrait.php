<?php
declare(strict_types=1);

namespace Core\hybrid\src\model\traits ;

trait ValuesTrait
{
    private function automateValues($values)
    {
        foreach($values as $key1=>$value1)
        {
            $varName = $value1[0];
            $varValue = $value1[1];
            $valuesArray=$varName;

            if(!empty($this->$varName))
            {
                $$varName = $this->$varName;
            }
            elseif(!empty($varValue))
            {
                $$varName = $varValue;
            }
            else
            {
                $$varName = null;
            }
            $array[$valuesArray]=$$varName;
        }
        return $array;
    }
}