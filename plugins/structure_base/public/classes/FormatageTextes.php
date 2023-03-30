<?php
declare(strict_types=1);

class FormatageTextes implements FormatageTextesInterface
{

public function traitementTitre($titre_meta)
{
echo'<title>'.$titre_meta.'</title>';
}
public function traitementDescription($description)
{
echo'<meta name="description" content="'.$description.'"/>';
}

public function traitementAjoutCode($texte)
{
$gestionbbcode = new GestionBbCode;
return $gestionbbcode->code($texte);
}

}