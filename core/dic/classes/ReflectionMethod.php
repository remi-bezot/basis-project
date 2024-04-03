<?php

namespace Core\dic\classes;

class ReflectionMethod
{
    //return array object all methods to class
    private function returnMethodsPublic($reflected_class)
    {
        return $reflected_class->getMethods(\ReflectionMethod::IS_PUBLIC);
    }

    public function returnNameMethodsReflected($reflected_class)
    {
        foreach ($this->returnMethodsPublic($reflected_class) as $method) {
            $array[] = $method->getName();
        }
        //print_r($array);
        return $array;
    }
}