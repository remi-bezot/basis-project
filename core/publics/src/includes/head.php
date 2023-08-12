<?php
use \Core\publics\src\model\classes\MetaData ;

        $metaData = new MetaData($currentUrl);
        $metaData->setTitreUrl($urlTitle);
        $metaData->setLanguePaysAbrege($langageCountryAbbreviated);
        $metaData->setQueryParams($queryParams);
        $metaData->setUrl($currentUrl);
        [$count,$metaTitle,$description,$bots,$canonical,$includes,$redirect] = $metaData->MetaDataDisplay();
        ?>
<!DOCTYPE html>
<html lang="<?php echo $langageCountryAbbreviated?>">
    <head>
        <meta charset="utf-8" />
	<base href="<?php echo $root?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
        <script src="core/libs/jquery/jquery_dernier.js"></script>
<?php
	include 'core/libs/jquery/jqueryuimin.php';
	echo'<link rel="stylesheet" href="core/libs/jquery/jquery-ui.min.css"/>';
        
        use \Core\publics\src\model\classes\InclusionFichiersSystemePlugins ;
	$includeFilesSystemPlugins = new InclusionFichiersSystemePlugins;
	$includeFilesSystemPlugins->setPartieSite(1);
	$includeFilesSystemPlugins->setDecoupageStructurel(1);
	$includeFilesSystemPlugins->setTypesExtension(2);
        $includeFilesSystemPlugins->setUrl($urlTitle);

        [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$value)
            {
		echo'<script src="'.$value.'"></script>';
            }
            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        }

        unset($includeFilesSystemPlugins);

		$includeFilesSystemPlugins = new InclusionFichiersSystemePlugins;
		$includeFilesSystemPlugins->setPartieSite(1);
		$includeFilesSystemPlugins->setDecoupageStructurel(15);
		$includeFilesSystemPlugins->setTypesExtension(3);
                $includeFilesSystemPlugins->setUrl($urlTitle);

        [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$valeur)
            {
                include''.($valeur).'';
            }
            unset($valeur);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        }
 
        unset($includeFilesSystemPlugins);

        echo'<title>'.$metaTitle.'</title>
        <meta name="description" content="'.$description.'"/>';
        unset($metaTitle);
        unset($description);

        use \Core\publics\src\model\classes\InclusionFichiersSystemePluginsCss ;
        $inclusionFilesSystemPluginsCss = new InclusionFichiersSystemePluginsCss();
        $inclusionFilesSystemPluginsCss->setPartieSite(1);
        $inclusionFilesSystemPluginsCss->setDecoupageStructurel(15);
        $inclusionFilesSystemPluginsCss->setTypesExtension(1);
        $inclusionFilesSystemPluginsCss->elementsPluginCss();

        $includeFilesSystemPlugins = new InclusionFichiersSystemePlugins();
        $includeFilesSystemPlugins->setPartieSite(1);
        $includeFilesSystemPlugins->setDecoupageStructurel(15);
        $includeFilesSystemPlugins->setTypesExtension(2);
        $includeFilesSystemPlugins->setUrl($urlTitle);

        if($urlTitle == '')
        {
            $includeFilesSystemPlugins->affichage_multiple = 1;
        }

        [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$value)
            {
		if($typeExtension[$key] == 2)
		{
			echo'<script src="'.$value.'"></script>';
		}
            }
            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        }
 
        unset($includeFilesSystemPlugins);

        if(!empty($canonical))
        {
            echo $canonical;
            unset($canonical);
        }
        if(!empty($hreflang_lang))
        {
            echo $hreflang_lang;
            unset($hreflang_lang);
        }
        echo $bots;
        unset($bots);
?>
        <link rel="icon" type="image/x-icon" href="core/allFiles/pictures/amacvpav6.ico" />
        <script src="core/publics/src/js/menu.js"></script>
    </head>