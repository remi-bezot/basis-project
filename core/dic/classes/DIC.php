<?php

namespace Core\dic\classes;

use Core\dic\classes\SettersSystem;
use Core\dic\classes\ReflectionMethod;
use Core\dic\classes\Dependences;
use Core\dic\classes\DefaultInjection;

class DIC
{
    public $registry = [];
    public $factories = [];
    public $instances = [];
    private $settersSystem;
    private $reflectionMethod;
    private $dependences;
    private static $number = 0;
    private $numberTurnSetters = 0;
    private $defaultInjection;
    private static $arrayRealDependences = [];

    public function __construct()
    {
        $this->reflectionMethod = new ReflectionMethod();
        $this->dependences = new Dependences();
    }

    private function injectDefaultInjection()
    {
        $this->defaultInjection = new DefaultInjection();
    }

    private function settersSystem()
    {
        $this->settersSystem = new SettersSystem;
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

    public function setNewArrayInjection($newArrayInjection = null)
    {
        
    }

    private function checkInstance($dependanceName)
    {
        if ($dependanceName !== null) {
            try {
                $reflected_class = new \ReflectionClass($dependanceName);
                return $reflected_class;
            } catch (\Exception $e) {
                echo 'Exception reçue : ', $e->getMessage(), "\n";
            }
        }
    }

    private function realDependance($dependanceName)
    {
        if (class_exists($dependanceName)) {
            self::$arrayRealDependences[$dependanceName] = $dependanceName;
            return $dependanceName;
        } elseif (interface_exists($dependanceName)) {
            $default = $this->defaultInjection->defaultDependancesInjection();
            self::$arrayRealDependences[$dependanceName] = $default[$dependanceName];
            return $default[$dependanceName];
        } else {
            //echo'ko';
        }
        //$reflected_class = $this->checkInstance($dependanceName);
    }

    private function number()
    {
        return self::$number++;
    }

    public function resolveDependance($dependanceName, $arraySetters = false)
    {
        $this->injectDefaultInjection();
        $this->settersSystem();

        if (!empty($this->defaultInjection->defaultSetters()[$dependanceName])) {
            $this->numberTurnSetters = $this->number();
            $setterPath = $this->defaultInjection->defaultSetters()[$dependanceName];
            $setterClass = new $setterPath;
            $arraySetters = $setterClass->setters();
        }
        if (empty(self::$arrayRealDependences[$dependanceName])) {
            $newDependanceName = $this->realDependance($dependanceName);
        } else {
            $newDependanceName = self::$arrayRealDependences[$dependanceName];
        }
        if ($newDependanceName !== null)
            if (class_exists($newDependanceName)) {
                $reflected_class = $this->checkInstance($newDependanceName);
                if ($reflected_class !== null) {
                    if (!isset($this->instances[$newDependanceName])) {

                        if ($reflected_class->isInstantiable()) {

                            $hasConstructor = $reflected_class->getConstructor();

                            if ($hasConstructor) {

                                $parameters = $hasConstructor->getParameters();

                                $arrayParametersConstructor = [];
                                foreach ($parameters as $param) {
                                    if ($param->getType()) {
                                        $arrayParametersConstructor[] = $this->resolveDependance($param->getType()->getName(), $arraySetters);
                                    } else {
                                        $arrayParametersConstructor[] = $param->getName();
                                    }
                                }
                                $var = $reflected_class->newInstanceArgs($arrayParametersConstructor);
                                $val = $this->settersSystem->settersNameValues($newDependanceName, $this->numberTurnSetters, $arraySetters);

                                if ($val !== null) {
                                    foreach ($val as $key => $value) {
                                        $var->$key($value);
                                    }
                                }
                                $this->instances[$newDependanceName] = $var;
                            } else {
                                $this->instances[$newDependanceName] = $reflected_class->newInstance();
                            }
                        } else {
                            
                        }
                    }
                    return $this->instances[$newDependanceName];
                }
            }
    }

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($dependanceName, $specificsDependances = null)
    {
        $key = $this->dependences->arrayDependancesName($dependanceName, $specificsDependances);
        if (!empty($key)) {
            if (!isset($this->instances[$key])) {
                if (isset($this->registry[$key])) {
                    $this->instances[$key] = $this->registry[$key]();
                } else {
                    $reflected_class = new \ReflectionClass($key);
                    if ($reflected_class->isInstantiable()) {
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
                            $this->instances[$key] = $reflected_class->newInstanceArgs($constructor_parameters);
                        } else {
                            $this->instances[$key] = $reflected_class->newInstance();
                        }
                    } else {
                        $this->instances[$key] = $this->defaultInjection()[$key];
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