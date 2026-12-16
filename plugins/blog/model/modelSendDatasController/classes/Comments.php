<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelSendDatasController\classes;

use Plugins\blog\model\modelManager\interfaces\CommentsManagerInterface;
use Plugins\blog\model\modelManager\classes\CommentsManager;
use Core\model\modelSendDatasController\interfaces\DateClassInterface;
use Core\model\modelSendDatasController\classes\DateClass;
use Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface;
use Core\model\modelSendDatasController\classes\ManagementBbCode;
use Core\model\modelSendDatasController\interfaces\ArraysInterface;
use Core\model\modelSendDatasController\classes\Arrays;
use Plugins\blog\model\modelSendDatasController\interfaces\CommentsInterface;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;
use Core\model\modelSendDatasController\traits\NumberingManagementTrait;

class Comments implements CommentsInterface
{
    use CountryLanguageTrait;
    use NumberingManagementTrait;

    private $DateClassInterface;
    private $ManagementBbCode;
    private $Arrays;
    private $CommentsManager;
    private string $username = '';
    private string $comment = '';
    private string $countryLanguageAbbreviated;
    private $adress1 = '';
    private $adress2 = '';
    private $adress3 = '';
    protected $traductionStatiqueBlog;
    private $action;
    private string $urlTitle;
    private $currentPage;
    private $numberShow = 2;
    private int $nb_afficher_commentaires = 2;
    private static $managementBbCodeAssignment;
    private int $numberShowComments = 0;
    private string $return = '';
    private string $return2 = '';

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setNumberShow($numberShow)
    {
        $this->numberShow = $numberShow;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setComment($comment)
    {
        $this->comment = $comment;
    }

    public function setAdress1($adress1)
    {
        $this->adress1 = $adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2 = $adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3 = $adress3;
    }

    public function setPostAction($action)
    {
        $this->action = $action;
    }

    public function setCategorie($category)
    {
        $this->category = $category;
    }

    private function dateClassInterface(DateClassInterface $DateClassInterface)
    {
        $this->DateClassInterface = $DateClassInterface;
        return $this->DateClassInterface;
    }

    private function dateClassAssignment()
    {
        return self::dateClassInterface(new DateClass);
    }

    public function showDate($date)
    {
        return self::dateClassAssignment()->showDate($date);
    }

    public function managementBbCode(ManagementBbCodeInterface $ManagementBbCode)
    {
        $this->ManagementBbCode = $ManagementBbCode;
        return $this->ManagementBbCode;
    }

    public function managementBbCodeAssignment()
    {
        if (empty(self::$managementBbCodeAssignment)) {
            self::$managementBbCodeAssignment = self::managementBbCode(new ManagementBbCode);
        }
        return self::$managementBbCodeAssignment;
    }

    public function bbcode($text)
    {
        return $this->managementBbCodeAssignment()->code($text);
    }

    public function code_apercu($text)
    {
        return $this->managementBbCodeAssignment()->previewCode($text);
    }

    private function arraysInterface(ArraysInterface $Arrays)
    {
        $this->Arrays = $Arrays;
        return $this->Arrays;
    }

    private function arrays()
    {
        return self::arraysInterface(new Arrays);
    }

    protected function filetotab($array)
    {
        return self::arrays()->filetotab($array);
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = self::filetotab($traductionStatiqueBlog);
    }

    public function commentsManager(CommentsManagerInterface $CommentsManager)
    {
        $this->CommentsManager = $CommentsManager;
        return $this->CommentsManager;
    }

    public function commentsManagerAssignement()
    {
        return self::commentsManager(new CommentsManager);
    }

    private function showCommentsManager()
    {
        $commentsManagerAllocation = self::commentsManagerAssignement();
        $commentsManagerAllocation->setUrlTitle($this->urlTitle);
        $commentsManagerAllocation->setNumberShow($this->numberShow);
        $commentsManagerAllocation->setCurrentPage($this->currentPage);
        return $commentsManagerAllocation->showCommentsManager();
    }

    public function showComments()
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $showComments = self::showCommentsManager();

        if (is_array($showComments) && !empty($showComments)) {
            $valeur_precedent = self::previous($this->currentPage);
            $valeur_suivant = self::next($this->currentPage);
            $precedent_lien = "";
            $suivant_lien = "";

            foreach ($showComments as $affichage_blog_menu_d) {
                $date_creation_com = self::showDate($affichage_blog_menu_d->blog_messages_commentaires_date);
                $this->return .= '<section class = "blog_section_commentaire">' . self::bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18]) . ' : ' . $date_creation_com . '<br>';
                $affichage_message = self::code_apercu($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                $this->return .= '<h2 class="blog_h2">' . $affichage_blog_menu_d->blog_messages_commentaires_pseudo . '</a></h2>
                <p>' . $affichage_message . '</p></section>';
                $this->numberShowComments = ceil($affichage_blog_menu_d->nb_ct / $this->nb_afficher_commentaires);
            }
        } else {
            $this->return = "Aucun commentaire à afficher";
        }
        for ($i = 1; $i <= $this->numberShowComments; $i++) {
            if ((($this->currentPage - 1) != 0) && ($this->currentPage != ($i - 1))) {
                $precedent_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $valeur_precedent . ',' . $this->urlTitle . '">
                ' . self::submitPrevious() . '
                </form>';
            }
            if ($i != $this->currentPage) {
                $this->return2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $i . ',' . $this->urlTitle . '">
                <input type="submit" value="' . $i . ' ">
                </form>';
            } else {
                $this->return2 .= '' . $i . ' ';
            }
            if ($this->currentPage != $this->numberShowComments && ($this->currentPage != ($i + 1))) {
                $suivant_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $valeur_suivant . ',' . $this->urlTitle . '">
                ' . self::submitNext() . '
                </form>';
            }
            if ($i == $this->numberShowComments) {
                $this->return .= '<div id = "numeros_de_page">' . $precedent_lien . '' . $this->return2 . '' . $suivant_lien . '</div>';
            }
        }
        return $this->return;
    }
}