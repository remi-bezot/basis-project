<?php

namespace Core\dic\classes;

use Core\dic\classes\SettersSystem;
use Core\dic\classes\ReflectionMethod;
use Core\dic\classes\Dependences;

class DIC
{
    public $registry = [];
    public $factories = [];
    public $instances = [];
    private $settersSystem;
    private $reflectionMethod;
    private $dependences;
    private static $number = 0;

    public function __construct()
    {
        $this->settersSystem = new SettersSystem();
        $this->reflectionMethod = new ReflectionMethod();
        $this->dependences = new Dependences();
    }

    public function __destruct()
    {
        self::$number++;
    }

    public function set($key, Callable $resolver)
    {
        $this->registry[$key] = $resolver;
    }

    /**
     * Sauvegarde les dépendances dans le tableau $factories (Factory)
     * @param $key string Nom de la classe
     * @param $resolver callable Fonction
     */
    public function setFactory($key, Callable $resolver)
    {
        $this->factories[$key] = $resolver;
    }

    /**
     * Sauvegarde les dépendances dans le tableau $instances (Singleton)
     */
    public function setInstance($instance)
    {
        $reflection = new \ReflectionClass($instance);
        $this->instances[$reflection->getName()] = $instance;
    }

    private function createArrayMethods($class, $arrayMethodsName, $reflected_class, $key)
    {
        foreach ($this->reflectionMethod->returnMethodsPublic($reflected_class) as $metod) {

            if ($metod->getName() == $this->settersName($key)) {
                $array[$class] = [
                    $arrayMethodsName =>
                    [$index => $this->settersValue($key)]
                ];

                $index++;
            } else {
                
            }
        }
        return $array;
    }

    private function checkCorrespondName($dependanceName, $reflected_class)
    {
        $value = 0;
        //echo $reflected_class;
        //$metod->getName()
        //echo $this->settersName($dependanceName);
        //$this->returnNameMethodsReflected($reflected_class);
        //print_r($this->returnMethodsPublic($reflected_class));
        //$name = 'Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage';

        if (in_array($this->settersSystem->settersName($dependanceName), $this->reflectionMethod->returnNameMethodsReflected($reflected_class))) {
            //echo $this->settersName($dependanceName);
            $value = $this->settersValue($dependanceName);
        }
        return $value;
    }

    public function setNewArrayInjection($newArrayInjection = null)
    {
        
    }

    private function test($dependanceName = 'Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage')
    {
        $arrayReflect['Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage'] = ['setGroup', 'setPost'];
        $arrayUser['Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage'] = ['setGroup' => [150, 100], 'setPost' => ['merci']];
        $index = 0;
        foreach ($arrayReflect[$dependanceName] as $setterName) {
            $newArray[$setterName] = $arrayUser[$dependanceName][$setterName][$index];
        }
        //print_r($newArray);
    }

    private function checkInstance($dependanceName)
    {
        $reflected_class = new \ReflectionClass($dependanceName);
        return $reflected_class;
    }

    private function realDependance($dependanceName)
    {
        $reflected_class = $this->checkInstance($dependanceName);

        if ($reflected_class->isInstantiable()) {
            return $dependanceName;
        } elseif ($reflected_class->isInterface()) {
            $defautInjection = new DefaultInjection();
            $default = $defautInjection->defaultDependancesInjection();
            return $default[$dependanceName];
        } else {
            
        }
    }

