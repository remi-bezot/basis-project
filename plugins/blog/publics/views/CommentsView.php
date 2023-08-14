<?php
declare(strict_types=1);
namespace Plugins\blog\publics\views ;

//use \Plugins\blog\hybrid\views\CommentsViews ;

use \Plugins\blog\publics\src\model\interfaces\CommentsInterface ;
use \Plugins\blog\publics\src\model\classes\Comments ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;

class CommentsView extends \Plugins\blog\hybrid\views\CommentsView
{
    private $url;
    private $numberShow = 2;
    private int $loop = 1;
    private $nb_afficher_commentaires = 2;

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function setLanguageCountryAbbreviated($languageCountryAbbreviated)
    {
        $this->languageCountryAbbreviated=$languageCountryAbbreviated;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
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

    public function commentsInterface(CommentsInterface $comments)
    {
        $this->comments=$comments;
        return $this->comments;
    }

    public function commentsAllocation()
    {
        return self::commentsInterface(new Comments);
    }
    
    private function setAffichageCommentairesManager()
    {
        $commentsAllocation=self::commentsAllocation();
        $commentsAllocation->setUrlTitle($this->urlTitle);
        $commentsAllocation->setCurrentPage($this->currentPage);
        return $commentsAllocation->showComments();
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

    public function showComments()
    {
        $languageCountryAbbreviated = self::languageCountryAbbreviated();
        $affichageCommentaire = self::setAffichageCommentairesManager();
        $return = "";
        if(is_array($affichageCommentaire))
        {
        $valeur_precedent = self::previous();
        $valeur_suivant = self::next();
        $loop=self::valueBegin();
        $end=self::valueEnd();
        $return2 = '';
        $precedent_lien="";
        $suivant_lien="";
        
        foreach($affichageCommentaire as $affichage_blog_menu_d)
        {
            $nb_total_mess=$affichage_blog_menu_d->nb_ct;
            $date_creation_com = self::showDate($affichage_blog_menu_d->blog_messages_commentaires_date);

            $return .= '<section class = "blog_section_commentaire">'.parent::bbcode($this->traductionStatiqueBlog[$languageCountryAbbreviated][18]).' : '.$date_creation_com.'<br/>';

            $affichage_message = parent::code_apercu($affichage_blog_menu_d->blog_messages_commentaires_commentaire);

            $return .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
            <p>'.$affichage_message.'</p></section>';

            if($loop == $end)
            {
                $nb_pages_afficher = ceil($affichage_blog_menu_d->nb_ct/$this->nb_afficher_commentaires);

                for($i=1;$i<=$nb_pages_afficher;$i++)
                {
                    if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                    {
                        $precedent_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$valeur_precedent.','.$this->url.'">
                        '.self::submitPrevious().'
                        </form>';
                    }
                    if($i != $this->currentPage)
                    {
                        $return2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$i.','.$this->url.'">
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
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$valeur_suivant.','.$this->url.'">
                        '.self::submitNext().'
                        </form>';
                    }
                    if($i == $nb_pages_afficher)
                    {
                        $return .= '<div id = "numeros_de_page">'.$precedent_lien.''.$return2.''.$suivant_lien.'</div>';
                    }
                }
            }
            $loop++;
        }

        //return $this->retour_encode;
    }
    else
    {
        //return $this->retour_encode;
        $return = "Aucun commentaire à afficher";
    }
    return $return;
    }
}