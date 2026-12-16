<?php

header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'] . '/core/privates/src/php/includes_generales_prive.php';

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$retour_encode = "";

if (empty($_POST['currentPage'])) {
    $currentPage = 1;
} else {
    $currentPage = $_POST['currentPage'];
}
if (!empty($_POST['commentId'])) {
    $commentId = $_POST['commentId'];
} else {
    $commentId = null;
}
$commentStatus = 1;

switch ($action) {
    case "publish":

        $CommentsManager = new Plugins\blog\privates\views\CommentsManagementView;
        $CommentsManager->setCommentStatus($commentStatus);
        $CommentsManager->setCommentId($commentId);
        $retour_encode = $CommentsManager->showCommentsManagementUpdate();
        //function update status db

        break;

    case "delete":

        //function delete db
        $retour_encode .= "d";

        break;

    case "report":

        //function update status db
        $retour_encode = "p";

        break;

    case "disable":

        //function update status db
        $retour_encode = "p";

        break;

    case "reactivate":

        //function update status db
        $retour_encode = "p";

        break;

    default:

        if (!empty($_POST['page_courante'])) {
            $currentPageExplode = explode(',', $_POST['page_courante']);
            //$currentPage = $currentPageExplode[0];
            $currentPage = $_POST['page_courante'];
            //$url = $currentPageExplode[1];
        }

        break;
}
$commentsManagementView = new Plugins\blog\privates\views\CommentsManagementView;
$commentsManagementView->setCommentStatus($commentStatus);
$commentsManagementView->setCurrentPage($currentPage);
$retour_encode .= $commentsManagementView->showCommentsManagement();

echo json_encode($retour_encode);
