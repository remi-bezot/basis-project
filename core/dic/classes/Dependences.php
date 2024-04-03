<?php

namespace Core\dic\classes;

class Dependences
{
    private $newArrayInjection;
    private $specificsDependances;

    /*
      //recupere tableau injection par défaut
      private function defaultInjection()
      {
      $a = new DefaultInjection();
      return $a->default();
      }
     */
    //recupere tableau envoye dans le dic specifique
    public function setNewArrayInjection($newArrayInjection = null)
    {
        return $this->newArrayInjection = $newArrayInjection;
    }

    private function constructFinalDependances($newArrayInjection)
    {
        if ($newArrayInjection !== null) {
            return $this->addDependances($newArrayInjection);
        } else {
            return $this->defaultInjection();
        }
    }

    //met a jour les dependances
    private function correspondenceBetweenClassesAndInterfaces(): array
    {
        if ($this->newArrayInjection !== null) {
            return $this->addDependances();
            //array_merge($this->defaultInjection(), $this->newArrayInjection);
            //return $newArray;
        }
        return $this->defaultInjection();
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
    public function callDependanceName($dependanceName, $specificDependance = null)
    {
        if ($this->isInstantiable($dependanceName) === true) {
            return $dependanceName;
        } else {
            $finalDependances = $this->constructFinalDependances($specificDependance);
            //var_dump($finalDependances);
            return $this->createArrayWithInterfacesClasses($dependanceName);
        }
    }

    private function setSpecificsDependances($specificsDependances)
    {
        $this->specificsDependances = $specificsDependances;
    }

    //recupere tableau injection par défaut
    private function defaultInjection()
    {
        $a = new DefaultInjection();
        return $a->defaultDependancesInjection();
    }

    private function addDependances($specificsDependances)
    {
        return array_merge($this->defaultInjection(), $specificsDependances);
    }

    private function finalDependances($specificsDependances = null)
    {
        if ($this->setSpecificsDependances($specificsDependances) !== null) {
            return $this->addDependances($specificsDependances);
        } else {
            return $this->defaultInjection();
        }
    }

    //recupere les classes avec l\'interface fournie
    public function arrayDependancesName($dependanceName, $specificsDependances = null)
    {
        //si classe déjà instanciable pas de traitement spécifique
        if ($this->isInstantiable($dependanceName)) {
            return $dependanceName;
        } else {
            if (!empty($this->finalDependances($specificsDependances)[$dependanceName])) {
                $value = $this->finalDependances($specificsDependances)[$dependanceName];
                if ($this->isInstantiable($value)) {
                    return $value;
                } else {
                    return $value;
                }
            }
        }
    }
}