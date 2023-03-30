<body>
    <div id="bloc_page">
        <header>
<?php
            $menuView->setMenuDisposition(1);

            echo $menuView->affichageMenu("navDiv1","liClassSubmenu1","ulClassMenu1","liClassMenu1");
            $inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
            $inclusionfichierssystemeplugins->setPartieSite(1);
            $inclusionfichierssystemeplugins->setDecoupageStructurel(1);
            $inclusionfichierssystemeplugins->setTypesExtension(3);
            $inclusionfichierssystemeplugins->setUrl($var_titre_url);
            [$valeur_finale,$types_extension] = $inclusionfichierssystemeplugins->elementsPlugin();

            if(!empty($valeur_finale))
            {
                foreach($valeur_finale as $key=>$valeur)
                {
                    if($types_extension[$key] == 3)
                    {
                        include''.($valeur).'';
                    }
                }
                unset($valeur);
                unset($valeur_finale);
                unset($types_extension);
                unset($key);
            }
            $menuView->setMenuDisposition(3);
            echo $menuView->affichageMenu();
?>
	</header>
<?php
        $menuView->setMenuDisposition(4);
        echo $menuView->affichageMenu();