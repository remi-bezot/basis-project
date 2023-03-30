<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
//$db = PDO2::getInstance();

$return = '';
$tableau_configuration_blog['formulaire_commentaires_activation'] = 1;

if($tableau_configuration_blog['formulaire_commentaires_activation'] == 1)
{
    $traductionStatiqueBlog = filetotab("../../../../traduction_statique_blog.txt");
    $paysLanguesAbrege = $_POST['langue_pays_abrege'];
    $comments = new Commentaires;

    if(!empty($_POST['envoiok']))
    {
        $titreUrl =(isset($_POST['titre_url']))? htmlspecialchars($_POST['titre_url']):'';

        $username =(isset($_POST['pseudo']))? htmlspecialchars($_POST['pseudo']):'';
        $comment =(isset($_POST['commentaire']))? htmlspecialchars($_POST['commentaire']):'';
        $adress1 =(isset($_POST['adresse1']))? htmlspecialchars($_POST['adresse1']):'';
        $adress2 =(isset($_POST['adresse2']))? htmlspecialchars($_POST['adresse2']):'';
        $adress3 =(isset($_POST['adresse3']))? htmlspecialchars($_POST['adresse3']):'';
        $paysLanguesAbrege =(isset($_POST['langue_pays_abrege']))? htmlspecialchars($_POST['langue_pays_abrege']):'';
        $postAction =(isset($_POST['action']))? htmlspecialchars($_POST['action']):'';

        $comments->setUsername($username);
        $comments->setComment($comment);
        $comments->setPaysLanguesAbrege($paysLanguesAbrege);
        $comments->setTraductionStatiqueBlog($traductionStatiqueBlog);
        $comments->setAdress1($adress1);
        $comments->setAdress2($adress2);
        $comments->setAdress3($adress3);
        $comments->setPostAction($postAction);
        $comments->setTitreUrl($titreUrl);
        $return=$comments->traitementFormulaire();
    }
    else
    {
        $comments->setPaysLanguesAbrege($paysLanguesAbrege);
        $comments->setTraductionStatiqueBlog($traductionStatiqueBlog);
        $return=$comments->traitementFormulaire();
    }
}
echo json_encode($return); // il n'y a plus qu'à convertir en JSON

?>