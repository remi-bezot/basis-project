<?php

header('content-type: text/html; charset=utf-8');

use Core\model\modelSendDatasController\classes\Arrays;
use Plugins\blog\views\classes\CommentsManagerView;
use \Plugins\blog\views\classes\CommentsFormView;
use Plugins\blog\model\modelSendDatasController\classes\CommentsFormControl;
use \Plugins\blog\views\classes\CommentsFormControlView;

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';

$output = '';
$arrays = new Arrays;
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");
$blogSetupBoard['formulaire_commentaires_activation'] = 1;

if ($blogSetupBoard['formulaire_commentaires_activation'] == 1) {
    $blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

    if (!empty($_POST['envoiok'])) {
        $urlTitle = (isset($_POST['titre_url'])) ? htmlspecialchars($_POST['titre_url']) : '';
        $username = (isset($_POST['pseudo'])) ? htmlspecialchars($_POST['pseudo']) : '';
        $comment = (isset($_POST['commentaire'])) ? htmlspecialchars($_POST['commentaire']) : '';
        $adress1 = (isset($_POST['adresse1'])) ? htmlspecialchars($_POST['adresse1']) : '';
        $adress2 = (isset($_POST['adresse2'])) ? htmlspecialchars($_POST['adresse2']) : '';
        $adress3 = (isset($_POST['adresse3'])) ? htmlspecialchars($_POST['adresse3']) : '';
        $postAction = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';

        $commentsFormControl = new CommentsFormControl;
        $commentsFormControl->setUsername($username);
        $commentsFormControl->setMessage($comment);
        $commentsFormControl->setAdress1($adress1);
        $commentsFormControl->setAdress2($adress2);
        $commentsFormControl->setAdress3($adress3);

        if ($commentsFormControl->noErrorsValidation() == true) {
            $commentsManagerView = new CommentsManagerView;
            $commentsManagerView->setUsername($username);
            $commentsManagerView->setMessage($comment);
            $commentsManagerView->setUrlTitle($urlTitle);
            $output = $commentsManagerView->showInsertComments();
        } else {
            $commentsFormControlView = new CommentsFormControlView;
            $commentsFormControlView->setUsername($username);
            $commentsFormControlView->setMessage($comment);
            $commentsFormControlView->setAdress1($adress1);
            $commentsFormControlView->setAdress2($adress2);
            $commentsFormControlView->setAdress3($adress3);
            $output = $commentsFormControlView->showErrors();

            $commentsFormView = new CommentsFormView;
            $commentsFormView->setTraductionStatiqueBlog($blogStaticTranslation);
            $output .= $commentsFormView->showFormComments();
        }
    } else {
        $commentsFormView = new CommentsFormView;
        $commentsFormView->setTraductionStatiqueBlog($blogStaticTranslation);
        $output = $commentsFormView->showFormComments();
    }
}
echo json_encode($output);
