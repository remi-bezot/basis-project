<footer>
    <?php
    $menu->setMenuDisposition(8);
    echo $menu->render();
    $menu->setMenuDisposition(9);
    echo $menu->render();
    unset($menu);
    ?>
</footer>