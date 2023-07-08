<?php
namespace Core\publics\src\model\classes ;

class ModelBdd extends PDO2
{
    // Table de la base de donn�es
    protected $table;

    // Instance de connexion
    private $db;

    public function requete(string $sql, array $attributs = null)
    {
    // On r�cup�re l'instance de Db
        $this->db = Db::getInstance();

    // On v�rifie si on a des attributs
        if($attributs !== null)
        {
            // Requ�te pr�par�e
            $query = $this->db->prepare($sql);
            $query->execute($attributs);
            return $query;
        }
        else
        {
            // Requ�te simple
            return $this->db->query($sql);
        }
    }
}