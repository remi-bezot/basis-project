<?php

namespace Core\libs;

trait AutomationValues
{
    private $finalArray = [];
    private static $i = 0;

    public function constructArraySetter(string $setterName, $values): array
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
            //print_r($arrays);
            if (!is_string($key)) {
                //print_r($arrays);
                foreach ($arrays as $key2 => $arr) {
                    $setterName = $key2;
                    $values = $arr;
                    if (is_string($setterName)) {
                        $newArr = $this->constructArraySetter($setterName, $values);
                    }
                }
                //if (is_array($values) && is_string($setterName)) {
            } else {
                //$newArr[$key] = $arrays;
            }
        }
        return $newArr;
    }

    public function checkKey($key, $value)
    {
        if (!is_string($key)) {
            foreach ($value as $setterName => $values) {
                if (is_string($setterName)) {
                    return $this->constructArraySetter($setterName, $values);
                    //$array[$keyCheck] = $valueFinal;
                    //return $array;
                } else {
                    return 'error';
                }
            }
        }
    }

    public function hydrateSetters(array $datas)
    {
        foreach ($this->checkArrayValues($datas) as $key => $value) {
            //$this->checkKey($key,$value);
            //print_r($value);
            // On récupère le nom du setter correspondant à l'attribut
            //$method = 'set' . ucfirst($key);
            $method = $key;
            // Si le setter correspondant existe.
            if (method_exists($this, $key)) {
                if (is_array($value)) {
                    if (!empty($value[self::$i])) {
                        $this->$method($value[self::$i]);
                    }
                } else {
                    $this->$method($value);
                }
            }
        }
    }

    public function checkArrayValues($array)
    {
        foreach ($array as $key => $value) {
            if (!is_string($key)) {

                foreach ($value as $key2 => $value2) {
                    if (is_string($key2)) {
                        $this->finalArray[$key2] = $value2;
                    }
                }
            } else {
                $this->finalArray[$key] = $value;
            }
        }
        return $this->finalArray;
    }
    
    public function numberCallInstance()
    {
        return self::$i++;
    }
}