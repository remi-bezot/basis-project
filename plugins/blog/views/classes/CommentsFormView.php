<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;
use Core\model\modelSendDatasController\interfaces\ArraysInterface;
use Core\model\modelSendDatasController\classes\Arrays;

class CommentsFormView
{
    use CountryLanguageTrait;

    private $Arrays;
    private $traductionStatiqueBlog;

    private function arraysInterface(ArraysInterface $Arrays)
    {
        return $this->Arrays = $Arrays;
    }

    private function arrays()
    {
        return self::arraysInterface(new Arrays);
    }

    protected function filetotab($array)
    {
        return self::arrays()->filetotab($array);
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = self::filetotab($traductionStatiqueBlog);
    }

    public function showFormComments()
    {
        $countryLanguageAbbreviated = self::CountryLanguageAbbreviated();

        $return = '<form id = "formulaire" class="formulaire_commentaires" method="post" action="" name="formulaire_ajout_commentaire">
        <fieldset><legend>Formulaire</legend>
        <label for="pseudo">Pseudo *</label><input type="text" size = "50" maxlenght="100" id="pseudo" name="pseudo">' . $this->traductionStatiqueBlog[$countryLanguageAbbreviated][10] . '<br>
        <label for="commentaire">Votre commentaire *</label><textarea cols="50" rows="10" id="commentaire" maxlenght="300" name="commentaire"></textarea> (Max 300 caractères)<br>
        <p id = "adresse1"><label for="adresse1_lab">Adresse 1 *</label><input type="text" id="adresse1_lab" name="adresse1" maxlength="50" value="Adresse" tabindex="7"> (' . $this->traductionStatiqueBlog[$countryLanguageAbbreviated][10] . ')</p>
        <p id = "adresse2"><label for="adresse2_lab">Adresse 2 *</label><input type="text" id="adresse2_lab" name="adresse2" maxlength="50" tabindex="8"> (' . $this->traductionStatiqueBlog[$countryLanguageAbbreviated][10] . ')</p>
        <p id = "adresse3"><label for="adresse3_lab">Adresse 3 *</label><input type="text" id="adresse3_lab" name="adresse3" maxlength="50" tabindex="9"> (' . $this->traductionStatiqueBlog[$countryLanguageAbbreviated][10] . ')</p>
        </fieldset>
        <input class = "ajout_commentaire" type="hidden" name="action" value="ajout_commentaire" />
        <p id = "envoiok"><input type="hidden" id="envoiok_lab" name="envoiok" value="envoiok"/></p>
        <input id = "bouton" class = "soumission_formulaire_commentaire" type="submit" name="gestion_pages_ajout" value="Envoyer" />
        </form>';

        return $return;
    }
}