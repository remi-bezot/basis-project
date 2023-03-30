<?php
declare(strict_types=1);

class Blog
{
    private static $GetGestionBbCode;
    private static $GetLangueSelectionnee;
    private $retour_d = '';
    private $debut;
    private int $boucle = 1;
    private $date_mj_ok='';
    private $nb_afficher = 2;
    private $niveau_courant = 1;
    private $nb_pages;
    private $end;
    private $suivant_lien='';
    private $precedent_lien='';
    private $retour_pages='';
    private $titre_url;
    private $langue_pays_abrege;
    private int $nb_entree = 0;
    private int $nb_entree2 = 1;
    private int $nb_entree3 = 1;
    private int $nb_entreeok = 1;
    private int $precedent;
    private int $suivant;
    private $mini;
    private $maxi;
    private $page_actuelle;
    private $retour2='';
    private $categorieok='';
    private $page_courante_categorie='';


    public function __construct()
    {
    }

    public function setSuivantLien()
    {
        $this->suivant_lien=$suivant_lien;
    }

    public function setTitreUrl($titre_url)
    {
        $this->titre_url=$titre_url;
    }

    public function getTitreUrl()
    {
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->titre_url;
    }

    public function setLanguePaysAbrege($langue_pays_abrege)
    {
        $this->langue_pays_abrege=$langue_pays_abrege;
    }

    public function getLanguePaysAbrege()
    {
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->langue_pays_abrege;
    }

    public function setBlogManager(BlogManagerInterface $BlogManager)
    {
        $this->BlogManager=$BlogManager;
        return $this->BlogManager;
    }

    public function getBlogManager()
    {
        return self::setBlogManager(new BlogManager);
    }

    public function setExtraitArticlesAccueil()
    {
        return $this->getBlogManager()->extraitArticlesAccueilManager();
    }

    public function setExtraitArticlesBlog()
    {
        return $this->getBlogManager()->extraitArticlesBlogManager($this->categorie,$this->langue_pays_abrege);
    }

    public function setArticlesBlogCommentaires()
    {
        return $this->getBlogManager()->articlesBlogCommentairesManager($this->titre_url,$this->langue_pays_abrege);
    }

    public function setArticlesBlog()
    {
        return $this->getBlogManager()->articlesBlogManager();
    }

    public function setArticlesBlogAdmin()
    {
        return $this->getBlogManager()->articlesBlogAdminManager($this->langue_pays_abrege);
    }

    public function blogCount($affichage_blog_menu_ctx)
    {
        return $this->getBlogManager()->blogCount($affichage_blog_menu_ctx);
    }

    public function setFormatageTextes(FormatageTextesInterface $FormatageTextes)
    {
        $this->FormatageTextes=$FormatageTextes;
        return $this->FormatageTextes;
    }

    public function getFormatageTextes()
    {
        return $this->setFormatageTextes(new FormatageTextes);
    }

    public function ajoutCode($texte)
    {
        return $this->getFormatageTextes()->traitementAjoutCode($texte);
    }

    public function setGestionBbCode(GestionBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode=$GestionBbCode;
        return $this->GestionBbCode;
    }

    public function getGestionBbCode()
    {
        if(empty(self::$GetGestionBbCode))
        {
            self::$GetGestionBbCode=$this->setGestionBbCode(new GestionBbCode);
        }
        return self::$GetGestionBbCode;
    }

    public function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    public function setLangueSelectionnee(LangueSelectionneeInterface $langueSelectionnee)
    {
        $this->langueSelectionnee=$langueSelectionnee;
        return $this->langueSelectionnee;
    }

    public function getLangueSelectionnee()
    {
        if(empty(self::$GetLangueSelectionnee))
        {
            self::$GetLangueSelectionnee=$this->setLangueSelectionnee(new LangueSelectionnee);
        }
        return self::$GetLangueSelectionnee;
    }

