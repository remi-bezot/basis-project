<?php
namespace Plugins\blog\public\src\modelManager ;

interface CommentairesManagerInterface
{
    public function affichageCommentairesManager($langue_pays_abrege,$url,$debut,$nb_afficher_commentaires);
    public function insertCommentsManager($username,$comment,$adress1,$adress2,$adress3,$pays_langues_abrege,$titreUrl);
}