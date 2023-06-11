<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\src\model ;

use \Plugins\blog\hybrid\src\modelManager\BlogManagerInterface ;
use \Plugins\blog\hybrid\src\modelManager\BlogManager ;
use \Core\hybrid\src\model\FilterInterface ;
use \Core\hybrid\src\model\Filter ;
use \Core\public\src\model\FormatageTextesInterface ;
use \Core\public\src\model\FormatageTextes ;
use \Core\hybrid\src\model\GestionBbCodeInterface ;
use \Core\hybrid\src\model\GestionBbCode ;
use \Core\hybrid\src\model\NumberingManagement ;
use \Core\hybrid\src\model\NumberingManagementInterface ;
use \Core\hybrid\src\model\DateClassInterface ;
use \Core\hybrid\src\model\DateClass ;

class Blog implements BlogInterface
{
    protected static $GetGestionBbCode;
    protected $returnDatas = '';
    protected $begin;
    protected int $loop = 1;
    protected $updateDate_ok='';
    protected $numberShow = 2;
    protected $currentLevel = 1;
    protected $numberPages;
    protected $end;
    protected $nextLink='';
    protected $previousLink='';
    protected $returnPages='';
    protected $titleUrl;
    protected $countryLanguageAbbreviated;
    protected $NumberingManagement;
    protected int $numberEntries = 0;
    protected int $numberEntries2 = 1;
    protected int $numberEntries3 = 1;
    protected int $numberEntriesok = 1;
    protected $mini;
    protected $maxi;
    protected $currentPage;
    protected $return2='';
    protected $categoryOk='';
    protected $currentPageCategory='';

    public function __construct()
    {
    }
    
    public function setCategorie($category)
    {
        $this->category=$category;
    }

    public function setPageActuelle($currentPage)
    {
        $this->currentPage=$currentPage;
    }

    public function setSuivantLien($nextLink)
    {
        $this->nextLink=$nextLink;
    }