    public function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
    }

    public function setCategorie($categorie)
    {
        $this->categorie=$categorie;
    }

    public function setPageActuelle($page_actuelle)
    {
        $this->page_actuelle=$page_actuelle;
    }

    public function setTraductionStatiqueBlog($traduction_statique_blog)
    {
        $this->traduction_statique_blog=$traduction_statique_blog;
    }

    public function setMini()
    {
        $mini =$this->page_actuelle-2;
        $this->mini=$mini;
    }

    public function setMaxi()
    { 
        $maxi =$this->page_actuelle+2;
        $this->maxi=$maxi;
    }

    private function precedent()
    {
        $precedent = $this->page_actuelle-1;
        $this->precedent=$precedent;
        return $this->precedent;
    }
    private function suivant()
    {
        $suivant = $this->page_actuelle+1;
        $this->suivant=$suivant;
        return $this->suivant;
    }

    public function valueBeginEnd()
    {
        $precedent = self::precedent();
        if($this->nb_afficher == 1)
        {
            $begin = $this->page_actuelle;
            $end = $this->page_actuelle;
        }

        if($this->nb_afficher > 1 && $this->page_actuelle == 1)
        {
            $begin = 1;
            $end = $begin*$this->nb_afficher;
        }
        elseif($this->nb_afficher > 1 && $this->page_actuelle != 1)
        {
            $begin = ($precedent * $this->nb_afficher)+1;
            $end = ($precedent * $this->nb_afficher)+$this->nb_afficher;
        }
        return [$begin,$end];
    }

    public function valueBegin()
    {
        [$begin,$end]=self::valueBeginEnd();
        $this->begin=$begin;
    }

    public function valueEnd()
    {
        [$begin,$end]=self::valueBeginEnd();
        //return $end;
        $this->end=$end;
    }

    public function affichageExtraitArticlesAccueil()
    {
        self::valueBegin();
        $affichage_blog_menu=self::setExtraitArticlesAccueil();
        $langue_pays_abrege=self::langueAbrege();


        echo '<div id = "corps_page_blog"><article>
        <h2 class = "titre2">Eléments du blog</h2>';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $date_creation = new Datetime($affichage_blog_menu_d->blog_messages_creation);
            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $date_mj = new Datetime($affichage_blog_menu_d->blog_messages_mise_jour);
                $this->date_mj_ok = ''.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
            }

            $message_page_formate = self::ajoutCode($affichage_blog_menu_d->donnees_structure_message);

            echo'<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][18])).' : '.$date_creation->format('d-m-Y').'<br/>
            '.$this->date_mj_ok.'
            '.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][19])).' :';
            echo ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
            <h2 class = "blog_h2">'.self::bbcode('<a href="'.$affichage_blog_menu_d->pays_langues_abrege.'/'.$affichage_blog_menu_d->donnees_structure_url.'">'.$affichage_blog_menu_d->donnees_structure_titre_page.'</a>').'</h2><div class="texte">'.self::bbcode($message_page_formate).'</div></section>';
        }
        echo'</article></div>';
    }

    public function afficherExtraitArticlesBlog()
    {
        $langue_pays_abrege=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setExtraitArticlesBlog();

        self::valueBegin();
        self::valueEnd();
        //$precedent=self::precedent();

        $this->retour_d .='<div id = "corps_page_blog"><article>';

        $nb_total_mess = self::blogCount($affichage_blog_menu_ctx);

        foreach($affichage_blog_menu_ctx as $affichage_blog_menu_d_2)
        {
            if(empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id]))
            {
                $this->nb_pages++;

                if(!empty($partie1[$this->nb_pages-1]) && ($this->nb_pages-1 >= $this->begin && $this->nb_pages-1 <= $this->end))
                {
                    $this->retour_d .= $partie1[$this->nb_pages-1] .= $tableau_categories[$this->nb_pages-1] .= $partie2[$this->nb_pages-1];

                    unset($partie1[$this->nb_pages-1]);
                    unset($tableau_categories[$this->nb_pages-1]);
                    unset($partie2[$this->nb_pages-1]);
                }
                $categories = '';

                if(!empty($affichage_blog_menu_d_2->blog_messages_mise_jour))
                {
                    $date_mj = new Datetime($affichage_blog_menu_d_2->blog_messages_mise_jour);
                    $this->date_mj_ok = ''.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
                }

                $date_creation = new Datetime($affichage_blog_menu_d_2->blog_messages_creation);
                $partie1[$this->nb_pages] = '<section class = "blog_section">'.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][18]).' : '.$date_creation->format('d-m-Y').'<br/>
                '.$this->date_mj_ok.'';

                if(!empty($affichage_blog_menu_d_2->donnees_structure_message))
                {
                    $affichage_message = self::bbcode($affichage_blog_menu_d_2->donnees_structure_message);
                }
                else
                {
                    $affichage_message='';
                }
                $partie2[$this->nb_pages] ='<h2 class="blog_h2"><a href="'.$langue_pays_abrege.'/'.$affichage_blog_menu_d_2->donnees_structure_url.'/">'.$affichage_blog_menu_d_2->donnees_structure_titre_page.'</a></h2>
                <p>'.mb_substr($affichage_message, 0, 300,'UTF-8').'</p></section>';

                $tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id] = $affichage_blog_menu_d_2->blog_messages_id;
            }

            if(empty($tableau_categories[$this->nb_pages]))
            {
                $categories .= $affichage_blog_menu_d_2->blog_categories_nom;
                $tableau_categories[$this->nb_pages] = $categories;
            }
            else
            {
                $categories .= ' '.$affichage_blog_menu_d_2->blog_categories_nom.'';
                $tableau_categories[$this->nb_pages] = $categories;
            }

            if($this->boucle == $nb_total_mess && ($this->nb_pages >= $this->begin && $this->nb_pages <= $this->end))
            {
                $this->retour_d .= $partie1[$this->nb_pages] .= $tableau_categories[$this->nb_pages] .= $partie2[$this->nb_pages]; 
            }

            if($this->nb_pages >= $this->end+1 OR $nb_total_mess == $this->boucle)
            {

                $nb_pages_afficher = ceil($affichage_blog_menu_d_2->nb_ct/$this->nb_afficher);
                for($i=1;$i<=$nb_pages_afficher;$i++)
                {
                    if((($this->page_actuelle-1) != 0) && ($this->page_actuelle != ($i-1)))
                    {
                        $valeur_precedent = $this->page_actuelle - 1;
                        $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->niveau_courant.''.$this->categorieok.''.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';

                    }

                    if($i != $this->page_actuelle)
                    {
                        $this->retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->niveau_courant.''.$this->categorieok.''.$this->page_courante_categorie.'">
                        <input type="submit" value="'.$i.'">
                        </form>';
                    }
                    else
                    {
                        $this->retour2 .= ''.$i.' ';
                    }

                    if($this->page_actuelle != $nb_pages_afficher && ($this->page_actuelle != ($i+1)))
                    {
                        $valeur_suivant = $this->page_actuelle + 1;
                        $this->suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_suivant.','.$this->niveau_courant.''.$this->categorieok.''.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }

                    if($i == $nb_pages_afficher)
                    {
                        $this->retour_d .= '<div id = "numeros_de_page">'.$this->precedent_lien.''.$this->retour2.''.$this->suivant_lien.'</div>';
                    }

                }

            break;
            }

            $this->boucle++;
        }

        return $this->retour_d;
    }

    public function afficherArticlesBlogCommentaires()
    {
        self::valueBegin();
        self::valueEnd();
        self::precedent();
        self::suivant();
        $langue_pays_abrege=self::langueAbrege();
        $affichage_blog_menu=self::setArticlesBlogCommentaires();
        $nb_total_mess = self::blogCount($affichage_blog_menu);

        $commentaires = '';
        
        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $date_creation = new Datetime($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $date_mj = new Datetime($affichage_blog_menu_d->blog_messages_mise_jour);
                $date_mj_ok = ''.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
            }
            else
            {
                $date_mj_ok = '';
            }

            $titre_page = $affichage_blog_menu_d->donnees_structure_titre_page;
            
            $message_page = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->retour_d .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][18])).' : '.$date_creation->format('d-m-Y').'<br/>
                '.$date_mj_ok.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][19])).' :';
                $this->retour_d .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($titre_page).'</h2><div class="texte">'.self::bbcode($message_page).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }

            if((empty($tabli[$affichage_blog_menu_d->blog_messages_commentaires_id]) OR ($nb_total_mess == 1)) && $affichage_blog_menu_d->nb_ct > 1)
            {
                if($this->nb_entree2 >= $this->begin && $this->nb_entree2 <= $this->end)
                {
                    $date_creation_com = new Datetime($affichage_blog_menu_d->blog_messages_commentaires_date);

                    $commentaires .= '<section class = "blog_section_commentaire">'.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][18]).' : '.$date_creation->format('d-m-Y').'<br/>';

                    $affichage_message = self::bbcode($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                    $commentaires .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
                    <p>'.$affichage_message.'</p></section>';
                }

                if($this->nb_entreeok == $this->nb_afficher OR $nb_total_mess == $this->boucle)
                {
                    if($this->nb_entree3 == $this->precedent && $this->precedent != 0)
                    {
                        $this->precedent_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->nb_entree3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';
                    }
                    if($this->nb_entree3 == $this->suivant && $this->suivant != 0)
                    {
                        $this->suivant_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->nb_entree3.','.$affichage_blog_menu_d->blog_messages_id.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }
                    if(($this->nb_entree >= $this->mini && $this->nb_entree <= $this->maxi) OR ($this->boucle == $nb_total_mess) OR ($this->nb_entree == 1))
                    {
                        if($this->page_actuelle != $this->nb_entree3)
                        {
                            $this->retour2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$this->nb_entree3.','.$affichage_blog_menu_d->blog_messages_id.'">
                            <input type="submit" value="'.$this->nb_entree3.' ">
                            </form>';
                        }
                        else
                        {
                            $this->retour2 .= ''.$this->nb_entree3.' ';
                        }
                        $this->nb_entree = 0;
                    }
                    else
                    {
                        if(empty($tab_num[0]))
                        {
                            $this->retour2 .= '... ';
                        }
                        $tab_num[0] = 1;
                    }

                    $this->nb_entreeok = 1;
                    $this->nb_entree3++;
                }
                else
                {
                    $this->nb_entreeok++;
                }
                $this->nb_entree++;
                $tabli[$affichage_blog_menu_d->blog_messages_commentaires_id] = 1;
                $this->nb_entree2++;
            }
            if(($this->boucle == $nb_total_mess && $this->nb_entree3 > 1) && $affichage_blog_menu_d->nb_ct > 1)
            {
                $this->retour_pages = '<div id = "numeros_de_page">'.$this->precedent_lien.''.$this->retour2.''.$this->suivant_lien.'</div>';
            }
            $this->boucle++;
        }

        $this->retour_d .= '';

        return $this->retour_d;
    }

    public function afficherArticlesBlog()
    {
        $langue_pays_abrege=self::langueAbrege();
        $setArticlesBlog=self::setArticlesBlog();
        $nb_total_mess = self::blogCount($setArticlesBlog);

        foreach($setArticlesBlog as $affichage_blog_menu_d)
        {
            $date_creation = new Datetime($affichage_blog_menu_d->blog_messages_creation);

            if(!empty($affichage_blog_menu_d->blog_messages_mise_jour))
            {
                $date_mj = new Datetime($affichage_blog_menu_d->blog_messages_mise_jour);
                $date_mj_ok = ''.self::bbcode($this->traduction_statique_blog[$langue_pays_abrege][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
            }
            else
            {
                $date_mj_ok = '';
            }

            $titre_page = $affichage_blog_menu_d->donnees_structure_titre_page;
            $message_page = $affichage_blog_menu_d->donnees_structure_message;
            if(empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id]))
            {
                $this->retour_d .= '<section class = "blog_section">'.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][18])).' : '.$date_creation->format('d-m-Y').'<br/>
                '.$date_mj_ok.'
                '.self::bbcode(ucfirst($this->traduction_statique_blog[$langue_pays_abrege][19])).' :';
                $this->retour_d .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d->blog_categories_nom).'</div>
                <h2 class = "titre2">'.self::bbcode($titre_page).'</h2><div class="texte">'.self::bbcode($message_page).'</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
        }
        return $this->retour_d;
    }

    public function afficherExtraitArticlesBlogAdmin()
    {
        //$langue_pays_abrege=self::langueAbrege();
        $affichage_blog_menu_ctx=self::setArticlesBlogAdmin();

        $this->retour_d .='<div id = "corps_page_blog"><article>';

        $nb_total_mess = self::blogCount($affichage_blog_menu_ctx);

        foreach($affichage_blog_menu_ctx as $affichage_blog_menu_d_2)
        {
            if(empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id]))
            {
                $this->nb_pages++;

                if(!empty($partie1[$this->nb_pages-1]) && ($this->nb_pages-1 >= $this->debut && $this->nb_pages-1 <= $this->end))
                {
                    $this->retour_d .= $partie1[$this->nb_pages-1] .= $tableau_categories[$this->nb_pages-1] .= $partie2[$this->nb_pages-1];

                    unset($partie1[$this->nb_pages-1]);
                    unset($tableau_categories[$this->nb_pages-1]);
                    unset($partie2[$this->nb_pages-1]);
                }
                $categories = '';

                $partie1[$this->nb_pages] = '<section class = "blog_section"><br/>';

                $partie2[$this->nb_pages] ='<h2 class="blog_h2">'.$affichage_blog_menu_d_2->donnees_structure_titre_page.'</h2>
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

            if(empty($tableau_categories[$this->nb_pages]))
            {
                $categories .= $affichage_blog_menu_d_2->blog_categories_nom;
                $tableau_categories[$this->nb_pages] = $categories;
            }
            else
            {
                $categories .= ' '.$affichage_blog_menu_d_2->blog_categories_nom.'';
                $tableau_categories[$this->nb_pages] = $categories;
            }

            if($this->boucle == $nb_total_mess && ($this->nb_pages >= $this->debut && $this->nb_pages <= $this->end))
            {
                $this->retour_d .= $partie1[$this->nb_pages] .= $tableau_categories[$this->nb_pages] .= $partie2[$this->nb_pages]; 
            }

            if($this->nb_pages >= $this->end+1 OR $nb_total_mess == $this->boucle)
            {

                $nb_pages_afficher = ceil($affichage_blog_menu_d_2->nb_ct/$this->nb_afficher);
                for($i=1;$i<=$nb_pages_afficher;$i++)
                {
                    if((($this->page_actuelle-1) != 0) && ($this->page_actuelle != ($i-1)))
                    {
                        $valeur_precedent = $this->page_actuelle - 1;
                        $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->niveau_courant.''.$categorieok.''.$page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';

                    }

                    if($i != $this->page_actuelle)
                    {
                        $this->retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->niveau_courant.''.$this->categorieok.''.$this->page_courante_categorie.'">
                        <input type="submit" value="'.$i.'">
                        </form>';
                    }
                    else
                    {
                        $this->retour2 .= ''.$i.' ';
                    }

                    if($this->page_actuelle != $nb_pages_afficher && ($this->page_actuelle != ($i+1)))
                    {
                        $valeur_suivant = $this->page_actuelle + 1;
                        $this->suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_suivant.','.$this->niveau_courant.''.$this->categorieok.''.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }

                    if($i == $nb_pages_afficher)
                    {
                        $this->retour_d .= '<div id = "numeros_de_page">'.$this->precedent_lien.''.$this->retour2.''.$this->suivant_lien.'</div>';
                    }

                }

            break;
            }

            $this->boucle++;
        }
        return $this->retour_d;
    }
}