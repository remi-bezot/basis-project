<?php

namespace Core\dic\classes;

class DIC
{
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
    public function set($key, Callable $resolver)
    {echo 'oui';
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

    private function defaultInjection()
    {
        $a = new DefaultInjection();
        return $a->defaultDependancesInjection();
    }

    private function createArrayWithInterfacesClasses($key)
    {
        return $this->defaultInjection()[$key];
    }

    private function checkType($key)
    {
        $reflected_class = new \ReflectionClass($key);
        if ($reflected_class->isInstantiable()) {
            return true;
        }
        return false;
    }

    private function callKey($key)
    {
        if ($this->checkType($key) === true) {
            return $key;
        } else {
            return $this->createArrayWithInterfacesClasses($key);
        }
    }

    public function getInstanceTest($key)
    {
        $key = $this->callKey($key);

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
                                $constructor_parameters[] = $this->getInstanceTest($parameter->getType()->getName());
                            } else {
                                $constructor_parameters[] = $parameter->getName();
                            }
                        }
                        if ($key != '\Core\controller\classes\MenuController') {
                            $this->instances[$key] = $reflected_class->newInstanceArgs($constructor_parameters);
                        }
                        
                        if ($key == '\Core\controller\classes\MenuController') {
                            
                            //$this->instances[$key] = $reflected_class->newInstanceArgs($constructor_parameters);
                            $var = $reflected_class->newInstanceArgs($constructor_parameters);
                            //$var->setPluginId(3);
                            $this->instances[$key] = $var;
                            //var_dump($var);
                            //$reflectionMethod = new \ReflectionMethod($key, 'setPluginId');
//var_dump($reflectionMethod);
                            //$this->instances[$key] = $reflectionMethod->invokeArgs($reflected_class->newInstanceArgs($constructor_parameters), array(1));
                        }
                        //var_dump($reflected_class->newInstanceArgs($constructor_parameters));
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

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($key)
    {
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
                        print_r($constructor_parameters);
                        $this->instances[$key] = $reflected_class->newInstanceArgs($constructor_parameters);
                    } else {
                        $this->instances[$key] = $reflected_class->newInstance();
                    }
                } else {
                    throw new \Exception('"' . $key . '" is not an instantiable class');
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