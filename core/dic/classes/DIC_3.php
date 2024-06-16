<?php

namespace Core\dic\classes;

use Core\dic\classes\SettersSystem;
use Core\dic\classes\ReflectionMethod;

class DIC
{
    private $newArrayInjection;

    /**
     * @var $registry array - Tableau sauvegardant les dépendances
     */
    public $registry = [];

    /**
     * @var $factories array - Tableau sauvegardant les dépendances (Factory)
     */
    public $factories = [];

    /**
     * @var $instances array - Tableau sauvegardant les dépendances (Singleton)
     */
    public $instances = [];

    /**
     * Sauvegarde les dépendances dans le tableau $registry
     * @param $key string Nom de la classe
     * @param $resolver callable Fonction
     */
    
    private $settersSystem;
    private $reflectionMethod;

    public function __construct()
    {
        $this->settersSystem = new SettersSystem;
        $this->reflectionMethod = new ReflectionMethod();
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

    //recupere tableau injection par défaut
    private function defaultInjection()
    {
        $a = new DefaultInjection();
        return $a->defaultDependancesInjection();
    }

    //recupere tableau envoye dans le dic specifique
    public function setNewArrayInjection($newArrayInjection = null)
    {
        return $this->newArrayInjection = $newArrayInjection;
    }

    //met a jour les dependances
    private function correspondenceBetweenClassesAndInterfaces(): array
    {
        if ($this->newArrayInjection !== null) {
            $newArray = array_merge($this->defaultInjection(), $this->newArrayInjection);
            return $newArray;
        }
        return $this->defaultInjection();
    }

    //recupere les classes avec l\'interface fournie
    private function createArrayWithInterfacesClasses($interfaceName)
    {
        return $this->correspondenceBetweenClassesAndInterfaces()[$interfaceName];
    }

    private function isInstantiable($key)
    {
        $reflected_class = new \ReflectionClass($key);
        if ($reflected_class->isInstantiable()) {
            return true;
        }
        return false;
    }

    //return class name or transform interface with default class name
    private function callDependanceName($dependanceName)
    {
        if ($this->isInstantiable($dependanceName) === true) {
            return $dependanceName;
        } else {
            return $this->createArrayWithInterfacesClasses($dependanceName);
        }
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
            //echo $this->settersValue($dependanceName);
        }
        return $value;
    }

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($dependanceName)
    {
        $key = $this->callDependanceName($dependanceName);

        if (!isset($this->instances[$key])) {
            if (isset($this->registry[$key])) {
                $this->instances[$key] = $this->registry[$key]();
            } else {
                $reflected_class = new \ReflectionClass($key);
                $this->checkCorrespondName($dependanceName, $reflected_class);
                if ($reflected_class->isInstantiable()) {
                    $name = $this->settersSystem->settersName($key);
                    $class = $key;
                    $value = $this->settersSystem->settersValue($key);
                    //var_dump($reflected_class->hasMethod($key2));
                    //$metodsClass = $this->returnMethodPublic($reflected_class);
                    //$this->createArrayMethods($class, $arrayMethodsValues,$reflected_class,$key);
                    //var_dump($this->callDependanceName($dependanceName));
                    //var_dump($this->checkCorrespondName($dependanceName, $reflected_class));
                    /*
                      $index = 0;
                      $array = [];
                      foreach ($metods as $metod) {

                      if ($metod->getName() == $key2) {
                      $array[$key] = [
                      $key2 =>
                      [$index => $value]
                      ];

                      $index++;
                      //echo '' . $metod->getName() . '<br/>';
                      //$metod->getName();
                      //$reflected_class->$methodName($value);
                      } else {
                      //var_dump($metod->getName());
                      }
                      }
                     */
                    $constructor = $reflected_class->getConstructor();
                    if ($constructor) {
                        $parameters = $constructor->getParameters();
                        $constructor_parameters = [];
                        foreach ($parameters as $parameter) {
                            if ($parameter->getType()) {
                                $constructor_parameters[] = $this->getInstance($parameter->getType()->getName());
                            } else {
                                $constructor_parameters[] = $parameter->getName();
                            }
                        }

                        $var = $reflected_class->newInstanceArgs($constructor_parameters);
                        if (!empty($array[$key])) {
                            foreach ($array[$key] as $keySet => $arr) {
                                //print_r($arr[0]);
                                $var->$keySet($arr[0]);
                            }
                        }
                        $this->instances[$key] = $var;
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