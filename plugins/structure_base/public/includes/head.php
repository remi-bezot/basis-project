<!DOCTYPE html>
<html lang="<?php echo $langue_pays_abrege?>">
    <head>
        <meta charset="utf-8" />
	<base href="<?php echo $racine?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
        <script src="jquery_dernier.js"></script>
<?php
	include 'jqueryuimin.php';
	echo'<link rel="stylesheet" href="jquery-ui.min.css"/>';

	$inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
	$inclusionfichierssystemeplugins->setPartieSite(1);
	$inclusionfichierssystemeplugins->setDecoupageStructurel(1);
	$inclusionfichierssystemeplugins->setTypesExtension(2);
        $inclusionfichierssystemeplugins->setUrl($var_titre_url);

        [$finalValue,$typeOfExtension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$value)
            {
		echo'<script src="'.$value.'"></script>';
            }
            unset($value);
            unset($finalValue);
            unset($typeOfExtension);
            unset($key);
        }

		$inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
		$inclusionfichierssystemeplugins->setPartieSite(1);
		$inclusionfichierssystemeplugins->setDecoupageStructurel(15);
		$inclusionfichierssystemeplugins->setTypesExtension(3);
                $inclusionfichierssystemeplugins->setUrl($var_titre_url);

        [$finalValue,$typeOfExtension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$valeur)
            {
                include''.($valeur).'';
            }
            unset($valeur);
            unset($finalValue);
            unset($typeOfExtension);
            unset($key);
        }
        $metadata = new MetaData($var_titre_url,$langue_pays_abrege,$query_params,$url_en_cours,new MetaDataManager($dataBaseRequestspdo));
        [$count,$meta_title,$description,$page_title,$robots,$canonique,$includes,$message_page] = $metadata->MetaDataDisplay();

        echo'<title>'.$meta_title.'</title>
        <meta name="description" content="'.$description.'"/>';
        unset($meta_title);
        unset($description);

        $inclusionfichierssystemepluginscss = new InclusionFichiersSystemePluginsCss();
        $inclusionfichierssystemepluginscss->setPartieSite(1);
        $inclusionfichierssystemepluginscss->setDecoupageStructurel(15);
        $inclusionfichierssystemepluginscss->setTypesExtension(1);
        $inclusionfichierssystemepluginscss->elementsPluginCss();

        $inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
        $inclusionfichierssystemeplugins->setPartieSite(1);
        $inclusionfichierssystemeplugins->setDecoupageStructurel(15);
        $inclusionfichierssystemeplugins->setTypesExtension(2);
        $inclusionfichierssystemeplugins->setUrl($var_titre_url);

        if($var_titre_url == '')
        {
            $inclusionfichierssystemeplugins->affichage_multiple = 1;
        }

        [$finalValue,$typeOfExtension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$valeur)
            {
		if($typeOfExtension[$key] == 2)
		{
			echo'<script src="'.$valeur.'"></script>';
		}
            }
            unset($valeur);
            unset($finalValue);
            unset($typeOfExtension);
            unset($key);
        }

        if(!empty($canonique))
        {
            echo $canonique;
            unset($canonique);
        }
        if(!empty($hreflang_lang))
        {
            echo $hreflang_lang;
            unset($hreflang_lang);
        }
        echo $robots;
        unset($robots);
?>
        <link rel="icon" type="image/x-icon" href="images/amacvpav6.ico" />
        <script src="plugins/structure_base/public/js/menu.js"></script>
    </head>