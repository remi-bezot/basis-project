<?php

/*
  setcookie(
  'LOGGED_USER',
  'laurene.castor@exemple.com',
  [
  'expires' => time() + 365*24*3600,
  'secure' => true,
  ],
  "/"
  );
 */
/*
  $name = 'LOGGED_USER';
  $value = 2;
  $expires_or_options = time() + 365*24*3600;
  setcookie(
  $name,
  $value,
  $expires_or_options,
  $path = "/",
  $domain = "",
  $secure = false,
  $httponly = false
  );
 */

//header('content-type: text/html; charset=utf-8');
use \Plugins\membersShip\hybrid\src\model\classes\ValidatorUser;
use \Plugins\membersShip\hybrid\views\ViewValidatorUser;
use \Plugins\membersShip\hybrid\src\model\classes\User;
use \Plugins\membersShip\hybrid\views\ViewUser;
use \Plugins\membersShip\hybrid\views\ViewFormUser;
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

if (!empty($_POST['memory'])) {
    $memory = $_POST['memory'];
} else {
    $memory = null;
}

//$authentificationView=new AuthentificationView;

switch ($action) {
    case "login_transmission":

        $validatorUser = new ValidatorUser;
        $validatorUser->setPassword($_POST['password']);
        $validatorUser->setNickname($_POST['nickname']);

        if ($validatorUser->nbErrorsPseudoLogin() == 0) {
            $user = new User();
            $user->setNickname($_POST['nickname']);
            $user->setMemory($memory);
            $user->login();
            $viewUser = new ViewUser;
            $viewUser->setNickname($_POST['nickname']);
            $viewUser->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            $output = $viewUser->loginTrue();
            //header("Location: $langue_pays_abrege/espace-membres");
        } else {
            $viewValidatorUser = new ViewValidatorUser;
            $viewValidatorUser->setPost($_POST);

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

        $viewFormUser = new ViewFormUser;
        $viewFormUser->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
        $output = $viewFormUser->loginForm();

        break;
}

echo json_encode($output); // il n'y a plus qu'à convertir en JSON