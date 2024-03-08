<?php

namespace Core\model\modelManager\settersValues;

use \Core\model\modelManager\settersValuesInterfaces\MenuManagerInterfaceSettersValueInterfaces;

class MenuManagerInterfaceSettersValue implements MenuManagerInterfaceSettersValueInterfaces
{
    public function constructArraySetter(string $setterName, array $values): array
    {
        $array = [$setterName => $values];
        return $array;
    }

    public function newArray($arrays)
    {
        return $arrays;
        //return array_merge_recursive($array1, $array2);
    }

    public function checkArray($array)
    {
        foreach ($array as $key => $arrays) {
            if (!is_string($key)) {
                //print_r($arrays);
                foreach ($arrays as $key2 => $arr) {
                    $setterName = $key2;
                    $values = $arr;
                }
                if (is_array($values) && is_string($setterName)) {
                    $tt = $this->constructArraySetter($setterName, $values);
                    //print_r($tt);
                }
            }
            if (is_array($arrays)) {
                //echo'oui';
            }
        }
    }

    public function returnArray()
    {


        /*
          $setterName = 'setMenuDisposition';
          $values = [1, 3, 4, 5, 8, 9];
          $setMenuDisposition = $this->constructArraySetter($setterName, $values);
          $setterName = 'setMenuDisposition2';
          $values = [1, 3, 4, 5, 8, 9];
          $setMenuDisposition2 = $this->constructArraySetter($setterName, $values);
          //$array = array_merge_recursive($array1, $array2);
          $arrayFinal = $this->newArray($array);
          //return $array;
          print_r($arrayFinal);
         */
        /*
          echo'<pre>';
          print_r($this->constructArray($setterName, $values));
          echo'</pre>';

         */
        $setter1 = ['setMenuDisposition' => [1, 3, 4, 5, 8, 9]];
        //$setter1[] = ['setMenuDisposition' => [1, 3, 4, 5, 8, 9]];
        $this->checkArray($setter1);
        $setter2 = ['setMenuDisposition3' => [1, 2, 10]];

        $setter = array_merge_recursive($setter1, $setter2);
        return $setter;
    }
}