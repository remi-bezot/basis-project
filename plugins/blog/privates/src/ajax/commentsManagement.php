<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$retour_encode="";

if(empty($_POST['currentPage']))
{
    $currentPage = 1;
}
else
{
    $currentPage = $_POST['currentPage'];
}
$commentsStatus = 1;

switch($action)
{
    case "publish":
        
        $retour_encode.="p";
        
    break;

    case "delete":
        
        $retour_encode.="d";
        
    break;

    case "report":
        
        $retour_encode="p";
        
    break;

    case "disable":
        
        $retour_encode="p";
        
    break;

    case "reactivate":
        
        $retour_encode="p";
        
    break;

    default:

if(!empty($_POST['page_courante']))
{
   $currentPageExplode = explode(',',$_POST['page_courante']);
   //$currentPage = $currentPageExplode[0];
   $currentPage=$_POST['page_courante'];
   //$url = $currentPageExplode[1];
}

        
        
    break;
}
$commentsManagementView = new Plugins\blog\privates\views\CommentsManagementView;
        $commentsManagementView->setCommentsStatus($commentsStatus);
        $commentsManagementView->setCurrentPage($currentPage);
        $retour_encode.=$commentsManagementView->showCommentsManagement();

echo json_encode($retour_encode);