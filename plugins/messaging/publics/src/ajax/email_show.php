<?php

session_start();
if (!empty($_POST['action'])) {
    if ($_POST['action'] != 'actionNewMessage') {
        unset($_SESSION['action']);
    } else {
        $_SESSION['action'] = $_POST['action'];
    }
} else {
    unset($_SESSION['action']);
}

include $_SERVER['DOCUMENT_ROOT'] . '/core/public/src/php/includes_generales.php';

use Core\model\modelSendDatasController\classes\Arrays;

$arrays = new Arrays;

$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$sousAction = (isset($_POST['sousAction'])) ? htmlspecialchars($_POST['sousAction']) : '';

$traduction_statique_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/traduction_statique_blog.txt");
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");

$output = '';

if (!empty($_POST['memory'])) {
    $memory = $_POST['memory'];
} else {
    $memory = null;
}

//$authentificationView=new AuthentificationView;
use \Plugins\messaging\publics\views\ViewMessaging;
use \Plugins\messaging\publics\views\ViewMessagingForm;

switch ($action) { //1er switch
    case "delete":

        $viewMessaging = new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $output .= $viewMessaging->showEmail();

        break;

    case "actionNewMessage":

        $viewMessagingForm = new ViewMessagingForm;
        $output = $viewMessagingForm->newMessageForm();

        break;

    case"actionNewMessageSend":

        $viewMessaging = new ViewMessaging;
        $viewMessaging->NewMessageSend();

        break;

    case "draft":

        $viewMessaging = new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $output .= $viewMessaging->add();

        break;

    case "return":

        $viewFormUser = new ViewFormUser;
        $viewFormUser->setNickname(filterDatas($_POST['nickname']));
        $output = $viewFormUser->loginForm();

        break;

    default:

        $viewMessaging = new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $output = $viewMessaging->showEmail();

        break;
}

echo json_encode($output); // il n'y a plus qu'à convertir en JSON