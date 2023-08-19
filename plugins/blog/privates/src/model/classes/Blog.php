<?php
declare(strict_types=1);

namespace Plugins\blog\privates\src\model\classes ;

class Blog extends \Plugins\blog\hybrid\src\model\classes\Blog implements \Plugins\blog\privates\src\model\interfaces\BlogInterface
{
    private $BlogManager;
    private $FormatageTextes;
    private $langueSelectionnee;

    private static $GetLangueSelectionnee;

    private $retour_d = '';
    private int $boucle = 1;
    private $urlTitle;
    private int $precedent;
    private int $suivant;
    private $blogId;
    private $donneesStructureId;
    private $group;
    private $pluginId;
    private $countryLanguageAbbreviated;

    public function setPrecedent($precedent)
    {
        $this->precedent=$precedent;
    }

    public function setSuivant($suivant)
    {
        $this->suivant=$suivant;
    }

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

    public function setRacine($root)
    {
        $this->root=$root;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    //fin setters

    public function getLanguePaysAbrege()
    {
        return $this->countryLanguageAbbreviated;
    }

    public function blog(\Plugins\blog\privates\src\modelManager\interfaces\BlogManagerInterface $BlogManager)
    {
        $this->BlogManager=$BlogManager;
        return $this->BlogManager;
    }

    public function blogAllocation()
    {
        return self::blog(new \Plugins\blog\privates\src\modelManager\classes\BlogManager);
    }

    public function setExtraitArticlesAccueil()
    {
        return self::blogAllocation()->extraitArticlesAccueilManager();
    }

    public function setExtraitArticlesBlog()
    {
        return self::blogAllocation()->extraitArticlesBlogManager($this->categorie,$this->countryLanguageAbbreviated);
    }

    public function setArticlesBlogCommentaires()
    {
        return self::blogAllocation()->parent::articlesBlogCommentairesManager($this->urlTitle,$this->countryLanguageAbbreviated);
    }

    public function setArticlesBlog()
    {
        return self::blogAllocation()->articlesBlogManager();
    }

    public function setArticlesBlogAdmin()
    {
        return self::blogAllocation()->articlesBlogAdminManager($this->countryLanguageAbbreviated);
    }

    public function setGestionArticlesBlogAdmin()
    {
        return self::blogAllocation()->gestionArticlesBlogAdminManager($this->blogId);
    }
    
    public function setGestionArticlesTraductionBlogAdmin()
    {
        return self::blogAllocation()->gestionArticlesTraductionBlogAdminManager($this->blogId);
    }

    public function setFormatageTextes(FormatageTextesInterface $FormatageTextes)
    {
        $this->FormatageTextes=$FormatageTextes;
        return $this->FormatageTextes;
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

    public function afficherExtraitArticlesBlog()
    {
        $begin = self::valueBegin($this->numberShow,$this->currentPage);
        $end = self::valueEnd($this->numberShow,$this->currentPage);

        $affichage_blog_menu_ctx=self::setArticlesBlogAdmin();

        $this->retour_d .='<div id = "corps_page_blog"><article>';

        foreach($affichage_blog_menu_ctx as $affichage_blog_menu_d_2)
        {
            $nb_total_mess = $affichage_blog_menu_d_2->nb_ct;
            if(empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id]))
            {
                $this->numberPages++;

                if(!empty($partie1[$this->numberPages-1]) && ($this->numberPages-1 >= $begin && $this->numberPages-1 <= $end))
                {
                    $this->retour_d .= $partie1[$this->numberPages-1] .= $partie2[$this->numberPages-1];

                    unset($partie1[$this->numberPages-1]);
                    unset($partie2[$this->numberPages-1]);
                }

                $partie1[$this->numberPages] = '<section class = "blog_section"><br/>';
                
                $partie2[$this->numberPages] ='<h2 class="blog_h2">'.$affichage_blog_menu_d_2->blog_messages_page_title.'</h2>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$affichage_blog_menu_d_2->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Modifier l\'article" />
                </form>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_suppression" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_groupe" value="'.$affichage_blog_menu_d_2->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$affichage_blog_menu_d_2->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$affichage_blog_menu_d_2->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$affichage_blog_menu_d_2->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Supprimer l\'article" />
                </form>';
                if($affichage_blog_menu_d_2->donnees_structure_etat == 2)
                {
                $partie2[$this->numberPages].= '<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_desactivation" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_groupe" value="'.$affichage_blog_menu_d_2->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$affichage_blog_menu_d_2->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$affichage_blog_menu_d_2->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$affichage_blog_menu_d_2->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Désactiver l\'article" />
                </form>';
                }
                if($affichage_blog_menu_d_2->donnees_structure_etat == 2 OR $affichage_blog_menu_d_2->donnees_structure_etat == 3)
                {
                $partie2[$this->numberPages].='<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$affichage_blog_menu_d_2->blog_messages_id.'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$affichage_blog_menu_d_2->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Traduire l\'article" />
                </form>
                </section>';
                }
                $tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id] = $affichage_blog_menu_d_2->blog_messages_id;
            }
            if($this->boucle == $nb_total_mess && ($this->numberPages >= $begin && $this->numberPages <= $end))
            {
                $this->retour_d .= $partie1[$this->numberPages] .= $partie2[$this->numberPages]; 
            }
            if($this->numberPages >= $end+1 OR $nb_total_mess == $this->boucle)
            {
            break;
            }

            $this->boucle++;
        }
        if(!empty($affichage_blog_menu_d_2))
        {
            $numberPages_afficher=parent::numberShowPages($affichage_blog_menu_d_2->nb_ct);
            $this->retour_d .= parent::numberPages($numberPages_afficher);
        }

