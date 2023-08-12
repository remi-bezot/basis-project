<body>
    <div id="bloc_page">
        <header>
<?php
            $menuView->setMenuDisposition(1);

            echo $menuView->affichageMenu("navDiv1","liClassSubmenu1","ulClassMenu1","liClassMenu1");
            use \Core\publics\src\model\classes\InclusionFichiersSystemePlugins ;
            $includeFilesSystemPlugins = new InclusionFichiersSystemePlugins();
            $includeFilesSystemPlugins->setPartieSite(1);
            $includeFilesSystemPlugins->setDecoupageStructurel(1);
            $includeFilesSystemPlugins->setTypesExtension(3);
            $includeFilesSystemPlugins->setUrl($urlTitle);
            [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

            if(!empty($finalValue))
            {
                foreach($finalValue as $key=>$value)
                {
                    if($typeExtension[$key] == 3)
                    {
                        include''.($value).'';
                    }
                }
                unset($value);
                unset($finalValue);
                unset($typeExtension);
                unset($key);
            }

            unset($includeFilesSystemPlugins);
            $menuView->setMenuDisposition(3);
            echo $menuView->affichageMenu();
?>
	</header>
<?php
        $menuView->setMenuDisposition(4);
        echo $menuView->affichageMenu();