    public function resolveDependance($dependanceName,$arraySetters=false)
    {
        $defautInjection = new DefaultInjection();
        if(!empty($defautInjection->defaultSetters()[$dependanceName]))
        {
            $setterPath = $defautInjection->defaultSetters()[$dependanceName];
            $setterClass = new $setterPath;
            $arraySetters = $setterClass->setters();
        }
        $newDependanceName = $this->realDependance($dependanceName);
        $reflected_class = $this->checkInstance($newDependanceName);
        $test = new SettersSystem();

//var_dump($test->settersValues($newDependanceName));

        if (!isset($this->instances[$newDependanceName])) {
            //$reflected_class = new \ReflectionClass($dependanceName);

            if ($reflected_class->isInstantiable()) {

                $constructor = $reflected_class->getConstructor();

                if ($constructor) {
                    $parameters = $constructor->getParameters();
                    $arrayConstructor = [];
                    foreach ($parameters as $param) {
                        if ($param->getType()) {


                            $arrayConstructor[] = $this->resolveDependance($param->getType()->getName(),$arraySetters);
                        } else {
                            $arrayConstructor[] = $param->getName();
                        }
                    }
                    $var = $reflected_class->newInstanceArgs($arrayConstructor);
                    $val = $test->settersNameValues($newDependanceName,$index = 0,$arraySetters);
                    if ($val !== null) {
                        foreach ($val as $key => $value) {
                            $var->$key($value);
                        }
                    }
                    //var_dump($var);
                    $this->instances[$newDependanceName] = $var;
                } else {
                    $this->instances[$newDependanceName] = $reflected_class->newInstance();
                }
            } else {
                
            }
        }
        return $this->instances[$newDependanceName];
    }

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($dependanceName, $specificsDependances = null)
    {
        //echo self::$number;
        //$this->test();

        $key = $this->dependences->arrayDependancesName($dependanceName, $specificsDependances);

//$key = $dependanceName;
//echo $key;
        //$key = $this->dependences->callDependanceName($dependanceName,$specificsDependances);

        if (!empty($key)) {
            if (!isset($this->instances[$key])) {
                if (isset($this->registry[$key])) {
                    $this->instances[$key] = $this->registry[$key]();
                } else {
                    $reflected_class = new \ReflectionClass($key);

                    //$this->checkCorrespondName($dependanceName, $reflected_class);
                    if ($reflected_class->isInstantiable()) {

                        //$name = $this->settersSystem->settersName($key);
                        //$class = $key;
                        //$value = $this->settersSystem->settersValue($key);

                        $constructor = $reflected_class->getConstructor();
                        if ($constructor) {
                            $parameters = $constructor->getParameters();

                            $constructor_parameters = [];
                            foreach ($parameters as $parameter) {

                                if ($parameter->getType()) {
                                    //$key = $this->dependences->arrayDependancesName($parameter->getType()->getName(), $specificsDependances);
//var_dump($key);
                                    $constructor_parameters[] = $this->getInstance($parameter->getType()->getName());

                                    //var_dump($this->getInstance($key));
                                    //$constructor_parameters[] = $this->getInstance($key);
                                } else {
                                    $constructor_parameters[] = $parameter->getName();
                                }
                            }

                            $this->instances[$key] = $reflected_class->newInstanceArgs($constructor_parameters);

                            /*
                              if (!empty($array[$key])) {
                              foreach ($array[$key] as $keySet => $arr) {

                              $var->$keySet($arr[0]);
                              }
                              }
                              $this->instances[$key] = $var;
                             */
                        } else {
                            $this->instances[$key] = $reflected_class->newInstance();
                        }
                    } else {

                        $this->instances[$key] = $this->defaultInjection()[$key];
                        //throw new \Exception('"' . $key . '" is not an instantiable class');
                    }
                }
            }
            return $this->instances[$key];
        }
    }

    public function getFactory($key)
    {
        if (isset($this->instances[$key])) {
            return($this->instances[$key]);
        } else {
            if (isset($this->registry[$key])) {
                $this->factories[$key] = $this->registry[$key]();
            } else {
                $reflected_class = new \ReflectionClass($key);
                if ($reflected_class->isInstantiable()) {
                    $constructor = $reflected_class->getConstructor();
                    if ($constructor) {
                        $parameters = $constructor->getParameters();
                        $constructor_parameters = [];
                        foreach ($parameters as $parameter) {
                            if ($parameter->getType()) {
                                $constructor_parameters[] = $this->getFactory($parameter->getType()->getName());
                            } else {
                                $constructor_parameters[] = $parameter->getDefaultValue();
                            }
                        }
                        $this->factories[$key] = $reflected_class->newInstanceArgs($constructor_parameters);
                    } else {
                        $this->factories[$key] = $reflected_class->newInstance();
                    }
                } else {
                    throw new \Exception('"' . $key . '" is not an instantiable class');
                }
            }
        }
        return $this->factories[$key];
    }
}