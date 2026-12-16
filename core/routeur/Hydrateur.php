<?php

namespace Core\routeur;

use Exception;

/**
 * Class Hydrateur
 * 
 * Cette classe est responsable de l'hydratation des objets à partir d'un tableau de données.
 */
class Hydrateur
{
    /**
     * Hydrate un objet à partir d'un tableau de données.
     *
     * @param array $donnees Données à utiliser pour hydrater l'objet.
     * @param object $class Instance de la classe à hydrater.
     * @throws Exception Si le setter n'existe pas.
     */
    public function hydrate(array $donnees, object $class): void
    {
        foreach ($donnees as $key => $value) {
            $method = 'set' . ucfirst($key);
            if (method_exists($class, $method)) {
                $class->$method($value);
            } else {
                throw new Exception("Setter method '$method' does not exist in class " . get_class($class));
            }
        }
    }
}