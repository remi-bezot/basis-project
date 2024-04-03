<body>
    <div id="bloc_page">
        <header>
            <?php

            //use Core\controller\classes\MenuController;
            use Core\dic\classes\DicMenu;

            $menu = new DicMenu();
            echo $menu->render();
            unset($menu);

            $PluginsIncludeFilesController = 'Core\controller\classes\PluginsIncludeFilesController';

            $dic = new \Core\dic\classes\DIC();
            $pluginsIncludeFiles = $dic->resolveDependance($PluginsIncludeFilesController);

            $pluginsIncludeFiles->setSitePart(1);
            $pluginsIncludeFiles->setStructuralDivision(1);
            $pluginsIncludeFiles->setTypesExtension(3);
            $pluginsIncludeFiles->setUrl($urlTitle);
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

            $menu = new DicMenu();
            echo $menu->render();
            unset($menu);
            ?>
        </header>
        <?php
        $menu = new DicMenu();
        echo $menu->render();
        unset($menu);
        