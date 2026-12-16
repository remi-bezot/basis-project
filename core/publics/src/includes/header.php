<body>
    <div id="bloc_page">
        <header>
            <?php
            $dic = new Core\dic\classes\DIC;
            $menu = $dic->resolveDependance('Core\controller\classes\MenuController');
            $menu->setMenuDisposition(1);
            echo $menu->render();
            $PluginsIncludeFilesController = 'Core\controller\classes\PluginsIncludeFilesController';
            $pluginsIncludeFiles = $dic->resolveDependance($PluginsIncludeFilesController);
            $pluginsIncludeFiles->setSitePart(1);
            $pluginsIncludeFiles->setStructuralDivision(1);
            $pluginsIncludeFiles->setTypesExtension(3);
            [$finalValue, $typeExtension] = $pluginsIncludeFiles->elementsPlugin();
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
            unset($pluginsIncludeFiles);
            $menu->setMenuDisposition(3);
            echo $menu->render();
            ?>
        </header>
        <?php
        $menu->setMenuDisposition(4);
        echo $menu->render();
        
        
        