    public function setTitreUrl($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function getTitreUrl()
    {
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->titleUrl;
    }

    public function setLanguePaysAbrege($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }

    public function getLanguePaysAbrege()
    {
        return $this->countryLanguageAbbreviated;
    }

    private function setBlogManager(BlogManagerInterface $BlogManager)
    {
        $this->BlogManager=$BlogManager;
        return $this->BlogManager;
    }

    private function getBlogManager()
    {
        return self::setBlogManager(new BlogManager);
    }

    private function setExtraitArticlesAccueil()
    {
        $blog=$this->getBlogManager();
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        return $blog->extraitArticlesAccueilManager();
    }

    private function setExtraitArticlesBlog()
    {
        $blog=$this->getBlogManager();
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        //$blog->setCategorie($this->category);
        return $blog->extraitArticlesBlogManager();
    }

    private function setArticlesBlogCommentaires()
    {
        $blog=$this->getBlogManager();
        $blog->setTitreUrl($this->urlTitle);
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        return $blog->articlesBlogCommentairesManager();
    }

    private function setArticlesBlog()
    {
        $blog=$this->getBlogManager();
        $blog->setTitreUrl($this->urlTitle);
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        return $blog->articlesBlogManager();
    }

    private function blogCount($affichage_blog_menu_ctx)
    {
        return $this->getBlogManager()->blogCount($affichage_blog_menu_ctx);
    }
    
    private function setFilter(FilterInterface $FilterInterface)
    {
        $this->FilterInterface=$FilterInterface;
        return $this->FilterInterface;
    }

    private function getFilter()
    {
        return self::setFilter(new Filter);
    }

    private function mb_substr($string,$start,$lenght,$encode)
    {
        return $this->getFilter()->mb_substr($string,$start,$lenght,$encode);
    }

    private function setFormatageTextes(FormatageTextesInterface $textFormatting)
    {
        $this->textFormatting=$textFormatting;
        return $this->textFormatting;
    }

    private function getFormatageTextes()
    {
        return $this->setFormatageTextes(new FormatageTextes);
    }

    protected function ajoutCode($texte)
    {
        return $this->getFormatageTextes()->traitementAjoutCode($texte);
    }

    private function setGestionBbCode(GestionBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode=$GestionBbCode;
        return $this->GestionBbCode;
    }

    private function getGestionBbCode()
    {
        if(empty(self::$GetGestionBbCode))
        {
            self::$GetGestionBbCode=$this->setGestionBbCode(new GestionBbCode);
        }
        return self::$GetGestionBbCode;
    }

    protected function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    private function setNumberingManagement(NumberingManagementInterface $NumberingManagement)
    {
        $this->NumberingManagement=$NumberingManagement;
        return $this->NumberingManagement;
    }

    private function getNumberingManagement()
    {
        return self::setNumberingManagement(new NumberingManagement);
    }
    
    public function mini()
    {
        return $this->getNumberingManagement()->mini($this->currentPage);
    }

    public function maxi()
    {
        return $this->getNumberingManagement()->maxi($this->currentPage);
    }

    public function previous()
    {
        return $this->getNumberingManagement()->previous($this->currentPage);
    }

    public function next()
    {
        return $this->getNumberingManagement()->next($this->currentPage);
    }

    public function submitPrevious()
    {
        return $this->getNumberingManagement()->submitPrevious();
    }
    
    public function submitNext()
    {
        return $this->getNumberingManagement()->submitNext();
    }
    
    public function numberShowPages($nb)
    {
        return $this->getNumberingManagement()->numberShowPages($nb,$this->numberShow);
    }

    public function valueBegin()
    {
        return $this->begin = $this->getNumberingManagement()->valueBegin($this->currentPage,$this->numberShow);
    }

    public function valueEnd()
    {
        return $this->end = $this->getNumberingManagement()->valueEnd($this->currentPage,$this->numberShow);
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
    
    private function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }

    public function setTraductionStatiqueBlog($traduction_statique_blog)
    {
        $this->traduction_statique_blog=$traduction_statique_blog;
    }
    
    protected function numberPages($numberPages_afficher)
    {
        $return = '';

        $valeur_precedent = self::previous();
        $valeur_next = self::next();
        for($i=1;$i<=$numberPages_afficher;$i++)
        {
            if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
            {
                $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.self::submitPrevious().'
                </form>';
            }

            if($i != $this->currentPage)
            {
                $this->return2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                <input type="submit" value="'.$i.'">
                </form>';
            }
            else
            {
                $this->return2 .= ''.$i.' ';
            }

            if($this->currentPage != $numberPages_afficher && ($this->currentPage != ($i+1)))
            {
                $this->nextLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_next.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.self::submitNext().'
                </form>';
            }
            if($i == $numberPages_afficher)
            {
                $return .= '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
            }
        }
        return $return;
    }

    public function showHomePagesBlog()
    {
        self::valueBegin();
        $affichage_blog_menu=self::setExtraitArticlesAccueil();
        //$countryLangageAbbreviated=self::langueAbrege();

        $return = '';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = self::showDate($affichage_blog_menu_d->blog_messages_creation);
            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $this->updateDate_ok = ''.self::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            $message_page_formate = self::ajoutCode($affichage_blog_menu_d->donnees_structure_message);

            $return .='<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLangageAbbreviated][18])).' : '.$creationDate.'<br/>
            '.$this->updateDate_ok.'
            '.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
            $return .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
            <h2 class = "blog_h2">'.self::bbcode('<a href="'.$affichage_blog_menu_d->pays_langues_abrege.'/'.$affichage_blog_menu_d->donnees_structure_url.'">'.$affichage_blog_menu_d->donnees_structure_titre_page.'</a>').'</h2><div class="texte">'.self::bbcode($message_page_formate).'</div></section>';
        }
        return $return;
    }

    public function afficherExtraitArticlesBlog()
    {
        $return ='';
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setExtraitArticlesBlog();

        self::valueBegin();
        self::valueEnd();

        $nb_total_mess = self::blogCount($affichage_blog_menu_ctx);

        foreach($affichage_blog_menu_ctx as $affichage_blog_menu_d_2)
        {
            if(empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id]))
            {
                $this->numberPages++;

                if(!empty($partie1[$this->numberPages-1]) && ($this->numberPages-1 >= $this->begin && $this->numberPages-1 <= $this->end))
                {
                    $return .= $partie1[$this->numberPages-1] .= $tableau_categories[$this->numberPages-1] .= $partie2[$this->numberPages-1];

                    unset($partie1[$this->numberPages-1]);
                    unset($tableau_categories[$this->numberPages-1]);
                    unset($partie2[$this->numberPages-1]);
                }
                $category = '';

                if(!empty($affichage_blog_menu_d_2->blog_messages_mise_jour))
                {
                    $this->updateDate_ok = ''.self::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>';
                }

                $partie1[$this->numberPages] = '<section class = "blog_section">'.self::bbcode($this->traduction_statique_blog[$this->countryLangageAbbreviated][18]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>
                '.$this->updateDate_ok.'';

                if(!empty($affichage_blog_menu_d_2->donnees_structure_message))
                {
                    $affichage_message = self::bbcode($affichage_blog_menu_d_2->donnees_structure_message);
                }
                else
                {
                    $affichage_message='';
                }
                $partie2[$this->numberPages] ='<h2 class="blog_h2"><a href="'.$this->countryLanguageAbbreviated.'/'.$affichage_blog_menu_d_2->donnees_structure_url.'/">'.$affichage_blog_menu_d_2->donnees_structure_titre_page.'</a></h2>
                <p>'.self::mb_substr($affichage_message,0,300,'UTF-8').'</p></section>';

                $tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id] = $affichage_blog_menu_d_2->blog_messages_id;
            }

