<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelSendDatasController\classes;

use \Core\privates\src\model\traits\FormManagementContentTrait;
use \Core\hybrid\src\model\traits\NumberingManagementTrait;

class CommentsManagement implements \Plugins\blog\privates\src\model\interfaces\CommentsManagementInterface
{
    use FormManagementContentTrait;
    use NumberingManagementTrait;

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
    private $currentPage;
    private $commentStatus;
    private $commentId;
    private $numberShow = 2;

    //debut setters
    public function setBlogId($blogId)
    {
        $this->blogId = $blogId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId = $donneesStructureId;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    public function setAction($action)
    {
        $this->action = $action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction = $sousAction;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setRoot($root)
    {
        $this->root = $root;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setCommentStatus($commentStatus)
    {
        $this->commentStatus = $commentStatus;
    }

    public function setCommentId($commentId)
    {
        $this->commentId = $commentId;
    }

    //fin setters

    public function commentsManager(\Plugins\blog\privates\src\modelManager\interfaces\CommentsManagerInterface $CommentsManager)
    {
        $this->CommentsManager = $CommentsManager;
        return $this->CommentsManager;
    }

    public function commentsManagerAllocation()
    {
        return self::commentsManager(new \Plugins\blog\privates\src\modelManager\classes\CommentsManager);
    }

    public function commentsManagementManager()
    {
        $commentsManagerAllocation = self::commentsManagerAllocation();
        $commentsManagerAllocation->setCurrentPage($this->currentPage);
        $commentsManagerAllocation->setCommentStatus($this->commentStatus);
        return $commentsManagerAllocation->commentsManagementManager($this->numberShow);
    }

    public function commentsManagementManagerUpdate()
    {
        $commentsManagementManagerUpdate = self::commentsManagerAllocation();
        $commentsManagementManagerUpdate->setCommentId($this->commentId);
        $commentsManagementManagerUpdate->setCommentStatus($this->commentStatus);
        return $commentsManagementManagerUpdate->commentsManagementManagerUpdate();
    }

    public function setFormatageTextes(FormatageTextesInterface $FormatageTextes)
    {
        $this->FormatageTextes = $FormatageTextes;
        return $this->FormatageTextes;
    }

    private function buttonCommentsManagementPublish($commentsId)
    {
        $button = '<form method="post" name="publish" class="publish formDesign">
                      <input type="submit" value="Publier" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value=' . $commentsId . '>
                      <input type="hidden" class="action" name="action" value="publish">
                      <input type="hidden" class="currentPage" name="currentPage" value="' . $this->currentPage . '">
                      </form>';
        return $button;
    }

    private function buttonCommentsManagementDelete($commentsId)
    {
        $button = '<form method="post" name="delete" class="delete formDesign">
                      <input type="submit" value="Supprimer" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value=' . $commentsId . '>
                      <input type="hidden" class="action" name="action" value="delete">
                      <input type="hidden" class="currentPage" name="currentPage" value="' . $this->currentPage . '">
                      </form>';
        return $button;
    }

    private function buttonCommentsManagementReport($commentsId)
    {
        $button = '<form method="post" name="report" class="report formDesign">
                      <input type="submit" value="Signaler" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value=' . $commentsId . '>
                      <input type="hidden" class="action" name="action" value="report">
                      <input type="hidden" class="currentPage" name="currentPage" value="' . $this->currentPage . '">
                      </form>';
        return $button;
    }

    private function buttonCommentsManagementDisable($commentsId)
    {
        $button = '<form method="post" name="disable" class="disable formDesign">
                      <input type="submit" value="Désactiver" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value=' . $commentsId . '>
                      <input type="hidden" class="action" name="action" value="disable">
                      <input type="hidden" class="currentPage" name="currentPage" value="' . $this->currentPage . '">
                      </form>';
        return $button;
    }

    private function buttonCommentsManagementReactivate($commentsId)
    {
        $button = '<form method="post" name="reactivate" class="reactivate formDesign">
                      <input type="submit" value="Réactiver" class="inputDesign">
                      <input type="hidden" class="commentId" name="commentId" value=' . $commentsId . '>
                      <input type="hidden" class="action" name="action" value="reactivate">
                      <input type="hidden" class="currentPage" name="currentPage" value="' . $this->currentPage . '">
                      </form>';
        return $button;
    }

    private function buttonCommentsManagement($commentsId)
    {
        //en attente
        if ($this->commentStatus == 1) {
            $return = '' . self::buttonCommentsManagementPublish($commentsId) . '
                      ' . self::buttonCommentsManagementDelete($commentsId) . '
                      ' . self::buttonCommentsManagementReport($commentsId) . '';
        }
        //validé
        elseif ($this->commentStatus == 2) {
            $return = '' . self::buttonCommentsManagementDisable($commentsId) . '
                      ' . self::buttonCommentsManagementDelete($commentsId) . '
                      ' . self::buttonCommentsManagementReport($commentsId) . '';
        }
        //désactivé
        elseif ($this->commentStatus == 3) {
            $return = '' . self::buttonCommentsManagementReactivate($commentsId) . '
                      ' . self::buttonCommentsManagementDelete($commentsId) . '
                      ' . self::buttonCommentsManagementReport($commentsId) . '';
        }
        //signalé
        elseif ($this->commentStatus == 4) {
            $return = '' . self::buttonCommentsManagementPublish($commentsId) . '
                      ' . self::buttonCommentsManagementDelete($commentsId) . '';
        }
        return $return;
    }

    public function commentsManagementDatas()
    {
        $commentsManagementManager = self::commentsManagementManager();
        $return = '';
        $nb = 0;

        foreach ($commentsManagementManager as $datas) {
            $nb = $datas->nb_ct;
            $button = self::buttonCommentsManagement($datas->blog_messages_commentaires_id);

            $return .= "<div class=commentsContent>$button <br><span class=commentsNicknameTitle>Pseudo</span> :<br> <span class=commentsNickname>$datas->blog_messages_commentaires_pseudo</span> <p class=commentsMessage>Commentaire :<br>$datas->blog_messages_commentaires_commentaire</p></div>";
        }

        $return .= self::numberPages($this->currentPage, $nb);
        return $return;
    }

    public function commentsManagementUpdate()
    {
        $count = self::commentsManagementManagerUpdate();
        return $count;
    }
}