<?php
declare(strict_types=1);

namespace Plugins\blog\privates\src\model\classes ;

use \Core\privates\src\model\traits\FormManagementContentTrait ;
use \Core\hybrid\src\model\traits\NumberingManagementTrait ;


class CommentsManagement implements \Plugins\blog\privates\src\model\interfaces\CommentsManagementInterface
{
    use FormManagementContentTrait,NumberingManagementTrait;

    private $CommentsManager;
    private $FormatageTextes;

    private $blogId;
    private $donneesStructureId;
    private $pluginId;
    private $action;
    private $sousAction;
    private $post;
    private $group;
    private $countryLanguageAbbreviated;
    private $root;
    
    private $numberShow=2;

    //debut setters
    public function setBlogId($blogId)
    {
        $this->blogId=$blogId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId=$donneesStructureId;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

    public function setAction($action)
    {
        $this->action=$action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction=$sousAction;
    }

    public function setPost($post)
    {
        $this->post=$post;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    
    public function setRacine($root)
    {
        $this->root=$root;
    }
    //fin setters

    public function getLanguePaysAbrege()
    {
        return $this->countryLanguageAbbreviated;
    }

    public function commentsManager(\Plugins\blog\privates\src\modelManager\interfaces\CommentsManagerInterface $CommentsManager)
    {
        $this->CommentsManager=$CommentsManager;
        return $this->CommentsManager;
    }

    public function commentsManagerAllocation()
    {
        return self::commentsManager(new \Plugins\blog\privates\src\modelManager\classes\CommentsManager);
    }

    public function commentsManagementManager($commentsStatus,$currentPage)
    {
        return self::commentsManagerAllocation()->commentsManagementManager($commentsStatus,$this->numberShow,$currentPage);
    }

    public function setFormatageTextes(FormatageTextesInterface $FormatageTextes)
    {
        $this->FormatageTextes=$FormatageTextes;
        return $this->FormatageTextes;
    }
    
    private function buttonCommentsManagement($commentsStatus,$commentsId)
    {
        //en attente
        if($commentsStatus == 1)
        {
            $return = '<form method="post" name="publish" class="publish formDesign">
                      <input type="submit" value="Publier" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="delete" class="delete formDesign">
                      <input type="submit" value="Supprimer" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="report" class="report formDesign">
                      <input type="submit" value="Signaler" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>';
        }
        //validé
        elseif($commentsStatus == 2)
        {
            $return = '<form method="post" name="disable" class="disable formDesign">
                      <input type="submit" value="Désactiver" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="delete" class="delete formDesign">
                      <input type="submit" value="Supprimer" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="report" class="report formDesign">
                      <input type="submit" value="Signaler" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>';
        }
        //désactivé
        elseif($commentsStatus == 3)
        {
            $return = '<form method="post" name="reactivate" class="reactivate formDesign">
                      <input type="submit" value="Réactiver" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="delete" class="delete formDesign">
                      <input type="submit" value="Supprimer" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="report" class="report formDesign">
                      <input type="submit" value="Signaler" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>';
        }
        //signalé
        elseif($commentsStatus == 4)
        {
            $return = '<form method="post" name="publish" class="publish formDesign">
                      <input type="submit" value="Publier" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>
                      <form method="post" name="delete" class="delete formDesign">
                      <input type="submit" value="Supprimer" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value='.$commentsId.'>
                      </form>';
        }
        return $return;
    }

    public function commentsManagementDatas($commentsStatus,$currentPage)
    {
        $commentsManagementManager = self::commentsManagementManager($commentsStatus,$currentPage);
        $return='';
        
        foreach($commentsManagementManager as $datas)
        {
            $nb=$datas->nb_ct;
            $button = self::buttonCommentsManagement($commentsStatus,$datas->blog_messages_commentaires_id);

            $return.="<div class=commentsContent>$button <br/><span class=commentsNicknameTitle>Pseudo</span> :<br/> <span class=commentsNickname>$datas->blog_messages_commentaires_pseudo</span> <p class=commentsMessage>Commentaire :<br/>$datas->blog_messages_commentaires_commentaire</p></div>";
        }

        $return .= self::numberPages($currentPage,$nb);
        return $return;
    }
}