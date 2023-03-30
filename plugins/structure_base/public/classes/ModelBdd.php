<?php

class ModelBdd extends PDO2
{
    // Table de la base de données
    protected $table;

    // Instance de connexion
    private $db;

    public function requete(string $sql, array $attributs = null)
    {
    // On récupère l'instance de Db
        $this->db = Db::getInstance();

    // On vérifie si on a des attributs
        if($attributs !== null)
        {
            // Requête préparée
            $query = $this->db->prepare($sql);
            $query->execute($attributs);
            return $query;
        }
        else
        {
            // Requête simple
            return $this->db->query($sql);
        }
    }
}