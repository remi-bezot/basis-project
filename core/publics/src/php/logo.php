<?php
use \Plugins\multiLanguage\hybrid\src\model\classes\LangueSelectionnee ;
$langageSelected = new LangueSelectionnee();
$langageCountryAbbreviated = $langageSelected->languageCountryAbbreviated();
echo"<div id='logo_titre'><div class='logo'><a href='$langageCountryAbbreviated/'>";
?>
<img src="core/allFiles/pictures/amacvpav8.png" alt = "Logo officiel de l'entreprise AMACVPA'" width="250" height="300" class="logo1"/>
</a></div>