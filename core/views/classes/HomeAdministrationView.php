<?php

namespace Core\views\classes;

class HomeAdministrationView implements \Core\views\interfaces\HomeAdministrationViewInterface
{
    private function renderForm($action, $inputActionValue, $submitValue, $rootForm = '')
    {
        return '<form method="post" action="' . $rootForm . $action . '" name="formulaire_gestion_' . $inputActionValue . '">
                    <input type="hidden" name="action" value="' . $inputActionValue . '" />
                    <input type="submit" name="' . $inputActionValue . '" value="' . $submitValue . '" />
                </form>';
    }
    
    public function menuDefault($rootForm)
    {
        return '<div class="affichage_administration">
                    <p>Vous êtes dans la partie d\'administration, faites votre choix</p>
                    ' . $this->renderForm('management-plugins', 'gestion_traduction', 'Gestion des plugins', $rootForm) . '
                    ' . $this->renderForm('management-structurals', 'gestion_pages', 'Gestion de la structure', $rootForm) . '
                    ' . $this->renderForm('management-interfaces', 'gerer_qualifications', 'Gestion des interfaces', $rootForm) . '
                    ' . $this->renderForm('management-menus', 'gerer_competences', 'Gestion des menus', $rootForm) . '
                    ' . $this->renderForm('', 'gerer_modules', 'Gérer les modules') . '
                </div>';
    }
/*
    public function menuDefault($rootForm)
    {
        $return = '<div class="affichage_administration">
<p>Vous êtes dans la partie d\'administration, faites votre choix</p>
<form method="post" action="' . $rootForm . 'management-plugins" name="formulaire_gestion_traduction">
<input type="hidden" name="action" value="gestion_traduction" />
<input type="submit" name="gestion_traduction" value="Gestion des plugins" /></form>

<form method="post" action="' . $rootForm . 'management-structurals" name="formulaire_gestion_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Gestion de la structure" />
</form>

<form method="post" action="' . $rootForm . 'management-interfaces" name="formulaire_gestion_qualification">
<input type="hidden" name="action" value="gerer_qualifications" />
<input type="submit" name="gerer_qualifications" value="Gestion des interfaces" />
</form>

<form method="post" action="' . $rootForm . 'management-menus" name="formulaire_gestion_competences">
<input type="hidden" name="action" value="gerer_competences" />
<input type="submit" name="gerer_competences" value="Gestion des menus" />
</form>

<form method="post" action="" name="formulaire_gestion_plugin">
<input type="hidden" name="action" value="gerer_modules" />
<input type="submit" name="gerer_modules" value="Gérer les modules" />
</form>
';
        return $return;
    }
    */
}