        return $this->retour_d;
    }

    private function gestionArticlesBlogAdmin()
    {
        if(empty($this->post))
        {
            $donnees = self::setGestionArticlesBlogAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->blog_messages_id]))
                {
                    $valeur['fichiers']=$datas->donnees_structure_fichier;
                    $valeur['url']=$datas->donnees_structure_url;
                    $valeur['ancienne_url'] = $datas->donnees_structure_url;
                    $valeur['titre_meta']=$datas->donnees_structure_titre_meta;
                    $valeur['meta_description']=$datas->donnees_structure_description_meta;
                    $valeur['titre_page']=$datas->blog_messages_page_title;
                    $valeur['message']=$datas->blog_messages_message;
                    $valeur['donnees_structure_id']=$datas->donnees_structure_id;
                    $valeur['indexationStatus']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatus']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_home']=$datas->donnees_structure_home;

                    $tableau[$datas->blog_messages_id]=1;
                }
            }
        }
        else
        {
            $valeur = $this->post;
        }
        return $valeur;
    }
    
    private function gestionArticlesBlogAdminTraduction()
    {
        if(empty($this->post))
        {
            $donnees = self::setGestionArticlesTraductionBlogAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->blog_messages_id]))
                {
                    $valeur['filesDb']=$datas->donnees_structure_fichier;
                    $valeur['urlDb']=$datas->donnees_structure_url;
                    $valeur['metaTitleDb']=$datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb']=$datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb']=$datas->blog_messages_page_title;
                    $valeur['messageDb']=$datas->blog_messages_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStatusDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb']=$datas->donnees_structure_home;
                    
                    $tableau[$datas->blog_messages_id]=1;
                }
            }
        }
        else
        {
            $donnees = self::setGestionArticlesBlogAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->blog_messages_id]))
                {
                    $valeur['filesDb']=$datas->donnees_structure_fichier;
                    $valeur['urlDb']=$datas->donnees_structure_url;
                    $valeur['metaTitleDb']=$datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb']=$datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb']=$datas->blog_messages_page_title;
                    $valeur['messageDb']=$datas->blog_messages_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStatusDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb']=$datas->donnees_structure_home;

                    $tableau[$datas->blog_messages_id]=1;
                }
            }
            $valeur['files'] = $_POST['files'];
            $valeur['url'] = $_POST['url'];
            $valeur['metaTitle'] = $_POST['metaTitle'];
            $valeur['metaDescription'] = $_POST['metaDescription'];
            $valeur['pageTitle'] = $_POST['pageTitle'];
            $valeur['message'] = $_POST['message'];
            $valeur['indexationStatus'] = $_POST['indexationStatus'];
            $valeur['publicationStatus'] = $_POST['publicationStatus'];
            $valeur['sous_action'] = $_POST['sous_action'];

        }
        return $valeur;
    }

    private function formulaireBlogAdminSubmitModification($donneesStructureId=null,$ancienneUrl=null,$donneesStructureHome=null)
    {        
        $retour = '<input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->countryLanguageAbbreviated.'" class="valeur_action"/>
        <input type="hidden" name="ancienne_url" value="'.$ancienneUrl.'" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_home" value="'.$donneesStructureHome.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Modifier" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }

    public function formulaireBlogAdminModification($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureId,$BlogMessageId,$donneesStructureEtatIndexation,$ancienneUrl,$blogPublication,$donneesStructureHome)
    {
        $readonly='';
        if($donneesStructureHome==1)
        {
            $readonly='readonly';
        }
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        <p><label for="fichiers">Fichier spécifique à inclure : </label><br/>
                <textarea id="fichiers" name="fichiers" rows="1" cols="30" maxlength="200">'.$fichiersFormulaires.'</textarea></p>
        <p><label for="url">Url : </label><br/>
                <textarea id="url" name="url" rows="4" cols="50" maxlength="250" '.$readonly.'>'.$urlFormulaires.'</textarea></p>
        <p><label for="metaTitle">Méta titre * (recommandation maximum 70 caractères) : </label><br/>
                <textarea id="metaTitle" name="metaTitle" rows="1" cols="50" maxlength="70" required>'.$titreMetaFormulaires.'</textarea></p>
        <p><label for="metaDescription">Meta description * (recommandation entre 70 et 155 caractères) : </label><br/>
                <textarea id="metaDescription" name="metaDescription" rows="4" cols="50" maxlength="300" required>'.$descriptionMetaFormulaires.'</textarea></p>
        <p>Indexation :';

        if($donneesStructureEtatIndexation == 1)
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }
        elseif($donneesStructureEtatIndexation == 2)
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1">
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2" checked>
            <label for="no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }        
        $retour.='<p>Visible :';

        if($blogPublication == 2)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        elseif($blogPublication == 3)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2">
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3" checked>
            <label for="etat_publication_no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        $retour.='</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><label for="titre_page">Titre de la page :</label><br/>
                <textarea id="titre_page" name="titre_page" rows="2" cols="50" maxlength ="100">'.$titrePageFormulaires.'</textarea>
                </p>
        <p><label for="message">Message de la page :</label><br/>
                <textarea id="message" name="message" rows="20" cols="80">'.$messageFormulaires.'</textarea></p></fieldset>';
        $retour .= ''.$donneesStructureId.'';
        $retour .= ''.$BlogMessageId.'';
        $retour .= self::formulaireBlogAdminSubmitModification($donneesStructureId,$ancienneUrl,$donneesStructureHome);
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationModification($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureId=null,$donneesStructureEtatIndexation=null,$blogPublication=null,$donneesStructureHome=null)
    {
        if($this->action == 'gestion_blog_modification')
        {
            $val=self::gestionArticlesBlogAdmin();
            
            $fichiersFormulaires = $val['fichiers'];
            $urlFormulaires = $val['url'];
            $ancienneUrl = $val['ancienne_url'];

            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['titre_page'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];
            $donneesStructureHome = $val['donnees_structure_home'];
            if($this->donneesStructureId == '')
            {
                $donneesStructureId = $val['donnees_structure_id'];
            }
            else
            {
                $donneesStructureId = $this->donneesStructureId;
            }

            $donneesStructureId = '<input type="hidden" name="donnees_structure_id" value="'.$donneesStructureId.'" class="valeur_action"/>';
            $BlogMessageId = '<input type="hidden" name="blog_messages_id" value="'.$this->blogId.'" class="valeur_action"/>';
            
            return self::formulaireBlogAdminModification($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureId,$BlogMessageId,$donneesStructureEtatIndexation,$ancienneUrl,$blogPublication,$donneesStructureHome);
        }
        else
        {
            return self::formulaireBlogAdminModification();
        }
        
    }
    
    private function formulaireBlogAdminSubmitAjout()
    {
        $retour ='<input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->countryLanguageAbbreviated.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Créer" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }
    
    public function formulaireBlogAdminAjout($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureEtatIndexation=null,$blogPublication=null)
    {
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        <p><label for="fichiers">Fichier spécifique à inclure : </label><br/>
                <textarea id="fichiers" name="fichiers" rows="1" cols="30" maxlength="200">'.$fichiersFormulaires.'</textarea></p>
        <p><label for="url">Url : </label><br/>
                <textarea id="url" name="url" rows="4" cols="50" maxlength="250">'.$urlFormulaires.'</textarea></p>
        <p><label for="metaTitle">Méta titre * : </label><br/>
                <textarea id="metaTitle" name="metaTitle" rows="1" cols="50" maxlength="70" required>'.$titreMetaFormulaires.'</textarea></p>
        <p><label for="metaDescription">Meta description * : </label><br/>
                <textarea id="metaDescription" name="metaDescription" rows="4" cols="50" maxlength="300" required>'.$descriptionMetaFormulaires.'</textarea></p>
        <p>Indexation * :</p>
        <p><input type="radio" id="yes" name="indexationStatus" value="1" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="indexationStatus" value="2">
        <label for="no">Non</label></p>
        <p>Visible * :</p>
        <p>
        <input type="radio" id="yes" name="publicationStatus" value="2" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="publicationStatus" value="3">
        <label for="no">Non</label></p>
        </fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><label for="titre_page">Titre de la page * :</label><br/>
                <textarea id="titre_page" name="titre_page" rows="2" cols="50" maxlength ="100">'.$titrePageFormulaires.'</textarea>
                </p>
        <p><label for="message">Message de la page * :</label><br/>
                <textarea id="message" name="message" rows="20" cols="80">'.$messageFormulaires.'</textarea></p></fieldset>';
        $retour .= self::formulaireBlogAdminSubmitAjout();
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationAjout()
    {
        if(!empty($this->sousAction) && $this->sousAction == 'gestion_blog_retour')
        {
            $val=self::gestionArticlesBlogAdmin();
            
            $fichiersFormulaires = $val['fichiers'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['titre_page'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];

            return self::formulaireBlogAdminAjout($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureEtatIndexation,$blogPublication);
        }
        else
        {
            return self::formulaireBlogAdminAjout();
        }
        
    }
    
    private function formulaireBlogAdminSubmitTraduction()
    {
        $retour ='<input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
        <input type="hidden" name="sous_action" value="gestion_blog_traduction3" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->countryLanguageAbbreviated.'" class="valeur_action"/>
        <input type="hidden" name="blog_messages_id" value="'.$this->blogId.'" class="valeur_action"/>
        <input type="hidden" name="group" value="'.$this->group.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Traduire" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }
    
    public function formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb=null,$urlFormulairesDb=null,$titreMetaFormulairesDb=null,$descriptionMetaFormulairesDb=null,$titrePageFormulairesDb=null,$messageFormulairesDb=null,$donneesStructureEtatIndexationDb=null,$blogPublicationDb=null)
    {
        if(empty($fichiersFormulairesDb))
        {
            $fichiersFormulairesDb = 'Aucun';
        }
        $retour = '<fieldset><legend>Meta données</legend>
        <p><span class="formulaire_blog_traduction">Fichier spécifique à inclure</span> : '.$fichiersFormulairesDb.'</p>
        <p><span class="formulaire_blog_traduction">Url</span> : '.$urlFormulairesDb.'</p>
        <p><span class="formulaire_blog_traduction">Méta titre *</span> :<br/>
        '.$titreMetaFormulairesDb.'</p>
        <p><span class="formulaire_blog_traduction">Meta description *</span> :<br/>
        '.$descriptionMetaFormulairesDb.'</p>
        <p><span class="formulaire_blog_traduction">Indexation</span> :';
        if($donneesStructureEtatIndexationDb == 1)
        {
            $retour.='Oui</p>';
        }
        elseif($donneesStructureEtatIndexationDb == 2)
        {
            $retour.='Non</p>';
        }
        $retour.='<p><span class="formulaire_blog_traduction">Visible</span> :';
        if($blogPublicationDb == 2)
        {
            $retour.='Oui</p>';
        }
        elseif($blogPublicationDb == 3)
        {
            $retour.='Non</p>';
        }
        $retour.='</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><span class="formulaire_blog_traduction">Titre de la page</span> :<br/>'.$titrePageFormulairesDb.'</p>
        <p><span class="formulaire_blog_traduction">Message de la page</span> :<br/>'.parent::bbcode($messageFormulairesDb).'</p></fieldset>';
        //$retour .= self::formulaireBlogAdminSubmitTraduction();
        //$retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }
    
    public function formulaireBlogAdminTraduction($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureEtatIndexation=null,$blogPublication=null)
    {
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        <p><label for="fichiers">Fichier spécifique à inclure : </label><br/>
                <textarea id="fichiers" name="files" rows="1" cols="30" maxlength="200">'.$fichiersFormulaires.'</textarea></p>
        <p><label for="url">Url : </label><br/>
                <textarea id="url" name="url" rows="4" cols="50" maxlength="250">'.$urlFormulaires.'</textarea></p>
        <p><label for="metaTitle">Méta titre * : </label><br/>
                <textarea id="metaTitle" name="metaTitle" rows="1" cols="50" maxlength="70" required>'.$titreMetaFormulaires.'</textarea></p>
        <p><label for="metaDescription">Meta description * : </label><br/>
                <textarea id="metaDescription" name="metaDescription" rows="4" cols="50" maxlength="300" required>'.$descriptionMetaFormulaires.'</textarea></p>
        <p>Indexation :';
        if($donneesStructureEtatIndexation == 1)
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }
        elseif($donneesStructureEtatIndexation == 2)
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1">
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2" checked>
            <label for="no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="yes" name="indexationStatus" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationStatus" value="2">
            <label for="no">Non</label>';
        }
        $retour.='<p>Visible : ';

        if($blogPublication == 2)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        elseif($blogPublication == 3)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2">
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3" checked>
            <label for="etat_publication_no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        $retour.='</p></fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><label for="titre_page">Titre de la page :</label><br/>
                <textarea id="titre_page" name="pageTitle" rows="2" cols="50" maxlength ="100">'.$titrePageFormulaires.'</textarea>
                </p>
        <p><label for="message">Message de la page :</label><br/>
                <textarea id="message" name="message" rows="20" cols="80">'.$messageFormulaires.'</textarea></p></fieldset>';
        $retour .= self::formulaireBlogAdminSubmitTraduction();
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationTraduction()
    {
        $val=self::gestionArticlesBlogAdminTraduction();

        $fichiersFormulairesDb = $val['filesDb'];
        $urlFormulairesDb = $val['urlDb'];
        $titreMetaFormulairesDb = $val['metaTitleDb'];
        $descriptionMetaFormulairesDb = $val['metaDescriptionDb'];
        $titrePageFormulairesDb = $val['pageTitleDb'];
        $messageFormulairesDb = $val['messageDb'];
        $donneesStructureEtatIndexationDb = $val['indexationStatusDb'];
        $blogPublicationDb = $val['publicationStatusDb'];

        if(!empty($val['sous_action']) && $val['sous_action'] == 'gestion_blog_traduction2')
        {
            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['metaTitle'];
            $descriptionMetaFormulaires = $val['metaDescription'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];
            $retour = self::formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb,$urlFormulairesDb,$titreMetaFormulairesDb,$descriptionMetaFormulairesDb,$titrePageFormulairesDb,$messageFormulairesDb,$donneesStructureEtatIndexationDb,$blogPublicationDb);
            $retour .= self::formulaireBlogAdminTraduction($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureEtatIndexation,$blogPublication);
            return $retour;
        }
        else
        {
            $retour = self::formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb,$urlFormulairesDb,$titreMetaFormulairesDb,$descriptionMetaFormulairesDb,$titrePageFormulairesDb,$messageFormulairesDb,$donneesStructureEtatIndexationDb,$blogPublicationDb);
            $retour .= self::formulaireBlogAdminTraduction();
            return $retour;
        }
    }
}