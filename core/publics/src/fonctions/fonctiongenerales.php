<?php

declare(strict_types=1);

function bbcode_include($langue_pays_abrege)
{
    echo'
<fieldset><legend>Mise en forme</legend>
<input type="button" id="gras" name="gras" value="Gras" onClick="javascript:bbcode(\'[g]\', \'[/g]\');return(false)" />
<input type="button" id="italic" name="italic" value="Italic" onClick="javascript:bbcode(\'[i]\', \'[/i]\');return(false)" />
<input type="button" id="souligné" name="souligné" value="Souligné" onClick="javascript:bbcode(\'[s]\', \'[/s]\');return(false)" />
<input type="button" id="aligner_gauche" class="alignement" name="aligner_gauche" value="Aligner à gauche" />
<input type="button" id="aligner_centre" class="alignement" name="aligner_centre" value="Aligner au centre" />
<input type="button" id="aligner_droite" class="alignement" name="aligner_droite" value="Aligner à droite"/>
<input type="button" id="couleur" name="couleur" value="Ouvrir la palette" onclick="ouvrir_palette(\'mon_formulaire', 'champ_recevant_la_couleur\')" />
<input type="button" id="lien_externe" name="lien_externe" value="Lien externe" onClick="javascript:bbcode(\'[url ext=]\', \'[/url]\');return(false)" />
<input type="button" id="lien_interne" name="lien_interne" value="Lien interne" onClick="ouvrir_lien_interne(\'' . $langue_pays_abrege . '\')" />
<input type="button" id="paragraphe" name="paragraphe" value="Paragraphe" onClick="javascript:bbcode(\'[p]\', \'[/p]\');return(false)" />
<input type="button" id="saut_ligne" name="saut_ligne" value="Saut de ligne" onClick="javascript:bbcode_fin(\'[br/]\');return(false)" />
<select id="bbcode1">
	<option value="">Taille</option>
	<option value="10">10px</option>
	<option value="11">11px</option>
	<option value="12">12px</option>
	<option value="14">14px</option>
	<option value="16">16px</option>
	<option value="18">18px</option>
	<option value="20">20px</option>
	<option value="24">24px</option>
</select>
</fieldset>
';
}

function IsEmail($email1)
{
    $value = preg_match('/^(?:[\w\!\#\$\%\&\'\*\+\-\/\=\?\^\`\{\|\}\~]+\.)*[\w\!\#\$\%\&\'\*\+\-\/\=\?\^\`\{\|\}\~]+@(?:(?:(?:[a-zA-Z0-9_](?:[a-zA-Z0-9_\-](?!\.)){0,61}[a-zA-Z0-9_-]?\.)+[a-zA-Z0-9_](?:[a-zA-Z0-9_\-](?!$)){0,61}[a-zA-Z0-9_]?)|(?:\[(?:(?:[01]?\d{1,2}|2[0-4]\d|25[0-5])\.){3}(?:[01]?\d{1,2}|2[0-4]\d|25[0-5])\]))$/', $email1);
    return (($value === 0) || ($value === false)) ? false : true;
}

function installation_plugin($variable_retour)
{
    echo json_encode($variable_retour);
}
