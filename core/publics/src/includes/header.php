<body>
    <div id="bloc_page">
        <header>
            <?php

            use Core\publics\controller\MenuController;

$menu = new MenuController();
            $menu->setLoggedUser($loggedUser);
            $menu->setMenuDisposition(1);
            //echo $menu->menuShow("navDiv1", "liClassSubmenu1", "ulClassMenu1", "liClassMenu1");
            echo $menu->menuShow();
            unset($menu);

            use \Core\publics\src\model\classes\PluginsIncludeFiles;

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
            $menu = new MenuController();
            $menu->setLoggedUser($loggedUser);
            $menu->setMenuDisposition(3);
            echo $menu->menuShow();
            unset($menu);
            ?>
        </header>
        <?php
        $menu = new MenuController();
        $menu->setLoggedUser($loggedUser);
        $menu->setMenuDisposition(4);
        echo $menu->menuShow();
        unset($menu);
        