<?php
declare(strict_types=1);

namespace Plugins\blog\publics\src\model\classes ;

use \Plugins\blog\publics\src\modelManager\interfaces\CommentsManagerInterface ;
use \Plugins\blog\publics\src\modelManager\classes\CommentsManager ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Plugins\blog\publics\src\model\interfaces\CommentsInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class Comments implements CommentsInterface
{
    use CountryLanguageTrait;

    private string $username = '';
    private string $comment = '';
    private string $paysLanguesAbrege;
    private $adress1 = '';
    private $adress2 = '';
    private $adress3 = '';
    protected $traductionStatiqueBlog;
    private $action;
    private string $urlTitle;
    private $currentPage;
    private $numberShow = 2;
    private int $nb_afficher_commentaires = 2;

    private static $gestionBbCodeAllocation;

    public function __construct()
    {
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function setLanguageCountryAbbreviated($paysLanguesAbrege)
    {
        $this->paysLanguesAbrege=$paysLanguesAbrege;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
    }

    public function setUsername($username)
    {
        $this->username=$username;
    }

    public function setComment($comment)
    {
        $this->comment=$comment;
    }

    public function setAdress1($adress1)
    {
        $this->adress1=$adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2=$adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3=$adress3;
    }

    public function setPostAction($action)
    {
        $this->action=$action;
    }
    
    public function setCategorie($category)
    {
        $this->category=$category;
    }
    
    private function setNumberingManagement(NumberingManagementInterface $NumberingManagement)
    {
        $this->NumberingManagement=$NumberingManagement;
        return $this->NumberingManagement;
    }

    private function numberingManagementAllocation()
    {
        return self::setNumberingManagement(new NumberingManagement);
    }

    public function valueBegin()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueBegin();
    }

    public function valueEnd()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueEnd();
    }

    public function previous()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->previous();
    }

    public function next()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->next();
    }
    
    public function submitPrevious()
    {
        return $this->numberingManagementAllocation()->submitPrevious();
    }
    
    public function submitNext()
    {
        return $this->numberingManagementAllocation()->submitNext();
    }
    
    private function setDateClass(DateClassInterface $DateClassInterface)
    {
        $this->DateClassInterface=$DateClassInterface;
        return $this->DateClassInterface;
    }

    private function getDateClass()
    {
        return self::setDateClass(new DateClass);
    }
    
    public function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }
    
    public function gestionBbCode(GestionBbCodeInterface $gestionBbCode)
    {
        $this->gestionBbCode=$gestionBbCode;
        return $this->gestionBbCode;
    }

    public function gestionBbCodeAllocation()
    {
        if(empty(self::$gestionBbCodeAllocation))
        {
            self::$gestionBbCodeAllocation=self::gestionBbCode(new GestionBbCode);
        }
        return self::$gestionBbCodeAllocation;
    }

    public function bbcode($texte)
    {
        return $this->gestionBbCodeAllocation()->code($texte);
    }

    public function code_apercu($texte)
    {
        return $this->gestionBbCodeAllocation()->code_apercu($texte);
    }
    
    private function arraysInterface(ArraysInterface $arrays)
    {
        $this->arrays=$arrays;
        return $this->arrays;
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

    public function commentsManager(CommentsManagerInterface $commentsManager)
    {
        $this->commentsManager=$commentsManager;
        return $this->commentsManager;
    }

    public function commentsManagerAllocation()
    {
        return self::commentsManager(new CommentsManager);
    }

    private function showCommentsManager()
    {
        $commentsManagerAllocation=self::commentsManagerAllocation();
        $commentsManagerAllocation->setUrlTitle($this->urlTitle);
        $commentsManagerAllocation->setCurrentPage($this->currentPage);
        return $commentsManagerAllocation->showCommentsManager();
    }

    private function setInsertCommentsManager()
    {
        //return self::commentsManagerAllocation()->insertCommentsManager($this->username,$this->comment,$this->adress1,$this->adress2,$this->adress3,$this->paysLanguesAbrege,$this->titreUrl);
    }

    public function showComments()
    {
        $languageCountryAbbreviated = self::languageCountryAbbreviated();
        $affichageCommentaire = self::showCommentsManager();
        $return = "";
        if(is_array($affichageCommentaire))
        {
            $valeur_precedent = self::previous();
            $valeur_suivant = self::next();
            //$loop=self::valueBegin();
            //$end=self::valueEnd();
            $return2 = '';
            $precedent_lien="";
            $suivant_lien="";

            foreach($affichageCommentaire as $affichage_blog_menu_d)
            {
                $nb_total_mess=$affichage_blog_menu_d->nb_ct;
                $date_creation_com = self::showDate($affichage_blog_menu_d->blog_messages_commentaires_date);

                $return .= '<section class = "blog_section_commentaire">'.self::bbcode($this->traductionStatiqueBlog[$languageCountryAbbreviated][18]).' : '.$date_creation_com.'<br/>';

                $affichage_message = self::code_apercu($affichage_blog_menu_d->blog_messages_commentaires_commentaire);

                $return .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
                <p>'.$affichage_message.'</p></section>';
$nb_pages_afficher = ceil($affichage_blog_menu_d->nb_ct/$this->nb_afficher_commentaires);
            }
        }
        else
        {
            $return = "Aucun commentaire à afficher";
        }
        for($i=1;$i<=$nb_pages_afficher;$i++)
                    {
                        if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                        {
                            $precedent_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$valeur_precedent.','.$this->urlTitle.'">
                            '.self::submitPrevious().'
                            </form>';
                        }
                        if($i != $this->currentPage)
                        {
                            $return2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$i.','.$this->urlTitle.'">
                            <input type="submit" value="'.$i.' ">
                            </form>';
                        }
                        else
                        {
                            $return2 .= ''.$i.' ';
                        }
                        if($this->currentPage != $nb_pages_afficher && ($this->currentPage != ($i+1)))
                        {
                            $suivant_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$valeur_suivant.','.$this->urlTitle.'">
                            '.self::submitNext().'
                            </form>';
                        }
                        if($i == $nb_pages_afficher)
                        {
                            $return .= '<div id = "numeros_de_page">'.$precedent_lien.''.$return2.''.$suivant_lien.'</div>';
                        }
                    }
        return $return;
    }
}