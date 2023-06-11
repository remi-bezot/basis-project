<?php
declare(strict_types=1);

namespace Plugins\blog\public\src\modelManager ;

use \Core\hybrid\src\model\DataBaseRequestsInterface ;
use \Core\hybrid\src\model\DataBaseRequestsPDO ;

class CommentairesManager implements CommentairesManagerInterface
{
    private int $status = 1;
    private int $statusStructuralDatas = 2;

    private static $affichageCommentairesManagePrepare;
    private static $insertCommentsManagerPrepare;

    public function __construct()
    {
    }

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    private function affichageCommentairesManagePrepare($begin,$numberCommentsDisplay)
    {
        if(empty(self::$affichageCommentairesManagePrepare))
        {
            self::$affichageCommentairesManagePrepare = self::getDbInstance()->prepare('SELECT blog_messages_commentaires_pseudo,blog_messages_commentaires_date,
            blog_messages_commentaires_commentaire,blog_messages_commentaires_id,blog_messages_url,
            (SELECT COUNT(DISTINCT blog_messages_commentaires_id) FROM blog_messages_commentaires
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            LEFT JOIN blog_messages ON blog_messages_id = blog_messages_commentaires_blog_messages
             LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege AND blog_messages_commentaires_blog_messages = 1) AS nb_ct
            FROM blog_messages_commentaires
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            LEFT JOIN blog_messages ON blog_messages_id = blog_messages_commentaires_blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_commentaires_blog_messages = (SELECT blog_messages_id
            FROM blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE blog_messages_url = :blog_messages_url AND donnees_structure_etat = :donnees_structure_etat
            AND pays_langues_abrege = :pays_langues_abrege) AND blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege
            ORDER BY blog_messages_commentaires_date LIMIT '.$begin.','.$numberCommentsDisplay.'');
        }
            return self::$affichageCommentairesManagePrepare;
    }

    public function affichageCommentairesManager($langageCountryAbbreviated,$url,$begin,$numberCommentsDisplay)
    {
        $affichageCommentairesManagerPrepare=self::affichageCommentairesManagePrepare($begin,$numberCommentsDisplay);

        $attributes = array(
            'blog_messages_url'=>$url,
            'blog_messages_commentaires_etat'=>$this->status,
            'donnees_structure_etat'=>$this->statusStructuralDatas,
            'pays_langues_abrege'=>$langageCountryAbbreviated
            );
        $affichageCommentairesManager = self::getDbInstance()->execute($affichageCommentairesManagerPrepare,$attributes);

        return $affichageCommentairesManager;
    }

    private function insertCommentsManagerPrepare()
    {
        if(empty(self::$insertCommentsManagerPrepare))
        {
            self::$insertCommentsManagerPrepare = self::getDbInstance()->prepare('INSERT INTO blog_messages_commentaires
            (blog_messages_commentaires_pseudo, blog_messages_commentaires_commentaire,blog_messages_commentaires_langue_pays,
            blog_messages_commentaires_blog_messages)
            VALUES(:blog_messages_commentaires_pseudo, :blog_messages_commentaires_commentaire,
            (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege),
            (SELECT blog_messages_id FROM blog_messages WHERE blog_messages_url = :blog_messages_url))');
        }
        return self::$insertCommentsManagerPrepare;
    }

    public function insertCommentsManager($username,$comment,$adress1,$adress2,$adress3,$langageCountryAbbreviated,$titreUrl)
    {
        if (($username != '') && ($comment != '') && ($adress1 == 'Adresse') && ($adress2 == 'Adresse') && ($adress3 == ''))
        {
            $insertCommentsManagerPrepare=self::insertCommentsManagerPrepare($username,$comment,$adress1,$adress2,$adress3);

            $attributes = array(
            'blog_messages_commentaires_pseudo'=>$username,
            'blog_messages_commentaires_commentaire'=>$comment,
            'pays_langues_abrege'=>$langageCountryAbbreviated,
            'blog_messages_url'=>$titreUrl
            );
            self::getDbInstance()->execute($insertCommentsManagerPrepare,$attributes);

            $nb_errors = 0;
        }
        else
        {
            $nb_errors = 1;
        }
        return $nb_errors;
    }

    public function count($datas)
    {
        $totalNumberMessages = self::getDbInstance()->rowCount($datas);

        return $totalNumberMessages;
    }
}