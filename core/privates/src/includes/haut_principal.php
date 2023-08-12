<!DOCTYPE html>
<html lang="<?php echo $langageCountryAbbreviated?>">
    <head>
        <meta charset="utf-8" />
	<meta http-equiv='cache-control' content='no-cache'>
        <meta http-equiv='expires' content='0'>
        <meta http-equiv='pragma' content='no-cache'>
        <meta name="robots" content="noindex" />
        <base href="<?php echo $root?>">
        <title>Partie administration</title>
        <meta name="description" content="Partie administration"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
	<script src="core/libs/jquery/jquery_dernier.js"></script>
        <?php
        $scriptok =(isset($scriptok))?htmlspecialchars($scriptok):'';
        if(empty($scriptjs))
        {
            $scriptjs=null;
        }

        if(!empty($_POST['plugin_id']))
        {
            $plugin_id_post = $_POST['plugin_id'];
        }
        else
        {
            $plugin_id_post='';
        }
        $etat = 1;

        use \Core\privates\src\model\classes\InclusionFichiersSystemePluginsAdmin ;
	$inclusionfichierssystemeplugins = new InclusionFichiersSystemePluginsAdmin;
        //private
        $inclusionfichierssystemeplugins->setPartieSite(2);
        //head
        $inclusionfichierssystemeplugins->setDecoupageStructurel(15);
        //js
        $inclusionfichierssystemeplugins->setTypesExtension(2);
        //$inclusionfichierssystemeplugins->setPost($_POST);
        if(!empty($plugin_id_post))
        {
            $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
        }

        [$valeur_finale,$types_extension,$pluginId1] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($valeur_finale))
        {
            foreach($valeur_finale as $key=>$valeur)
            {
		$pluginId=$pluginId1[$key];
                echo'<script src="'.$valeur.'"></script>';
            }
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
            unset($pluginId1);
            unset($key);
        }

	$inclusionfichierssystemeplugins = new InclusionFichiersSystemePluginsAdmin();
        //private
	$inclusionfichierssystemeplugins->setPartieSite(2);
        //head
	$inclusionfichierssystemeplugins->setDecoupageStructurel(15);
        //php
	$inclusionfichierssystemeplugins->setTypesExtension(3);
        if(!empty($plugin_id_post))
        {
            $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
        }

        [$valeur_finale,$types_extension,$pluginId1] = $inclusionfichierssystemeplugins->elementsPlugin($scriptjs);

        if(!empty($valeur_finale))
        {
            foreach($valeur_finale as $key=>$valeur)
            {
		$pluginId=$pluginId1[$key];
                include ''.($valeur).'';
            }
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
            unset($pluginId1);
            unset($key);
        }
        
        use \Core\privates\src\model\classes\InclusionFichiersSystemePluginsCssAdmin ;
        $inclusionfichierssystemepluginscss = new InclusionFichiersSystemePluginsCssAdmin();
        //private
        $inclusionfichierssystemepluginscss->setPartieSite(2);
        //head
        $inclusionfichierssystemepluginscss->setDecoupageStructurel(15);
        //css
        $inclusionfichierssystemepluginscss->setTypesExtension(1);
        $inclusionfichierssystemepluginscss->setPluginsId($plugin_id_post);
        $inclusionfichierssystemepluginscss->elementsPluginCssAdmin();
        ?>
        <script src="plugins/sceditor_v3.1.1/hybrid/languages/fr.js"></script>
        <script src="<?php echo $scriptok ?>"></script>
        <?php
        if(!empty($scriptjs))
        {
            //include''.($scriptjs).'';
        }
        ?>
    </head>
<body>
<div id="bloc_page">
    <header>
        <?php
        $inclusionfichierssystemeplugins = new InclusionFichiersSystemePluginsAdmin();
        //private
        $inclusionfichierssystemeplugins->setPartieSite(2);
        //top
        $inclusionfichierssystemeplugins->setDecoupageStructurel(1);
        //js
        $inclusionfichierssystemeplugins->setTypesExtension(2);
        if(!empty($plugin_id_post))
        {
            $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
        }

        [$valeur_finale,$types_extension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($valeur_finale))
        {
            foreach($valeur_finale as $key=>$valeur)
            {
		//echo'<script src="'.$valeur.'"></script>';
            }
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
            unset($key);
        }

        $inclusionfichierssystemeplugins = new InclusionFichiersSystemePluginsAdmin();
        //private
        $inclusionfichierssystemeplugins->setPartieSite(2);
        //top
        $inclusionfichierssystemeplugins->setDecoupageStructurel(1);
        //php
        $inclusionfichierssystemeplugins->setTypesExtension(3);
        if(!empty($plugin_id_post))
        {
            $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
        }

        [$valeur_finale,$types_extension,$pluginId1] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($valeur_finale))
        {
            foreach($valeur_finale as $key=>$valeur)
            {
                if($types_extension[$key] == 3)
                {
                    $pluginId=$pluginId1[$key];
                    include''.($valeur).'';
                }
            }
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
            unset($pluginId1);
            unset($key);
        }
        ?>
    </header>