<body>
    <div id="bloc_page">
        <header>
            <?php
            $menuView->setMenuDisposition(1);
            echo $menuView->menuShow("navDiv1", "liClassSubmenu1", "ulClassMenu1", "liClassMenu1");

            use \Core\publics\src\model\classes\PluginsIncludeFiles;

            $includeFilesSystemPlugins = new PluginsIncludeFiles();
            $includeFilesSystemPlugins->setSitePart(1);
            $includeFilesSystemPlugins->setStructuralDivision(1);
            $includeFilesSystemPlugins->setTypesExtension(3);
            $includeFilesSystemPlugins->setUrl($urlTitle);
            [$finalValue, $typeExtension] = $includeFilesSystemPlugins->elementsPlugin();
            if (!empty($finalValue)) {
                foreach ($finalValue as $key => $value) {
                    if ($typeExtension[$key] == 3) {
                        include'' . ($value) . '';
                    }
                }
                unset($value);
                unset($finalValue);
                unset($typeExtension);
                unset($key);
            }
            unset($includeFilesSystemPlugins);
            $menuView->setMenuDisposition(3);
            echo $menuView->menuShow();
            ?>
        </header>
        <?php
        $menuView->setMenuDisposition(4);
        echo $menuView->menuShow();
        