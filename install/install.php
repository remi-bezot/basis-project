<?php

if (empty($_POST['submit_envoyer'])) {
    echo '<h1>Installation</h1>
    <form method="post" action="" enctype="multipart/form-data">
    <fieldset><legend>Identifiants du serveur</legend>
    <label for="serveur">Serveur SQL</label><input name="serveur" type="text" id="serveur" /><br />
    <label for="bdd">Base de données</label><input name="bdd" type="text" id="bdd" /><br />
    <label for="utilisateur">Utilisateur</label><input name="utilisateur" type="text" id="utilisateur" />
    <label for="password_server">Mot de passe</label><input type="password" name="password_server" id="password_server" /><br />
    </fieldset>
    <fieldset><legend>Informations des tables</legend>
    <label for="prefix">Préfix des tables</label><input type="text" name="prefix" id="prefix" /><br />
    </fieldset>
    <fieldset><legend>Choix de création</legend>
    <label for="choice_created">Site uniquement</label><input type="radio" id="choice_created" name="site" value="1">
    <label for="choice_created">Blog uniquement</label><input type="radio" id="choice_created" name="blog" value="2">
    <label for="choice_created">Site par défaut plus blog</label><input type="radio" id="choice_created" name="site_blog" value="3">
    <label for="choice_created">Blog par défaut plus site</label><input type="radio" id="choice_created" name="blog_site" value="4">
    </fieldset>
    <fieldset><legend>Identifiants de l\'administrateur</legend>
    <label for="bdd">Nom d\'utilisateur</label><input name="username" type="text" id="username" /><br />
    <label for="password_user">Mot de passe</label><input type="password" name="password_user" id="password_user" /><br />
    </fieldset>
    <fieldset><legend>Informations générales</legend>
    <label for="generalTitle">Nom d\'utilisateur</label><input name="generalTitle" type="text" id="generalTitle" /><br />
    </fieldset>
    <p><input type="submit" value="Installation" name="submit_envoyer" /></p></form>';
} else {
    $dz = fopen("../config.php", "w");
    $utilisateur_w = 'define(\'SQL_USERNAME\', \'' . $_POST['utilisateur'] . '\');';
    $sql_w = 'define(\'SQL_DSN\',      \'mysql:dbname=' . $_POST['bdd'] . ';host=' . $_POST['serveur'] . '\');';
    $pass_w = 'define(\'SQL_PASSWORD\', \'' . $_POST['password'] . '\');';
    $prefix_w = 'define(\'PREFIX\', \'' . $_POST['prefix'] . '\');';
    fwrite($dz, "<?php\n");
    fwrite($dz, '' . $sql_w . '');
    fwrite($dz, '' . $utilisateur_w . '');
    fwrite($dz, '' . $pass_w . '');
    fwrite($dz, '' . $prefix_w . '');
    fclose($dz);
    include_once '../config.php';
    include_once '../libs/pdo2.php';

    $db = PDO2::getInstance();
    $prefix = PREFIX;

    $generalTitle = $_POST['generalTitle'];

    include 'includes/create_table.php';
    include 'includes/table_feed.php';

    switch ($choiceCreated) {
        //only website
        case'1':

            include '../plugins/website_part/install/includes/create_table.php';

            break;

        //only blog
        case'2':

            include '../plugins/blog_part/install/includes/create_table.php';
            include '../plugins/blog_part/install/includes/table_feed.php';

            break;

        //first site + blog
        case'3':

            break;

        //first blog + site
        case'4':

            break;
    }
    //si page uniquement include pages
    //si blog uniquement include blog
    //si page prio + blog include page+blog
    //si blog prio + site include blog+page
}