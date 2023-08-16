<?php
use \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage ;
$countryLanguage = new CountryLanguage();
$countryLanguageAbbreviated = $countryLanguage->countryLanguageAbbreviated();
echo"<div id='logo_titre'><div class='logo'><a href='$countryLanguageAbbreviated/'>";
?>
<img src="core/allFiles/pictures/amacvpav8.png" alt = "Logo officiel de l'entreprise AMACVPA'" width="250" height="300" class="logo1"/>
</a></div>