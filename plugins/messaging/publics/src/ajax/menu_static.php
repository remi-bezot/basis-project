<?php

include $_SERVER['DOCUMENT_ROOT'] . '/core/public/src/php/includes_generales.php';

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
use \Plugins\membersShip\hybrid\src\model\classes\ValidatorUser;
use \Plugins\membersShip\hybrid\src\model\classes\User;
use \Plugins\membersShip\hybrid\views\ViewValidatorUser;
use \Plugins\membersShip\hybrid\views\ViewUser;
use \Plugins\membersShip\hybrid\views\ViewFormUser;
use \Plugins\messaging\publics\views\MenuViewEmail;

switch ($action) { //1er switch
    case "login_transmission":

        $validatorUser = new ValidatorUser;
        $validatorUser->setPassword($_POST['password']);
        $validatorUser->setNickname($_POST['nickname']);

        if ($validatorUser->nbErrorsPseudoLogin() == 0) {
            $user = new User;
            $user->setNickname($_POST['nickname']);
            $user->setMemory($memory);
            $user->login();
            $viewUser = new ViewUser;
            $viewUser->setNickname($_POST['nickname']);
            $viewUser->setLanguePaysAbrege($countryLanguageAbbreviated);
            $output = $viewUser->loginTrue();
            //header("Location: $langue_pays_abrege/espace-membres");
        } else {
            $viewValidatorUser = new ViewValidatorUser;
            $viewValidatorUser->setPassword($_POST['password']);
            $viewValidatorUser->setNickname($_POST['nickname']);

            $output = $viewValidatorUser->showErrorsPseudoLogin();

            $output .= '<form method="post" action="" name="returnForm" class="returnForm">
            <input type="hidden" name="action" value="retour" class="valeur_action"/>
            <input type="hidden" name="nickname" value="' . $_POST['nickname'] . '" class="valeur_action"/>
            <input type="hidden" name="memory" value="' . $memory . '" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="' . $countryLanguageAbbreviated . '" class="valeur_action"/>
            <input type="submit" name="return" value="Retour" class="desactivate"/>
            </form>';
        }

        break;

    case "return":

        $viewFormUser = new ViewFormUser;
        $viewFormUser->setNickname(filterDatas($_POST['nickname']));
        $output = $viewFormUser->loginForm();

        break;

    default:

        $menu = array("mailbox" => "Boite de réception",
            "sent_message" => "Messages envoyés",
            "draft" => "Brouillons",
            "trash" => "Corbeille"
        );
        $menuViewEmail = new MenuViewEmail;
        $menuViewEmail->setMenu($menu);
        $output = $menuViewEmail->emailStatic();
        //menu gauche email
        //affichage email boite réception

        break;
}
//$retour_d = 'oui';
echo json_encode($output); // il n'y a plus qu'à convertir en JSON