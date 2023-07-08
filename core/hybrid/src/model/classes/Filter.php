<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

use \Core\hybrid\src\model\interfaces\FilterInterface ;

class Filter implements FilterInterface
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
    
    public function mb_substr($string,$start,$lenght,$encode)
    {
        if(!empty($string))
        {
            $return = mb_substr($string, $start, $lenght,$encode);
        }
        else
        {
            $return = '';
        }
        return $return;
    }
}