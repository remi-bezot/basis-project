<?php
if(!empty($tableau_config['titre_general'][$langue_pays_abrege]))
{
    $tableauconfig_lptg = $tableau_config['titre_general'][$langue_pays_abrege];
    echo"<h1 class='titre_general'>$tableauconfig_lptg</h1></div>";
}