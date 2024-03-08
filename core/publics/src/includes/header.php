<body>
    <div id="bloc_page">
        <header>
            <?php

            //use Core\controller\classes\MenuController;
            use Core\dic\classes\DicMenu;

//$menu = new MenuController();
            $menu = new DicMenu();
            //$menu->setLoggedUser($loggedUser);
            //$menu->setMenuDisposition(1);
            //echo $menu->menuShow("navDiv1", "liClassSubmenu1", "ulClassMenu1", "liClassMenu1");
            //echo $menu->menuShow();
            echo $menu->render();
            unset($menu);

            use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

$pluginsIncludeFiles = new PluginsIncludeFiles();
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
            /*
            $menu = new MenuController();
            $menu->setLoggedUser($loggedUser);
            $menu->setMenuDisposition(3);
            echo $menu->menuShow();
            */
            $menu = new DicMenu();
            echo $menu->render();
            unset($menu);
            ?>
        </header>
            <?php
            /*
            $menu = new MenuController();
            $menu->setLoggedUser($loggedUser);
            $menu->setMenuDisposition(4);
            echo $menu->menuShow();
            */
            $menu = new DicMenu();
            echo $menu->render();
            unset($menu);
            