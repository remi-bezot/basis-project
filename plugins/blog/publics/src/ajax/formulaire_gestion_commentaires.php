<?php
header('content-type: text/html; charset=utf-8');

use \Plugins\blog\publics\src\model\classes\Commentaires ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Plugins\blog\publics\views\CommentsManagerView ;
use \Plugins\blog\publics\views\CommentsFormView ;
use \Plugins\blog\publics\src\model\classes\CommentsFormControl;
use \Plugins\blog\publics\views\CommentsFormControlView;

include $_SERVER['DOCUMENT_ROOT'].'/core/publics/src/php/includes_generales.php';

$return = '';
$arrays = new Arrays;
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");
$blogSetupBoard['formulaire_commentaires_activation'] = 1;

if($blogSetupBoard['formulaire_commentaires_activation'] == 1)
{
    $blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
    $languageCountryAbbreviated = $_POST['langue_pays_abrege'];

    if(!empty($_POST['envoiok']))
    {
        $urlTitle =(isset($_POST['titre_url']))? htmlspecialchars($_POST['titre_url']):'';
        $username =(isset($_POST['pseudo']))? htmlspecialchars($_POST['pseudo']):'';
        $comment =(isset($_POST['commentaire']))? htmlspecialchars($_POST['commentaire']):'';
        $adress1 =(isset($_POST['adresse1']))? htmlspecialchars($_POST['adresse1']):'';
        $adress2 =(isset($_POST['adresse2']))? htmlspecialchars($_POST['adresse2']):'';
        $adress3 =(isset($_POST['adresse3']))? htmlspecialchars($_POST['adresse3']):'';
        $languageCountryAbbreviated =(isset($_POST['langue_pays_abrege']))? htmlspecialchars($_POST['langue_pays_abrege']):'';
        $postAction =(isset($_POST['action']))? htmlspecialchars($_POST['action']):'';

        $commentsFormControl = new CommentsFormControl;
        $commentsFormControl->setUsername($username);
        $commentsFormControl->setMessage($comment);
        //$comments->setLanguageCountryAbbreviated($languageCountryAbbreviated);
        //$comments->setTraductionStatiqueBlog($blogStaticTranslation);
        $commentsFormControl->setAdress1($adress1);
        $commentsFormControl->setAdress2($adress2);
        $commentsFormControl->setAdress3($adress3);
        //$comments->setPostAction($postAction);
        //$comments->setTitreUrl($urlTitle);
        //$return=$comments->traitementFormulaire();
        
        if($commentsFormControl->noErrorsValidation() == true)
        {
            $commentsManagerView=new CommentsManagerView;
            $commentsManagerView->setUsername($username);
            $commentsManagerView->setMessage($comment);
            //$commentsManager->setLanguageCountryAbbreviated($languageCountryAbbreviated);
            //$commentsManager->setTraductionStatiqueBlog($blogStaticTranslation);
            //$commentsManager->setAdress1($adress1);
            //$commentsManager->setAdress2($adress2);
            //$commentsManager->setAdress3($adress3);
            //$commentsManager->setPostAction($postAction);
            $commentsManagerView->setUrlTitle($urlTitle);
            $return=$commentsManagerView->showInsertComments();
        }
        else
        {
            $commentsFormControlView=new CommentsFormControlView;
            $commentsFormControlView->setUsername($username);
            $commentsFormControlView->setMessage($comment);
            //$comments->setLanguageCountryAbbreviated($languageCountryAbbreviated);
            //$comments->setTraductionStatiqueBlog($blogStaticTranslation);
            $commentsFormControlView->setAdress1($adress1);
            $commentsFormControlView->setAdress2($adress2);
            $commentsFormControlView->setAdress3($adress3);
            $return = $commentsFormControlView->showErrors();
            
            $commentsFormView=new CommentsFormView;
            //$commentsViews->setLanguageCountryAbbreviated($languageCountryAbbreviated);
            $commentsFormView->setTraductionStatiqueBlog($blogStaticTranslation);
            $return.=$commentsFormView->showFormComments();
        }
    }
    else
    {
        $commentsFormView=new CommentsFormView;
        //$commentsViews->setLanguageCountryAbbreviated($languageCountryAbbreviated);
        $commentsFormView->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$commentsFormView->showFormComments();
    }
}
echo json_encode($return);