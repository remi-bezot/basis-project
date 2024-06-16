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

    private function defaultInjection()
    {
        $a = new DefaultInjection();
        return $a->defaultDependancesInjection();
    }

    public function autowiring($key)
    {
        $array = $this->defaultInjection();
        $reflected_class = new \ReflectionClass($key);
        //var_dump($reflected_class);
        if ($reflected_class->isInstantiable()) {
            $constructor = $reflected_class->getConstructor();
            if ($constructor) {
                $parameters = $constructor->getParameters();
                $arrayParameter = [];
                foreach ($parameters as $parameter) {
                    //si classe ou interface
                    if ($parameter->getType()) {
                        $reflected_class = new \ReflectionClass($parameter->getType()->getName());
                        if ($reflected_class->isInstantiable()) {
                            //return "classe";
                        } else {
                            $interfaceName = $parameter->getType()->getName();
                            $arrayParameter[] = $array[$interfaceName];
                            $tab[] = $array[$interfaceName];
                            //$reflectedClassPara = new \ReflectionClass($array[$interfaceName]);

                            $reflected_class = new \ReflectionClass($array[$interfaceName]);
                            $constructor = $reflected_class->getConstructor();
                            $parameters = $constructor->getParameters();
                            foreach ($parameters as $param) {
                                if ($param->getType()) {
                                    $reflected_class = new \ReflectionClass($param->getType()->getName());
                                    if ($reflected_class->isInstantiable()) {
                                        //return "classe";
                                    } else {
                                        $interfaceName = $param->getType()->getName();

                                        $arrayParameter[] = $array[$interfaceName];
                                        $reflected_class = new \ReflectionClass($array[$interfaceName]);
                                        $constructor = $reflected_class->getConstructor();
                                        if(!$constructor)
                                        {
                                            $tab[] = $array[$interfaceName];
                                            $reflected_class->newInstanceWithoutConstructor();
                                        }
                                    }
                                }
                            }
                            //var_dump($reflected_class->newInstanceArgs($arrayParameter));
                            //return $array[$interfaceName];
                        }
                    } else {
                        $arrayParameter[] = $parameter->getName();
                    }
                }
                print_r($tab);
                return $arrayParameter;
            }
        }
    }

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($key)
    {
        if (!isset($this->instances[$key])) {
            if (isset($this->registry[$key])) {
                $this->instances[$key] = $this->registry[$key];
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