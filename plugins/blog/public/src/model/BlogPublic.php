<?php
declare(strict_types=1);
namespace Plugins\blog\public\src\model ;

use \Plugins\blog\hybrid\src\model\Blog ;

use \Plugins\blog\public\src\modelManager\BlogPublicManagerInterface ;
use \Plugins\blog\public\src\modelManager\BlogPublicManager ;

class BlogPublic extends Blog implements BlogPublicInterface
{
    private function setBlogManager(BlogPublicManagerInterface $BlogManager)
    {
        $this->BlogManager=$BlogManager;
        return $this->BlogManager;
    }

    private function getBlogManager()
    {
        return self::setBlogManager(new BlogPublicManager);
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

    public function setTraductionStatiqueBlog($traduction_statique_blog)
    {
        $this->traduction_statique_blog=$traduction_statique_blog;
    }
    
    private function numberPages($numberPages_afficher)
    {
        $return = '';

        $valeur_precedent = parent::previous();
        $valeur_next = parent::next();
        for($i=1;$i<=$numberPages_afficher;$i++)
        {
            if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
            {
                $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.parent::submitPrevious().'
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
                '.parent::submitNext().'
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
        parent::valueBegin();
        $affichage_blog_menu=self::setExtraitArticlesAccueil();
        //$countryLangageAbbreviated=self::langueAbrege();

        $return = '';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = parent::showDate($affichage_blog_menu_d->blog_messages_creation);
            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $this->updateDate_ok = ''.self::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            $message_page_formate = parent::ajoutCode($affichage_blog_menu_d->donnees_structure_message);

            $return .='<section class = "blog_section">'.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][18])).' : '.$creationDate.'<br/>
            '.$this->updateDate_ok.'
            '.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
            $return .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
            <h2 class = "blog_h2">'.parent::bbcode('<a href="'.$affichage_blog_menu_d->pays_langues_abrege.'/'.$affichage_blog_menu_d->donnees_structure_url.'">'.$affichage_blog_menu_d->donnees_structure_titre_page.'</a>').'</h2><div class="texte">'.self::bbcode($message_page_formate).'</div></section>';
        }
        return $return;
    }

    public function afficherExtraitArticlesBlog()
    {
        $return ='';
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setExtraitArticlesBlog();

        parent::valueBegin();
        parent::valueEnd();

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
                    $this->updateDate_ok = ''.parent::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>';
                }

                $partie1[$this->numberPages] = '<section class = "blog_section">'.parent::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][18]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>
                '.$this->updateDate_ok.'';

                if(!empty($affichage_blog_menu_d_2->donnees_structure_message))
                {
                    $affichage_message = parent::bbcode($affichage_blog_menu_d_2->donnees_structure_message);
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
        parent::valueBegin();
        parent::valueEnd();
        $previous = parent::previous();
        $next = parent::next();
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu=self::setArticlesBlogCommentaires();

        $nb_total_mess = self::blogCount($affichage_blog_menu);

        $commentaires = '';
        
        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = parent::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = parent::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.parent::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $metaDatasTitle = $affichage_blog_menu_d->donnees_structure_titre_page;
            
            $metaDatasMessage = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][18])).' : '.$creationDate.'<br/>
                '.$updateDateOk.'
                '.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.parent::bbcode($metaDatasTitle).'</h2><div class="texte">'.parent::bbcode($metaDatasMessage).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
            if((empty($tabli[$affichage_blog_menu_d->blog_messages_commentaires_id]) OR ($nb_total_mess == 1)) && $affichage_blog_menu_d->nb_ct > 1)
            {
                if($this->numberEntries2 >= $this->begin && $this->numberEntries2 <= $this->end)
                {
                    //$date_creation_com = new Datetime($affichage_blog_menu_d->blog_messages_commentaires_date);

                    $commentaires .= '<section class = "blog_section_commentaire">'.parent::bbcode($this->traduction_statique_blog[$this->countryLangageAbbreviated][18]).' : '.$creationDate.'<br/>';

                    $showMessage = parent::bbcode($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                    $commentaires .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
                    <p>'.$showMessage.'</p></section>';
                }

                if($this->numberEntriesok == $this->numberShow OR $nb_total_mess == $this->loop)
                {
                    if($this->numberEntries3 == $previous && $previous != 0)
                    {
                        $this->previousLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        '.parent::submitPrevious().'
                        </form>';
                    }
                    if($this->numberEntries3 == $next && $next != 0)
                    {
                        $this->nextLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        '.parent::submitNext().'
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
            $date_creation = parent::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = parent::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.parent::bbcode($this->traduction_statique_blog[$this->countryLanguageAbbreviated][20]).' : '.$updateDate.'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $titre_page = $affichage_blog_menu_d->donnees_structure_titre_page;
            $message_page = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][18])).' : '.$date_creation.'<br/>
                '.$updateDateOk.'
                '.parent::bbcode(ucfirst($this->traduction_statique_blog[$this->countryLanguageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.parent::bbcode($titre_page).'</h2><div class="texte">'.parent::bbcode($message_page).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
        }
        return $this->returnDatas;
    }
}