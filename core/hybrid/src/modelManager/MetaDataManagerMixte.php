<?php
declare(strict_types=1);

namespace Core\hybrid\src\modelManager ;

use \Core\hybrid\src\model\DataBaseRequestsInterface ;
use \Core\hybrid\src\model\DataBaseRequestsPDO ;

class MetaDataManagerMixte implements MetaDataManagerMixteInterface
{
    private static $verificationUrlPrepare;
    private static $verificationUrlCreatingPrepare;
    private static $checkHomePagePrepare;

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

    private function verificationUrlPrepare()
    {
        if(empty(self::$verificationUrlPrepare))
        {
            self::$verificationUrlPrepare = self::getDbInstance()->prepare('SELECT donnees_structure_url
            FROM blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url AND blog_messages_id =:blog_messages_id
            AND donnees_structure_home <> :home');
        }
        return self::$verificationUrlPrepare;
    }

    public function verificationUrlExecute($var_titre_url,$blogMessagesId)
    {
        $home = 1;
        $verificationUrlPrepare=self::verificationUrlPrepare();

        $attributes = array(
            'donnees_structure_url'=>$var_titre_url,
            'blog_messages_id'=>$blogMessagesId,
            'home'=>$home
            );

        $nb_total = self::getDbInstance()->execute($verificationUrlPrepare,$attributes,'');

        return $nb_total;
    }
    
    private function verificationUrlCreatingPrepare()
    {
        if(empty(self::$verificationUrlCreatingPrepare))
        {
            self::$verificationUrlCreatingPrepare = self::getDbInstance()->prepare('SELECT donnees_structure_url
            FROM blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE donnees_structure_url = :donnees_structure_url');
        }
        return self::$verificationUrlCreatingPrepare;
    }

    public function verificationUrlCreatingExecute($var_titre_url)
    {
        $verificationUrlCreatingPrepare=self::verificationUrlCreatingPrepare();

        $attributes = array(
            'donnees_structure_url'=>$var_titre_url
            );

        $nb_total = self::getDbInstance()->execute($verificationUrlCreatingPrepare,$attributes,'');
        //$nb_total = self::getDbInstance()->rowCount($plugins_verif);
        return $nb_total;
    }
    
    private function checkHomePagePrepare()
    {
        if(empty(self::$checkHomePagePrepare))
        {
            self::$checkHomePagePrepare = self::getDbInstance()->prepare('SELECT donnees_structure_home,
            pays_langues_defaut, COUNT(donnees_structure_id) AS count
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_groupe = :donnees_structure_groupe AND donnees_structure_langue_pays=:donnees_structure_langue_pays');
        }
        return self::$checkHomePagePrepare;
    }

    public function checkHomePageExecute($groupe,$langue_pays)
    {
        $checkHomePagePrepare=self::checkHomePagePrepare();

        $attributes = array(
            'donnees_structure_groupe'=>$groupe,
            'donnees_structure_langue_pays'=>$langue_pays
            );

        $nb_total = self::getDbInstance()->execute($checkHomePagePrepare,$attributes);
        return $nb_total;
    }
}