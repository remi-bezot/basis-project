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
use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionneeInterface ;
use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionnee ;
use \Core\hybrid\src\model\NumberingManagement ;
use \Core\hybrid\src\model\NumberingManagementInterface ;
use \Core\hybrid\src\model\DateClassInterface ;
use \Core\hybrid\src\model\DateClass ;

class Blog implements BlogInterface
{
    private static $GetGestionBbCode;
    private static $GetLangueSelectionnee;
    private $returnDatas = '';
    private $begin;
    private int $loop = 1;
    private $updateDate_ok='';
    private $numberShow = 2;
    private $currentLevel = 1;
    private $numberPages;
    private $end;
    private $nextLink='';
    private $previousLink='';
    private $returnPages='';
    private $titleUrl;
    private $countryLangageAbbreviated;
    private $NumberingManagement;
    private int $numberEntries = 0;
    private int $numberEntries2 = 1;
    private int $numberEntries3 = 1;
    private int $numberEntriesok = 1;
    private int $previous;
    private int $next;
    private $mini;
    private $maxi;
    private $currentPage;
    private $return2='';
    private $categoryOk='';
    private $currentPageCategory='';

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

    public function setTitreUrl($titleUrl)
    {
        $this->titleUrl=$titleUrl;
    }

    public function getTitreUrl()
    {
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->titleUrl;
    }

    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
    }

    public function getLanguePaysAbrege()
    {
        return $this->countryLangageAbbreviated;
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
        return $this->getBlogManager()->extraitArticlesAccueilManager();
    }

    private function setExtraitArticlesBlog($countryLangageAbbreviated)
    {
        return $this->getBlogManager()->extraitArticlesBlogManager($this->category,$countryLangageAbbreviated);
    }

    private function setArticlesBlogCommentaires()
    {
        return $this->getBlogManager()->articlesBlogCommentairesManager($this->titleUrl,$this->countryLangageAbbreviated);
    }

    private function setArticlesBlog()
    {
        return $this->getBlogManager()->articlesBlogManager();
    }

    private function setArticlesBlogAdmin()
    {
        return $this->getBlogManager()->articlesBlogAdminManager($this->countryLangageAbbreviated);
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

    private function ajoutCode($texte)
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

    private function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    private function setLangueSelectionnee(LangueSelectionneeInterface $langageSelected)
    {
        $this->langageSelected=$langageSelected;
        return $this->langageSelected;
    }

    private function getLangueSelectionnee()
    {
        if(empty(self::$GetLangueSelectionnee))
        {
            self::$GetLangueSelectionnee=$this->setLangueSelectionnee(new LangueSelectionnee);
        }
        return self::$GetLangueSelectionnee;
    }

    private function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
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

    public function setTraductionStatiqueBlog($traduction_statique_blog)
    {
        $this->traduction_statique_blog=$traduction_statique_blog;
    }

    public function showHomePagesBlog($traduction_statique_blog)
    {
        self::valueBegin();
        $affichage_blog_menu=self::setExtraitArticlesAccueil();
        $countryLangageAbbreviated=self::langueAbrege();

        $return = '';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = self::showDate($affichage_blog_menu_d->blog_messages_creation);
            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $this->updateDate_ok = ''.self::bbcode($traduction_statique_blog[$countryLangageAbbreviated][20]).' : '.$updateDate->format('d-m-Y').'<br/>';
            }
            $message_page_formate = self::ajoutCode($affichage_blog_menu_d->donnees_structure_message);

            $return .='<section class = "blog_section">'.self::bbcode(ucfirst($traduction_statique_blog[$countryLangageAbbreviated][18])).' : '.$creationDate->format('d-m-Y').'<br/>
            '.$this->updateDate_ok.'
            '.self::bbcode(ucfirst($traduction_statique_blog[$countryLangageAbbreviated][19])).' :';
            $return .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
            <h2 class = "blog_h2">'.self::bbcode('<a href="'.$affichage_blog_menu_d->pays_langues_abrege.'/'.$affichage_blog_menu_d->donnees_structure_url.'">'.$affichage_blog_menu_d->donnees_structure_titre_page.'</a>').'</h2><div class="texte">'.self::bbcode($message_page_formate).'</div></section>';
        }
        return $return;
    }
    
    private function numberPages($numberPages_afficher)
    {
        $return = '';
        for($i=1;$i<=$numberPages_afficher;$i++)
                {
                    if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                    {
                        $valeur_precedent = $this->currentPage - 1;
                        $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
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
                        $valeur_next = $this->currentPage + 1;
                        $this->nextLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_next.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }

                    if($i == $numberPages_afficher)
                    {
                        $return .= '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
                    }
                }
                return $return;
    }

    public function afficherExtraitArticlesBlog()
    {
        $return ='';
        $countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setExtraitArticlesBlog($countryLangageAbbreviated);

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
                    //$updateDate = self::showDate($affichage_blog_menu_d_2->blog_messages_mise_jour);
                    $this->updateDate_ok = ''.self::bbcode($this->traduction_statique_blog[$countryLangageAbbreviated][20]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>';
                }

                //$creationDate = self::showDate($affichage_blog_menu_d_2->blog_messages_creation);
                $partie1[$this->numberPages] = '<section class = "blog_section">'.self::bbcode($this->traduction_statique_blog[$countryLangageAbbreviated][18]).' : '.self::showDate($affichage_blog_menu_d_2->blog_messages_creation).'<br/>
                '.$this->updateDate_ok.'';

                if(!empty($affichage_blog_menu_d_2->donnees_structure_message))
                {
                    $affichage_message = self::bbcode($affichage_blog_menu_d_2->donnees_structure_message);
                }
                else
                {
                    $affichage_message='';
                }
                $partie2[$this->numberPages] ='<h2 class="blog_h2"><a href="'.$countryLangageAbbreviated.'/'.$affichage_blog_menu_d_2->donnees_structure_url.'/">'.$affichage_blog_menu_d_2->donnees_structure_titre_page.'</a></h2>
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
        self::previous();
        self::next();
        $countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu=self::setArticlesBlogCommentaires();
        $nb_total_mess = self::blogCount($affichage_blog_menu);

        $commentaires = '';
        
        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $creationDate = self::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.self::bbcode($this->traduction_statique_blog[$countryLangageAbbreviated][20]).' : '.$updateDate->format('d-m-Y').'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $metaDatasTitle = $affichage_blog_menu_d->donnees_structure_titre_page;
            
            $metaDatasMessage = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$countryLangageAbbreviated][18])).' : '.$creationDate->format('d-m-Y').'<br/>
                '.$updateDateOk.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$countryLangageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($metaDatasTitle).'</h2><div class="texte">'.self::bbcode($metaDatasMessage).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
            if((empty($tabli[$affichage_blog_menu_d->blog_messages_commentaires_id]) OR ($nb_total_mess == 1)) && $affichage_blog_menu_d->nb_ct > 1)
            {
                if($this->numberEntries2 >= $this->begin && $this->numberEntries2 <= $this->end)
                {
                    //$date_creation_com = new Datetime($affichage_blog_menu_d->blog_messages_commentaires_date);

                    $commentaires .= '<section class = "blog_section_commentaire">'.self::bbcode($this->traduction_statique_blog[$countryLangageAbbreviated][18]).' : '.$creationDate->format('d-m-Y').'<br/>';

                    $showMessage = self::bbcode($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                    $commentaires .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
                    <p>'.$showMessage.'</p></section>';
                }

                if($this->numberEntriesok == $this->numberShow OR $nb_total_mess == $this->loop)
                {
                    if($this->numberEntries3 == $this->previous && $this->previous != 0)
                    {
                        $this->previousLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';
                    }
                    if($this->numberEntries3 == $this->next && $this->next != 0)
                    {
                        $this->nextLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->numberEntries3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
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
        $countryLangageAbbreviated=self::langueAbrege();
        $setArticlesBlog=self::setArticlesBlog();
        $nb_total_mess = self::blogCount($setArticlesBlog);

        foreach($setArticlesBlog as $affichage_blog_menu_d)
        {
            $date_creation = self::showDate($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = ''.self::bbcode($this->traduction_statique_blog[$countryLangageAbbreviated][20]).' : '.$updateDate->format('d-m-Y').'<br/>';
            }
            else
            {
                $updateDateOk = '';
            }

            $titre_page = $affichage_blog_menu_d->donnees_structure_titre_page;
            $message_page = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->returnDatas .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$countryLangageAbbreviated][18])).' : '.$date_creation->format('d-m-Y').'<br/>
                '.$updateDateOk.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$countryLangageAbbreviated][19])).' :';
                $this->returnDatas .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($titre_page).'</h2><div class="texte">'.self::bbcode($message_page).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
        }
        return $this->returnDatas;
    }

    public function afficherExtraitArticlesBlogAdmin()
    {
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setArticlesBlogAdmin();

        $this->returnDatas .='<div id = "corps_page_blog"><article>';

        $nb_total_mess = self::blogCount($affichage_blog_menu_ctx);

        foreach($affichage_blog_menu_ctx as $affichage_blog_menu_d_2)
        {
            if(empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id]))
            {
                $this->numberPages++;

                if(!empty($partie1[$this->numberPages-1]) && ($this->numberPages-1 >= $this->begin && $this->numberPages-1 <= $this->end))
                {
                    $this->returnDatas .= $partie1[$this->numberPages-1] .= $tableau_categories[$this->numberPages-1] .= $partie2[$this->numberPages-1];

                    unset($partie1[$this->numberPages-1]);
                    unset($tableau_categories[$this->numberPages-1]);
                    unset($partie2[$this->numberPages-1]);
                }
                $category = '';

                $partie1[$this->numberPages] = '<section class = "blog_section"><br/>';

                $partie2[$this->numberPages] ='<h2 class="blog_h2">'.$affichage_blog_menu_d_2->donnees_structure_titre_page.'</h2>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
                <input type="hidden" name="blog_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Modifier l\'article" />
                </form>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_suppression" class="valeur_action"/>
                <input type="hidden" name="blog_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Supprimer l\'article" />
                </form>
                </section>';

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
            if($this->numberPages >= $this->end+1 OR $nb_total_mess == $this->loop)
            {
                $numberPages_afficher = ceil($affichage_blog_menu_d_2->nb_ct/$this->numberShow);
                for($i=1;$i<=$numberPages_afficher;$i++)
                {
                    if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                    {
                        $valeur_precedent = $this->currentPage - 1;
                        $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->currentLevel.''.$categoryOk.''.$currentPageCategory.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';

                    }
                    if($i != $this->currentPage)
                    {
                        $this->return2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->currentLevel.''.$this->$categoryOk.''.$this->currentPageCategory.'">
                        <input type="submit" value="'.$i.'">
                        </form>';
                    }
                    else
                    {
                        $this->return2 .= ''.$i.' ';
                    }
                    if($this->currentPage != $numberPages_afficher && ($this->currentPage != ($i+1)))
                    {
                        $valeur_next = $this->currentPage + 1;
                        $this->nextLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_next.','.$this->currentLevel.''.$this->$categoryOk.''.$this->currentPageCategory.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }

                    if($i == $numberPages_afficher)
                    {
                        $this->returnDatas .= '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
                    }
                }
            break;
            }
            $this->loop++;
        }
        return $this->returnDatas;
    }
}