            if(empty($tableau_categories[$this->numberPages]))
            {
                $category .= $affichage_blog_menu_d_2->blog_categories_nom;
                $tableau_categories[$this->numberPages] = $category;
            }
            else
            {
                $category .= ' '.$affichage_blog_menu_d_2->blog_categories_nom.'';
                $tableau_categories[$this->numberPages] = $category;
            }

            if($this->loop == $nb_total_mess && ($this->numberPages >= $this->begin && $this->numberPages <= $this->end))
            {
                $this->returnDatas .= $partie1[$this->numberPages] .= $tableau_categories[$this->numberPages] .= $partie2[$this->numberPages]; 
            }

            
            $this->loop++;
        }

            $numberPages_afficher=self::numberShowPages($affichage_blog_menu_d_2->nb_ct);
            $return .= self::numberPages($numberPages_afficher);

        return $return;
    }

    public function afficherArticlesBlogCommentaires()
    {
        self::valueBegin();
        self::valueEnd();
        $previous = self::previous();
        $next = self::next();
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu=self::setArticlesBlogCommentaires();

        $nb_total_mess = self::blogCount($affichage_blog_menu);

        $commentaires = '';
        
        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = self::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.self::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $metaDatasTitle = $affichage_blog_menu_d->donnees_structure_titre_page;
            
            $metaDatasMessage = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLangageAbbreviated][18])).' : '.$creationDate.'<br/>
                '.$updateDateOk.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($metaDatasTitle).'</h2><div class="texte">'.self::bbcode($metaDatasMessage).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
            if((empty($tabli[$affichage_blog_menu_d->blog_messages_commentaires_id]) OR ($nb_total_mess == 1)) && $affichage_blog_menu_d->nb_ct > 1)
            {
                if($this->numberEntries2 >= $this->begin && $this->numberEntries2 <= $this->end)
                {
                    //$date_creation_com = new Datetime($affichage_blog_menu_d->blog_messages_commentaires_date);

                    $commentaires .= '<section class = "blog_section_commentaire">'.self::bbcode($this->traduction_statique_blog[$this->countryLangageAbbreviated][18]).' : '.$creationDate.'<br/>';

                    $showMessage = self::bbcode($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                    $commentaires .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
                    <p>'.$showMessage.'</p></section>';
                }

                if($this->numberEntriesok == $this->numberShow OR $nb_total_mess == $this->loop)
                {
                    if($this->numberEntries3 == $previous && $previous != 0)
                    {
                        $this->previousLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        '.self::submitPrevious().'
                        </form>';
                    }
                    if($this->numberEntries3 == $next && $next != 0)
                    {
                        $this->nextLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        '.self::submitNext().'
                        </form>';
                    }
                    if(($this->numberEntries >= $this->mini && $this->numberEntries <= $this->maxi) OR ($this->loop == $nb_total_mess) OR ($this->numberEntries == 1))
                    {
                        if($this->currentPage != $this->numberEntries3)
                        {
                            $this->return2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                            <input type="submit" value="'.$this->numberEntries3.' ">
                            </form>';
                        }
                        else
                        {
                            $this->return2 .= ''.$this->numberEntries3.' ';
                        }
                        $this->numberEntries = 0;
                    }
                    else
                    {
                        if(empty($tab_num[0]))
                        {
                            $this->return2 .= '... ';
                        }
                        $tab_num[0] = 1;
                    }

                    $this->numberEntriesok = 1;
                    $this->numberEntries3++;
                }
                else
                {
                    $this->numberEntriesok++;
                }
                $this->numberEntries++;
                $tabli[$affichage_blog_menu_d->blog_messages_commentaires_id] = 1;
                $this->numberEntries2++;
            }
            if(($this->loop == $nb_total_mess && $this->numberEntries3 > 1) && $affichage_blog_menu_d->nb_ct > 1)
            {
                $this->returnPages = '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
            }
            $this->loop++;
        }

        $this->returnDatas .= '';

        return $this->returnDatas;
    }

    public function afficherArticlesBlog()
    {
        //$countryLangageAbbreviated=self::langueAbrege();
        $setArticlesBlog=self::setArticlesBlog();
        $nb_total_mess = self::blogCount($setArticlesBlog);

        foreach($setArticlesBlog as $affichage_blog_menu_d)
        {
            $date_creation = self::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.self::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $titre_page = $affichage_blog_menu_d->donnees_structure_titre_page;
            $message_page = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][18])).' : '.$date_creation.'<br/>
                '.$updateDateOk.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($titre_page).'</h2><div class="texte">'.self::bbcode($message_page).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
        }
        return $this->returnDatas;
    }
}