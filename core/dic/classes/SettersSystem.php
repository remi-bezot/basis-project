<?php

namespace Core\dic\classes;

class SettersSystem
{
    private static $number = 0;

    private function newDependanceName($dependanceName)
    {
        $string = "\\";
        if (substr($dependanceName, 0, 1) != $string) {
            $newDependanceName = substr_replace($dependanceName, $string, 0, 0);
        } elseif (substr($dependanceName, 0, 1) == $string) {
            $newDependanceName = substr_replace($dependanceName, "", 0, 1);
        }
        return $newDependanceName;
    }

    private function convertDependanceName($dependanceName, $arraySetters)
    {
        if (is_array($arraySetters)) {
            if (array_key_exists($dependanceName, $arraySetters)) {
                return $arraySetters[$dependanceName];
            } else {
                $newDependanceName = $this->newDependanceName($dependanceName);
                if (array_key_exists($newDependanceName, $arraySetters)) {
                    return $arraySetters[$newDependanceName];
                }
            }
        }
    }

    private function isPresentSetters($dependanceName, $arraySetters)
    {
        //echo $dependanceName;
        if ($this->convertDependanceName($dependanceName, $arraySetters) !== null) {
            return true;
        }
        return false;
    }

    public function settersNameValues($dependanceName, $index = 0, $arraySetters = false)
    {
        //echo ''.self::$number++.'<br/>';
        if ($this->isPresentSetters($dependanceName, $arraySetters) === true) {

            $realName = $this->convertDependanceName($dependanceName, $arraySetters);

            $class = new \ReflectionClass($dependanceName);

            foreach ($realName as $key => $value) {
                $methods = $class->hasMethod($key);
                if ($methods === true) {
                    if(!empty($value[$index]))
                    {
                    $tab[$key] = $value[$index];
                    }
                    else
                    {
                        $tab = null;
                    }
                }
            }
            return $tab;
        }
    }
}