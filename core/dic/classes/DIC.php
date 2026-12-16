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
    private static $path;
    private static $reflectedClasses = [];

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
            return $dependanceName;
        } elseif (interface_exists($dependanceName)) {
            $default = $this->defaultInjection->defaultDependancesInjection();
            return $default[$dependanceName];
        }
    }

    private function number()
    {
        return self::$number++;
    }

    private function hydrate($donnees, $reflected_class, $var)
    {
        foreach ($donnees as $key => $value) {
            // On récupère le nom du setter correspondant à l'attribut
            $method = 'set' . ucfirst($key);

            // Si le setter correspondant existe.
            if (method_exists($reflected_class->getName(), $method)) {
                //var_dump($reflected_class->getName());
                // On appelle le setter
                $var->$method($value);
            }
        }
    }

    public function createPath($post = null)
    {
        $dependanceName = "Core\model\modelSendDatasController\classes\UrlFormate";
        $initiate = $this->resolveDependance($dependanceName);
        self::$path = $initiate->settersMerge($post);
    }

    public function resolveDependance($dependanceName, $arraySetters = false)
    {
        $donnees = [];
        if (!empty(self::$path)) {
            $donnees = self::$path;
        }
        $this->injectDefaultInjection();
        //var_dump($this->settersSystem());
        if (!empty($this->defaultInjection->defaultSetters()[$dependanceName])) {
            $this->numberTurnSetters = $this->number();
            $setterPath = $this->defaultInjection->defaultSetters()[$dependanceName];

            $setterClass = new $setterPath;
            $arraySetters = $setterClass->setters();
        }
        if (empty(self::$arrayRealDependences[$dependanceName])) {
            self::$arrayRealDependences[$dependanceName] = $this->realDependance($dependanceName);
        }
        if (self::$arrayRealDependences[$dependanceName] !== null) {
            if (class_exists(self::$arrayRealDependences[$dependanceName])) {
                if (empty(self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]])) {
                    self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]] = $this->checkInstance(self::$arrayRealDependences[$dependanceName]);
                }
                if (self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]] !== null) {
                    if (!isset($this->instances[self::$arrayRealDependences[$dependanceName]])) {
                        if (self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]]->isInstantiable()) {
                            $hasConstructor = self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]]->getConstructor();
                            if ($hasConstructor) {
                                $parameters = $hasConstructor->getParameters();
                                $arrayParametersConstructor = [];
                                foreach ($parameters as $param) {
                                    if ($param->getType()) {
                                        $value = $this->resolveDependance($param->getType()->getName(), $arraySetters);
                                        $arrayParametersConstructor[] = $value;
                                    } else {
                                        $arrayParametersConstructor[] = $param->getName();
                                    }
                                }
                                $var = self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]]->newInstanceArgs($arrayParametersConstructor);
                                foreach ($donnees as $value) {
                                    //if (!empty($value["settersValues"])) {
                                    $slug = $value;
                                    $this->hydrate($slug, self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]], $var);
                                    //}
                                }
                                $this->instances[self::$arrayRealDependences[$dependanceName]] = $var;
                            } else {
                                $this->instances[self::$arrayRealDependences[$dependanceName]] = self::$reflectedClasses[self::$arrayRealDependences[$dependanceName]]->newInstance();
                            }
                        } else {
                            
                        }
                    }
                    return $this->instances[self::$arrayRealDependences[$dependanceName]];
                }
            }
        }
    }

    /**
     * Permet de récupérer les dépendances pour créer un singleton
     */
    public function getInstance($dependanceName, $specificsDependances = null)
    {
        //$method = "setCountryLanguage";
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