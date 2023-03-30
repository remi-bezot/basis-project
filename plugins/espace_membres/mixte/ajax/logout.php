<?php

include '../../../../includes_generales.php';
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");

$return = '';
/*
$titre_url = $_POST['titre_url'];
$explode_url = explode(',',$titre_url);
$langue_pays_abrege=$_POST['langue_pays_abrege'];
*/
//$authentificationView=new AuthentificationView;

switch($action) //1er switch
{
    default:
        $user = new User;
        $viewUser = new ViewUser;
        if($user->logout()==true)
        {
            $return = $viewUser->logoutTrue();
        }
        else
        {
            $return = $viewUser->logoutFalse();
        }
    break;
}

echo json_encode($return); // il n'y a plus qu'à convertir en JSON