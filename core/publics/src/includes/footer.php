<footer>
    <?php
    use Core\dic\classes\DicMenu;
    $menu = new DicMenu();
            echo $menu->render();
            unset($menu);
            
            $menu = new DicMenu();
            echo $menu->render();
            unset($menu);
/*
    use Core\controller\classes\MenuController;

$menu = new MenuController();
    $menu->setLoggedUser($loggedUser);
    $menu->setMenuDisposition(8);
    echo $menu->menuShow();
    unset($menu);

    $menu = new MenuController();
    $menu->setLoggedUser($loggedUser);
    $menu->setMenuDisposition(9);
    echo $menu->menuShow();
    unset($menu);
    */
    ?>
</footer>