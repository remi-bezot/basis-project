<?php
declare(strict_types=1);

class LangueSelectionnee implements LangueSelectionneeInterface
{
    private $langue_selectionnee_manager;
    private $tableau;
    private $postUrl;

    public function __construct()
    {
    }
    
    public function setTableau($tableau)
    {
        $this->tableau=$tableau;
    }

    public function setPostUrl($postUrl)
    {
        $this->postUrl=$postUrl;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }

    private function setLangueSelectionneeManager(LangueSelectionneeManagerInterface $langue_selectionnee_manager)
    {
        $this->langue_selectionnee_manager=$langue_selectionnee_manager;
        return $this->langue_selectionnee_manager;
    }

    private function getLangueSelectionneeManager()
    {
        return self::setLangueSelectionneeManager(new LangueSelectionneeManager);
    }

    public function setPaysLanguesAbrege()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneePaysLanguesAbregeManager();
    }

    public function setPaysLanguesId()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneePaysLanguesIdManager();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesManager();
    }

    public function setlangueSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesManager();
    }

    public function setpaysSelectionneeFormulairesTraductionManager()
    {
        return self::getLangueSelectionneeManager()->paysSelectionneeFormulairesTraductionManager($this->group);
    }

    public function langueSelectionneePaysLanguesAbregeDisplay()
    {
        $pays_langues_abrege = self::setPaysLanguesAbrege();

        return $pays_langues_abrege;
    }

    public function langueSelectionneePaysLanguesIdDisplay()
    {
        $pays_langues_id = self::setPaysLanguesId();

        return $pays_langues_id;
    }

    public function langueSelectionneeFormulaire()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();

        $retour = '<label for="langues_formulaires">'.$this->tableau[$this->postUrl][3].' :</label>

        <select id="langues_formulaires" name="langues_formulaires">
        <option value="">--'.$this->tableau[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $donnee)
        {
            if(empty($tableau_langues[$donnee->pays_langues_langue]))
            {
                $retour .= '<option value="'.$donnee->langues_abrege.'">'.$donnee->langues_nom.'</option>';
                $tableau_langues[$donnee->pays_langues_langue] = 1;
            }

        }

        $retour .= '</select>';

        return $retour;
    }

    public function paysSelectionneeFormulaire()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesManager();

        $retour = '<label for="pays_formulaires">'.$this->tableau[$this->postUrl][1].' : </label>

        <select id="pays_formulaires" name = "pays_formulaires">
        <option value="">--'.$this->tableau[$this->postUrl][2].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $donnee) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($tableau_pays[$donnee->pays_langues_pays]))
            {
                $retour .= '<option name = "pays_select_formulaires" value="'.$donnee->pays_abrege.'">'.$donnee->pays_nom.'</option>';
                $tableau_pays[$donnee->pays_langues_pays] = 1;
            }
   
        }
        $retour .= '</select>';

        return $retour;
    }

    public function langueSelectionneeTraduction()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesManager();

        $retour = '<label for="langues">'.$this->tableau[$this->postUrl][2].' :</label>

        <select id="langues">
        <option value="">--'.$this->tableau[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $donnee)
        {
            if(empty($tableau_langues[$donnee->pays_langues_langue]))
            {
                $retour .= '<option value="'.$donnee->langues_abrege.'">'.$donnee->langues_nom.'</option>';
                $tableau_langues[$donnee->pays_langues_langue] = 1;
            }

        }

        $retour .= '</select>';

        return $retour;
    }

    public function paysSelectionneeTraduction()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesManager();

        $retour = '<label for="pays">'.$this->tableau[$this->postUrl][7].' : </label>

        <select id="pays">
        <option value="">--'.$this->tableau[$this->postUrl][8].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $donnee) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($tableau_pays[$donnee->pays_langues_pays]))
            {
                $retour .= '<option name = "pays_select" value="'.$donnee->pays_abrege.'">'.$donnee->pays_nom.'</option>';
                $tableau_pays[$donnee->pays_langues_pays] = 1;
            }
   
        }
        $retour .= '</select>';

        return $retour;
    }
    
    public function langueSelectionneeFormulaireTraduction()
    {
        $langueSelectionneeFormulairesManager=self::setlangueSelectionneeFormulairesTraductionManager();

        $retour = '<label for="languesFormulaireTraduction">'.$this->tableau[$this->postUrl][3].' :</label>

        <select id="languesFormulaireTraduction" name = "languesTraduction">
        <option value="">--'.$this->tableau[$this->postUrl][4].'--</option>';

        foreach($langueSelectionneeFormulairesManager as $donnee)
        {
            if(empty($tableau_langues[$donnee->pays_langues_langue]))
            {
                $retour .= '<option value="'.$donnee->langues_abrege.'">'.$donnee->langues_nom.'</option>';
                $tableau_langues[$donnee->pays_langues_langue] = 1;
            }

        }

        $retour .= '</select>';

        return $retour;
    }

    public function paysSelectionneeFormulaireTraduction()
    {
        $paysSelectionneeFormulairesManager=self::setpaysSelectionneeFormulairesTraductionManager();

        $retour = '<label for="paysFormulaireTraduction">'.$this->tableau[$this->postUrl][1].' : </label>

        <select id="paysFormulaireTraduction" name = "paysTraduction">
        <option value="">--'.$this->tableau[$this->postUrl][2].'--</option>';

        foreach($paysSelectionneeFormulairesManager as $donnee) // on effectue une boucle pour obtenir les donn�es
        {
            if(empty($tableau_pays[$donnee->pays_langues_pays]))
            {
                $retour .= '<option name = "pays_select" value="'.$donnee->pays_abrege.'">'.$donnee->pays_nom.'</option>';
                $tableau_pays[$donnee->pays_langues_pays] = 1;
            }
   
        }
        $retour .= '</select>';

        return $retour;
    }
}
?>