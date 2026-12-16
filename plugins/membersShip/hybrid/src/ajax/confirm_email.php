<?php

use Core\model\modelSendDatasController\classes\Arrays;
use \Plugins\membersShip\hybrid\src\model\classes\Authentification;
use \Plugins\membersShip\hybrid\views\AuthentificationView;

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';

$arrays = new Arrays;

$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$sousAction = (isset($_POST['sousAction'])) ? htmlspecialchars($_POST['sousAction']) : '';

$traduction_statique_blog = $_SERVER['DOCUMENT_ROOT'] . "plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");

$output = '';

$countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
$key = $_POST['key'];
$nickname = $_POST['nickname'];

switch ($action) { //1er switch
    case "mailConfirm":

        $authentification = new Authentification;
        $authentification->setKey($key);
        $authentification->setNickname($nickname);

        if ($authentification->nbErrorsValidationEmail() == 0) {
            $authentificationView = new AuthentificationView;
            $authentificationView->setNickname($nickname);
            $output = $authentificationView->mailConfirmTrue();
        } else {
            $authentificationView = new AuthentificationView;
            $authentificationView->setKey($key);
            $authentificationView->setNickname($nickname);

            $output = $authentificationView->showErrorsmailConfirm();
        }
        break;
}

echo json_encode($output); // il n'y a plus qu'à convertir en JSON