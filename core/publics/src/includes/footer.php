<footer>
    <?php

    use Core\publics\controller\MenuController;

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
    ?>
</footer>