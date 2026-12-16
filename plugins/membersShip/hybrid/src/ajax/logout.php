<?php

use \Plugins\membersShip\hybrid\src\model\classes\User;
use \Plugins\membersShip\views\ViewUser;
use Core\model\modelSendDatasController\classes\Arrays;

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';

$arrays = new Arrays;

$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$sousAction = (isset($_POST['sousAction'])) ? htmlspecialchars($_POST['sousAction']) : '';

$traduction_statique_blog = $_SERVER['DOCUMENT_ROOT'] . "plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");

$output = '';

$urlTitle = $_POST['titre_url'];
$explode_url = explode(',', $urlTitle);
$countryLanguageAbbreviated = $_POST['langue_pays_abrege'];

//$authentificationView=new AuthentificationView;

switch ($action) { //1er switch
    default:
        $user = new User;
        $viewUser = new ViewUser;
        if ($user->logout() == true) {
            $output = $viewUser->logoutTrue();
        } else {
            $output = $viewUser->logoutFalse();
        }
        break;
}

echo json_encode($output); // il n'y a plus qu'à convertir en JSON