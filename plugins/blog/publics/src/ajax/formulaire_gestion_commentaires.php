<?php
header('content-type: text/html; charset=utf-8');

use \Plugins\blog\publics\src\model\classes\Commentaires ;
use \Core\hybrid\src\model\classes\Arrays ;

include $_SERVER['DOCUMENT_ROOT'].'/core/publics/src/php/includes_generales.php';

$return = '';
$arrays = new Arrays;
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");
$blogSetupBoard['formulaire_commentaires_activation'] = 1;

if($blogSetupBoard['formulaire_commentaires_activation'] == 1)
{
    $blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
    $langageCountryAbbreviated = $_POST['langue_pays_abrege'];
    $comments = new Commentaires;

    if(!empty($_POST['envoiok']))
    {
        $urlTitle =(isset($_POST['titre_url']))? htmlspecialchars($_POST['titre_url']):'';
        $username =(isset($_POST['pseudo']))? htmlspecialchars($_POST['pseudo']):'';
        $comment =(isset($_POST['commentaire']))? htmlspecialchars($_POST['commentaire']):'';
        $adress1 =(isset($_POST['adresse1']))? htmlspecialchars($_POST['adresse1']):'';
        $adress2 =(isset($_POST['adresse2']))? htmlspecialchars($_POST['adresse2']):'';
        $adress3 =(isset($_POST['adresse3']))? htmlspecialchars($_POST['adresse3']):'';
        $langageCountryAbbreviated =(isset($_POST['langue_pays_abrege']))? htmlspecialchars($_POST['langue_pays_abrege']):'';
        $postAction =(isset($_POST['action']))? htmlspecialchars($_POST['action']):'';

        $comments->setUsername($username);
        $comments->setComment($comment);
        $comments->setPaysLanguesAbrege($langageCountryAbbreviated);
        $comments->setTraductionStatiqueBlog($blogStaticTranslation);
        $comments->setAdress1($adress1);
        $comments->setAdress2($adress2);
        $comments->setAdress3($adress3);
        $comments->setPostAction($postAction);
        $comments->setTitreUrl($urlTitle);
        $return=$comments->traitementFormulaire();
    }
    else
    {
        $comments->setPaysLanguesAbrege($langageCountryAbbreviated);
        $comments->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$comments->traitementFormulaire();
    }
}
echo json_encode($return);