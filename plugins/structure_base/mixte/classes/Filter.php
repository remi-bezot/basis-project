<?php
declare(strict_types=1);

class Filter
{
    public function filterDatas($datas)
    {
        $datas = trim($datas);
        $datas = stripslashes($datas);
        $datas = htmlspecialchars($datas);
        return $datas;
    }
    
    public function filterArrayMerge($newArray)
    {
        $result = array();
        foreach($newArray as $key=>$newArrayForeach)
        {
            if(empty($newArrayForeach))
            {
                unset($newArray[$key]);
            }
            else
            {
                $result = array_merge_recursive($result,$newArrayForeach);
            }
        }
        return $result;
    }
    
    public function checkDatas($datas)
    {
        if(!empty($datas))
        {
            if(is_string($datas))
            {
                $datas = self::filterDatas($datas);
            }
        }
        else
        {
            $datas = null;
        }
        return $datas;
    }
}