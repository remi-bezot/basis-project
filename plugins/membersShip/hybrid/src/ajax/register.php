<?php

use \Plugins\membersShip\hybrid\src\model\classes\ValidatorUser;
use \Plugins\membersShip\hybrid\src\modelManager\classes\UserManager;
use \Plugins\membersShip\hybrid\views\ViewUser;
use \Plugins\membersShip\hybrid\views\ViewFormUser;
use \Plugins\membersShip\hybrid\views\ViewValidatorUser;
use Core\model\modelSendDatasController\classes\Arrays;

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';
$arrays = new Arrays;
$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$sousAction = (isset($_POST['sousAction'])) ? htmlspecialchars($_POST['sousAction']) : '';

$adress1 = (isset($_POST['adresse1'])) ? htmlspecialchars($_POST['adresse1']) : '';
$adress2 = (isset($_POST['adresse2'])) ? htmlspecialchars($_POST['adresse2']) : '';
$adress3 = (isset($_POST['adresse3'])) ? htmlspecialchars($_POST['adresse3']) : '';

$traduction_statique_blog = $_SERVER['DOCUMENT_ROOT'] . "plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");

$output = '';

$urlTitle = $_POST['titre_url'];
$explode_url = explode(',', $urlTitle);
$countryLanguageAbbreviated = $_POST['langue_pays_abrege'];

//$authentificationView=new AuthentificationView;

switch ($action) { //1er switch
    case "inscription_transmission":

        $validatorUser = new ValidatorUser;

        $validatorUser->setEmail($_POST['email']);
        $validatorUser->setFirstName($_POST['firstName']);
        $validatorUser->setLastName($_POST['lastName']);
        $validatorUser->setPassword($_POST['password']);
        $validatorUser->setPasswordConfirm($_POST['passwordConfirm']);
        $validatorUser->setNickname($_POST['nickname']);
        $validatorUser->setAdress1($adress1);
        $validatorUser->setAdress2($adress2);
        $validatorUser->setAdress3($adress3);

        if ($validatorUser->nbErrors() == 0) {
            $key = self::emailCreateKey();

            $userManager = new UserManager;
            $userManager->setEmail($_POST['email']);
            $userManager->setFirstName($_POST['firstName']);
            $userManager->setLastName($_POST['lastName']);
            $userManager->setPassword($_POST['password']);
            $userManager->setNickname($_POST['nickname']);
            $userManager->setKey($key);
            $userManager->newMember();

            if ($userManager == true) {
                $validatorUser = new ValidatorUser;
                $validatorUser->setEmail($_POST['email']);
                $validatorUser->setKey($key);
                $validatorUser->setNickname($_POST['nickname']);
                $validatorUser->setCountryLangage($countryLanguageAbbreviated);

                if ($validatorUser->mailConfirm() == true) {
                    $viewUser = new ViewUser;
                    $viewUser->setLanguePaysAbrege($countryLanguageAbbreviated);
                    $output = $viewUser->registrerTrue();
                }
            }
            /*
              $viewAuthentification = new ViewAuthentification;
              $viewAuthentification->setEmail($_POST['email']);
              $viewAuthentification->setFirstName($_POST['firstName']);
              $viewAuthentification->setLastName($_POST['lastName']);
              $viewAuthentification->setPassword($_POST['password']);
              $viewAuthentification->setNickname($_POST['nickname']);
              $viewAuthentification->setLanguePaysAbrege($langue_pays_abrege);
              $retour_d = $viewAuthentification->registerMailConfirm();
             */
        } else {
            $viewValidatorUser = new ViewValidatorUser;
            $viewValidatorUser->setPost($_POST);

            $viewValidatorUser->setEmail($_POST['email']);
            $viewValidatorUser->setFirstName($_POST['firstName']);
            $viewValidatorUser->setLastName($_POST['lastName']);
            $viewValidatorUser->setPassword($_POST['password']);
            $viewValidatorUser->setPasswordConfirm($_POST['passwordConfirm']);
            $viewValidatorUser->setNickname($_POST['nickname']);
            $viewValidatorUser->setAdress1($adress1);
            $viewValidatorUser->setAdress2($adress2);
            $viewValidatorUser->setAdress3($adress3);

            $output = $viewValidatorUser->showErrorsRegister();

            $output .= '<form method="post" action="" name="returnForm" class="returnForm">
            <input type="hidden" name="action" value="retour" class="valeur_action"/>
            <input type="hidden" name="email" value="' . $_POST['email'] . '" class="valeur_action"/>
            <input type="hidden" name="firstName" value="' . $_POST['firstName'] . '" class="valeur_action"/>
            <input type="hidden" name="lastName" value="' . $_POST['lastName'] . '" class="valeur_action"/>
            <input type="hidden" name="nickname" value="' . $_POST['nickname'] . '" class="valeur_action"/>
            <input type="hidden" id="adresse1_lab" name="adresse1" maxlength="50" value="' . $adress1 . '"></p>
            <input type="hidden" id="adresse2_lab" name="adresse2" maxlength="50" value="' . $adress2 . '"></p>
            <input type="hidden" id="adresse3_lab" name="adresse3" maxlength="50" value="' . $adress3 . '"></p>
            <input type="submit" name="retour" value="Retour" class="desactivate"/>
            </form>';
        }

        break;

    case "retour":

        $viewFormUser = new ViewFormUser;
        $viewFormUser->setEmail($_POST['email']);
        $viewFormUser->setFirstName($_POST['firstName']);
        $viewFormUser->setLastName($_POST['lastName']);
        $viewFormUser->setNickname($_POST['nickname']);
        $viewFormUser->setAdress1($adress1);
        $viewFormUser->setAdress2($adress2);
        $viewFormUser->setAdress3($adress3);
        $output = $viewFormUser->registrationForm();

        break;

    default:

        $viewFormUser = new ViewFormUser;
        $output = $viewFormUser->registrationForm();

        break;
}

echo json_encode($output); // il n'y a plus qu'à convertir en JSON