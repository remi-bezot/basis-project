<?php

include '../../../../includes_generales.php';

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");

$return = '';
//print_r($_POST);
/*
$titre_url = $_POST['titre_url'];
$explode_url = explode(',',$titre_url);
$langue_pays_abrege=$_POST['langue_pays_abrege'];
*/
if(!empty($_POST['memory']))
{
    $memory = $_POST['memory'];
}
else
{
    $memory = null;
}

//$authentificationView=new AuthentificationView;

switch($action) //1er switch
{
    case "login_transmission":
       
        $validatorUser = new ValidatorUser;
        $validatorUser->setPassword($_POST['password']);
        $validatorUser->setNickname($_POST['nickname']);
    
        if($validatorUser->nbErrorsPseudoLogin() == 0)
        {
            $user = new User();
            $user->setNickname($_POST['nickname']);
            $user->setMemory($memory);
            $user->login();
            $viewUser = new ViewUser;
            $viewUser->setNickname($_POST['nickname']);
            $viewUser->setLanguePaysAbrege($langue_pays_abrege);
            $return = $viewUser->loginTrue();
            //header("Location: $langue_pays_abrege/espace-membres");
        }
        else
        {
            $viewValidatorUser = new ViewValidatorUser;
            $viewValidatorUser->setPassword($_POST['password']);
            $viewValidatorUser->setNickname($_POST['nickname']);
    
            $return = $viewValidatorUser->showErrorsPseudoLogin();
        
            $return .='<form method="post" action="" name="returnForm" class="returnForm">
            <input type="hidden" name="action" value="retour" class="valeur_action"/>
            <input type="hidden" name="nickname" value="'.$_POST['nickname'].'" class="valeur_action"/>
            <input type="hidden" name="memory" value="'.$memory.'" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="'.$langue_pays_abrege.'" class="valeur_action"/>
            <input type="submit" name="return" value="Retour" class="desactivate"/>
            </form>';
        }
        
    break;
    
    case "return":
        
        $viewFormUser=new ViewFormUser;
        $viewFormUser->setNickname(filterDatas($_POST['nickname']));
        $return = $viewFormUser->loginForm();
        
    break;

    default:

            $menu = array("mailbox"=>"Boite de réception",
                "sent_message"=>"Messages envoyés",
                "draft"=>"Brouillons",
                "trash"=>"Corbeille"
            );
        $menuViewEmail=new MenuViewEmail;
        $menuViewEmail->setMenu($menu);
        $return = $menuViewEmail->emailStatic();
        //menu gauche email
        //affichage email boite réception
        
    break;
}
//$retour_d = 'oui';
echo json_encode($return); // il n'y a plus qu'à convertir en JSON