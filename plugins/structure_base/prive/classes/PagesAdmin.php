<?php
declare(strict_types=1);

class PagesAdmin
{
    private static $GetGestionBbCode;
    private static $GetLangueSelectionnee;

    private $retour_d = '';
    private $debut;
    private int $boucle = 1;
    private $nb_afficher = 2;
    private $nb_pages;
    private $end;
    private $suivant_lien='';
    private $precedent_lien='';
    private $titre_url;
    private $langue_pays_abrege;
    private int $precedent;
    private int $suivant;
    private $mini;
    private $maxi;
    private $page_actuelle;
    private $retour2='';
    private $page_courante_categorie='';
    private $blogId;
    private $donneesStructureId;
    private $group;


    public function __construct()
    {
    }

    public function setSuivantLien()
    {
        $this->suivant_lien=$suivant_lien;
    }

    public function setPrecedent($precedent)
    {
        $this->precedent=$precedent;
    }

    public function getTitreUrl()
    {
        return $this->titre_url;
    }

    public function setSuivant($suivant)
    {
        $this->suivant=$suivant;
    }

    //debut setters

    public function setTitreUrl($titre_url)
    {
        $this->titre_url=$titre_url;
    }

    public function setLanguePaysAbrege($langue_pays_abrege)
    {
        $this->langue_pays_abrege=$langue_pays_abrege;
    }

    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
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

    public function setRacine($racine)
    {
        $this->racine=$racine;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }

    //fin setters

    public function getLanguePaysAbrege()
    {
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->langue_pays_abrege;
    }

    public function setPagesManager(PagesManagerAdminInterface $pagesManager)
    {
        $this->pagesManager=$pagesManager;
        return $this->pagesManager;
    }

    public function getPagesManager()
    {
        return self::setPagesManager(new PagesManagerAdmin);
    }

    public function setExtraitPagesAccueil()
    {
        return $this->getPagesManager()->extraitPagesAccueilManager();
    }

    public function setExtraitPages()
    {
        return $this->getPagesManager()->extraitPagesManager($this->langue_pays_abrege);
    }

    public function setPages()
    {
        return $this->getPagesManager()->pagesManager();
    }

    public function setPagesAdmin()
    {
        return $this->getPagesManager()->pagesManagerAdmin($this->langue_pays_abrege,$this->pluginId);
    }

    public function setGestionPagesAdmin()
    {
        return $this->getPagesManager()->gestionPagesAdminManager($this->pagesId);
    }
    
    public function setGestionArticlesTraductionBlogAdmin()
    {
        return $this->getPagesManager()->gestionTraductionPagesAdminManager($this->pagesId);
    }

    public function pagesCount($datas)
    {
        return $this->getPagesManager()->pagesCount($datas);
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

    private function bbcode_include($formulaire,$champsReception)
    {
        $langueAbrege=self::langueAbrege();
        return $this->getGestionBbCode()->bbcode_include($langueAbrege,$formulaire,$champsReception,$this->racine);
    }
    
    public function setBegin($debut)
    {
        $this->debut=$debut;
    }

    public function getBegin()
    {
        return $this->debut;
    }

    public function setEnd($end)
    {
        $this->end=$end;
    }

    public function setCategorie($categorie)
    {
        $this->categorie=$categorie;
    }

    public function setPageActuelle($page_actuelle)
    {
        $this->page_actuelle=$page_actuelle;
    }

    public function setTraductionStatiquePages($traduction_statique_pages)
    {
        $this->traduction_statique_pages=$traduction_statique_pages;
    }
    
    private function traductionStatiquePagesLangue()
    {
        $traductionStatique = $this->traduction_statique_pages[$this->langue_pays_abrege];
        $this->traductionStatique = $traductionStatique;
        //$traduction_statique_contact[$_POST['url_c']][17]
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

    public function afficherExtraitPagesAdmin()
    {
        $pagesAdmin=self::setPagesAdmin();
        self::valueBegin();
        self::valueEnd();
        self::traductionStatiquePagesLangue();

        $this->retour_d .='<div id = "corps_page"><article>';

        $nb_total_mess = self::pagesCount($pagesAdmin);

        foreach($pagesAdmin as $pagesAdminDatas)
        {
            //$nbPages = $pagesAdminDatas->ct/$this->nb_afficher;
            
            if(empty($tableau_mess_id[$pagesAdminDatas->pages_id]))
            {
                $this->nb_pages++;

                if(!empty($partie1[$this->nb_pages-1]) && ($this->nb_pages-1 >= $this->begin && $this->nb_pages-1 <= $this->end))
                {
                    $nb_moins1 = $this->nb_pages-1;
                    //echo 'pas vide '.$partie1[$nb_moins1].' * et '.$nb_moins1.' supérieur ou égal '.$this->begin.' * et inférieur ou égal '.$this->end.' --'.$pagesAdminDatas->pages_titre_page.' <br/>';
                    $this->retour_d .= $partie1[$this->nb_pages-1] .= $partie2[$this->nb_pages-1];
                    unset($partie1[$this->nb_pages-1]);
                    unset($partie2[$this->nb_pages-1]);
                }

                $partie1[$this->nb_pages] = '<section class = "pages_section"><br/>';
                
                $partie2[$this->nb_pages] ='<h2 class="pages_h2">'.$pagesAdminDatas->pages_titre_page.'</h2>
                <form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_modification" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesAdminDatas->pages_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$pagesAdminDatas->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="'.$this->traductionStatique[1].'" />
                </form>
                <form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_suppression" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesAdminDatas->pages_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$pagesAdminDatas->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$pagesAdminDatas->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$pagesAdminDatas->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Supprimer la page" />
                </form>';
                if($pagesAdminDatas->donnees_structure_etat == 2)
                {
                $partie2[$this->nb_pages].= '<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_desactivation" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesAdminDatas->pages_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$pagesAdminDatas->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$pagesAdminDatas->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$pagesAdminDatas->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Désactiver la page" />
                </form>';
                }
                if($pagesAdminDatas->donnees_structure_etat == 2 OR $pagesAdminDatas->donnees_structure_etat == 3)
                {
                $partie2[$this->nb_pages].='<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesAdminDatas->pages_id.'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$pagesAdminDatas->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Traduire la page" />
                </form>
                </section>';
                }
                $tableau_mess_id[$pagesAdminDatas->pages_id] = $pagesAdminDatas->pages_id;
            }

            if($this->boucle == $nb_total_mess && ($this->nb_pages >= $this->debut && $this->nb_pages <= $this->end))
            {
                $this->retour_d .= $partie1[$this->nb_pages] .= $partie2[$this->nb_pages]; 
            }

            if($this->nb_pages >= $this->end+1 OR $nb_total_mess == $this->boucle)
            {
                $nb_pages_afficher = ceil($nb_total_mess/$this->nb_afficher);

                for($i=1;$i<=$nb_pages_afficher;$i++)
                {
                    if((($this->page_actuelle-1) != 0) && ($this->page_actuelle != ($i-1)))
                    {
                        $valeur_precedent = $this->page_actuelle - 1;
                        $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';

                    }

                    if($i != $this->page_actuelle)
                    {
                        $this->retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->page_courante_categorie.'">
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
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_suivant.','.$this->page_courante_categorie.'">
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

    private function gestionPagesAdmin()
    {
        if(empty($this->post))
        {
            $donnees = self::setGestionPagesAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->pages_id]))
                {
                    $valeur['fichiers']=$datas->donnees_structure_fichier;
                    $valeur['url']=$datas->donnees_structure_url;
                    $valeur['ancienne_url'] = $datas->donnees_structure_url;
                    $valeur['titre_meta']=$datas->donnees_structure_titre_meta;
                    $valeur['meta_description']=$datas->donnees_structure_description_meta;
                    $valeur['titre_page']=$datas->pages_titre_page;
                    $valeur['message']=$datas->pages_message;
                    $valeur['donnees_structure_id']=$datas->donnees_structure_id;
                    $valeur['etat_indexation']=$datas->donnees_structure_etat_indexation;
                    $valeur['etat_publication']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_home']=$datas->donnees_structure_home;
                
                
                //echo'Titre de la page : <input type="texte" value="'.$datas->blog_messages_titre_page.'"><br/>';
                //echo'Meta description : <textarea row="4" cols="50">'.$datas->blog_messages_description_meta.'</textarea>';
                    $tableau[$datas->pages_id]=1;
                }
            }
        }
        else
        {
            $valeur = $this->post;
        }
        return $valeur;
    }
    
    private function gestionPagesAdminTraduction()
    {
        if(empty($this->post))
        {
            $donnees = self::setGestionArticlesTraductionBlogAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->pages_id]))
                {
                    $valeur['filesDb']=$datas->donnees_structure_fichier;
                    $valeur['urlDb']=$datas->donnees_structure_url;
                    //$valeur['oldUrl'] = $datas->donnees_structure_url;
                    $valeur['metaTitleDb']=$datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb']=$datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb']=$datas->pages_titre_page;
                    $valeur['messageDb']=$datas->pages_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStateDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStateDb']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb']=$datas->donnees_structure_home;
                    
                    $tableau[$datas->pages_id]=1;
                }
            }
        }
        else
        {
            $donnees = self::setGestionArticlesBlogAdmin();

            foreach($donnees as $datas)
            {
                if(empty($tableau[$datas->pages_id]))
                {
                    $valeur['filesDb']=$datas->donnees_structure_fichier;
                    $valeur['urlDb']=$datas->donnees_structure_url;
                    //$valeur['oldUrlDb'] = $datas->donnees_structure_url;
                    $valeur['metaTitleDb']=$datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb']=$datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb']=$datas->pages_titre_page;
                    $valeur['messageDb']=$datas->pages_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStateDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStateDb']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb']=$datas->donnees_structure_home;
                    
                    $tableau[$datas->pages_id]=1;
                }
            }
            
            $valeur['files'] = $_POST['files'];
            $valeur['url'] = $_POST['url'];
            $valeur['metaTitle'] = $_POST['metaTitle'];
            $valeur['metaDescription'] = $_POST['metaDescription'];
            $valeur['pageTitle'] = $_POST['pageTitle'];
            $valeur['message'] = $_POST['message'];
            $valeur['indexationState'] = $_POST['indexationState'];
            $valeur['publicationState'] = $_POST['publicationState'];

            //$valeur = $this->post;

        }
        return $valeur;
    }

    private function formulairePagesAdminSubmitModification($donneesStructureId=null,$ancienneUrl=null,$donneesStructureHome=null)
    {        
        $retour = '<input type="hidden" name="action" value="gestion_pages_modification" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langue_pays_abrege.'" class="valeur_action"/>
        <input type="hidden" name="ancienne_url" value="'.$ancienneUrl.'" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_home" value="'.$donneesStructureHome.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_transmission" value="Modifier" />
        <input type="reset" value="Réinitialiser">';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }

    public function formulairePagesAdminModification($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureId,$id,$donneesStructureEtatIndexation,$ancienneUrl,$statePublication,$donneesStructureHome)
    {
        $readonly='';
        if($donneesStructureHome==1)
        {
            $readonly='readonly';
        }
        $retour = '<form name="formulaire_gestion" method="post" action="" class="formulaire_gestion" id="formulaire_gestion">';
        $retour .= '<fieldset><legend>Meta données</legend>
        <p><label for="fichiers">Fichier spécifique à inclure : </label><br/>
                <textarea id="fichiers" name="fichiers" rows="1" cols="30" maxlength="200">'.$fichiersFormulaires.'</textarea></p>
        <p><label for="url">Url : </label><br/>
                <textarea id="url" name="url" rows="4" cols="50" maxlength="250" '.$readonly.'>'.$urlFormulaires.'</textarea></p>
        <p><label for="metaTitle">Méta titre * (recommandation maximum 70 caractères) : </label><br/>
                <textarea id="metaTitle" name="metaTitle" rows="1" cols="50" maxlength="70" required>'.$titreMetaFormulaires.'</textarea></p>
        <p><label for="metaDescription">Meta description * (recommandation entre 70 et 155 caractères) : </label><br/>
                <textarea id="metaDescription" name="metaDescription" rows="4" cols="50" maxlength="300" required>'.$descriptionMetaFormulaires.'</textarea></p>
        <p>Indexer :</p>
        <p>';

        if($donneesStructureEtatIndexation == 1)
        {
            $retour.='<input type="radio" id="yes" name="etat_indexation" value="1" checked>';
        }
        else
        {
            $retour.='<input type="radio" id="yes" name="etat_indexation" value="1">';
        }
        $retour.='<label for="yes">Oui</label>';
        if($donneesStructureEtatIndexation == 2)
        {
            $retour.='<input type="radio" id="no" name="etat_indexation" value="2" checked>';
        }
        else
        {
            $retour.='<input type="radio" id="no" name="etat_indexation" value="2">';
        }
        $retour.='<label for="no">Non</label></p>';
        
        $retour.='<p>Visible :</p>
        <p>';

        if($statePublication == 2)
        {
            $retour.='<input type="radio" id="yes" name="etat_publication" value="2" checked>';
        }
        else
        {
            $retour.='<input type="radio" id="yes" name="etat_publication" value="2">';
        }
        $retour.='<label for="yes">Oui</label>';
        if($statePublication == 3)
        {
            $retour.='<input type="radio" id="no" name="etat_publication" value="3" checked>';
        }
        else
        {
            $retour.='<input type="radio" id="no" name="etat_publication" value="3">';
        }
        $retour.='<label for="no">Non</label></p>';
        
        $retour.='</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><label for="titre_page">Titre de la page :</label><br/>
                <textarea id="titre_page" name="titre_page" rows="2" cols="50" maxlength ="100">'.$titrePageFormulaires.'</textarea>
                </p>
        <p><label for="message">Message de la page :</label><br/>
                <textarea id="message" name="message" rows="20" cols="80">'.$messageFormulaires.'</textarea></p></fieldset>';
        $retour .= ''.$donneesStructureId.'';
        $retour .= ''.$id.'';
        $retour .= self::formulairePagesAdminSubmitModification($donneesStructureId,$ancienneUrl,$donneesStructureHome);
        $retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }

    public function formulairePagesAdminAlimentationModification($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureId=null,$donneesStructureEtatIndexation=null,$statePublication=null,$donneesStructureHome=null)
    {
        if($this->action == 'gestion_pages_modification')
        {
            $val=self::gestionPagesAdmin();
            
            $fichiersFormulaires = $val['fichiers'];
            $urlFormulaires = $val['url'];
            $ancienneUrl = $val['ancienne_url'];

            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['titre_page'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['etat_indexation'];
            $statePublication = $val['etat_publication'];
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
            $id = '<input type="hidden" name="pages_id" value="'.$this->pagesId.'" class="valeur_action"/>';
            
            return self::formulairePagesAdminModification($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureId,$id,$donneesStructureEtatIndexation,$ancienneUrl,$statePublication,$donneesStructureHome);
        }
        else
        {
            return self::formulairePagesAdminModification();
        }
        
    }
    
    private function formulairePagesAdminSubmitAjout()
    {
        $retour ='<input type="hidden" name="action" value="gestion_pages_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langue_pays_abrege.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_transmission" value="Créer" />
        <input type="reset" value="Réinitialiser">';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }
    
    public function formulairePagesAdminAjout($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureEtatIndexation=null,$blogPublication=null)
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
        <p>Indexation :</p>
        <p><input type="radio" id="yes" name="etat_indexation" value="1" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="etat_indexation" value="2">
        <label for="no">Non</label></p>
        <p>Visible :</p>
        <p>
        <input type="radio" id="yes" name="etat_publication" value="2" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="etat_publication" value="3">
        <label for="no">Non</label></p>
        </fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><label for="titre_page">Titre de la page :</label><br/>
                <textarea id="titre_page" name="titre_page" rows="2" cols="50" maxlength ="100">'.$titrePageFormulaires.'</textarea>
                </p>
        <p><label for="message">Message de la page :</label><br/>
                <textarea id="message" name="message" rows="20" cols="80">'.$messageFormulaires.'</textarea></p></fieldset>';
        $retour .= self::formulairePagesAdminSubmitAjout();
        $retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }

    public function formulairePagesAdminAlimentationAjout()
    {
        if(!empty($this->sousAction) && $this->sousAction == 'gestion_blog_retour')
        {
            $val=self::gestionPagesAdmin();
            
            $fichiersFormulaires = $val['fichiers'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['titre_page'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['etat_indexation'];
            $blogPublication = $val['etat_publication'];

            return self::formulairePagesAdminAjout($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureEtatIndexation,$blogPublication);
        }
        else
        {
            return self::formulairePagesAdminAjout();
        }
        
    }
    
    private function formulairePagesAdminSubmitTraduction()
    {
        $retour ='<input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
        <input type="hidden" name="sous_action" value="gestion_pages_traduction3" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langue_pays_abrege.'" class="valeur_action"/>
        <input type="hidden" name="blog_messages_id" value="'.$this->blogId.'" class="valeur_action"/>
        <input type="hidden" name="group" value="'.$this->group.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_transmission" value="Traduire" />
        <input type="reset" value="Réinitialiser">';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }
    
    public function formulairePagesAdminTraductionOrigine($fichiersFormulairesDb=null,$urlFormulairesDb=null,$titreMetaFormulairesDb=null,$descriptionMetaFormulairesDb=null,$titrePageFormulairesDb=null,$messageFormulairesDb=null,$donneesStructureEtatIndexationDb=null,$blogPublicationDb=null)
    {
        if(empty($fichiersFormulairesDb))
        {
            $fichiersFormulairesDb = 'Aucun';
        }
        //$retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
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
        <p><span class="formulaire_blog_traduction">Message de la page</span> :<br/>'.self::bbcode($messageFormulairesDb).'</p></fieldset>';
        //$retour .= self::formulaireBlogAdminSubmitTraduction();
        //$retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }
    
    public function formulairePagesAdminTraduction($fichiersFormulaires=null,$urlFormulaires=null,$titreMetaFormulaires=null,$descriptionMetaFormulaires=null,$titrePageFormulaires=null,$messageFormulaires=null,$donneesStructureEtatIndexation=null,$blogPublication=null)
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
            $retour.='<input type="radio" id="yes" name="indexationState" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationState" value="2">
            <label for="no">Non</label>';
        }
        elseif($donneesStructureEtatIndexation == 2)
        {
            $retour.='<input type="radio" id="yes" name="indexationState" value="1">
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationState" value="2" checked>
            <label for="no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="yes" name="indexationState" value="1" checked>
            <label for="yes">Oui</label>
            <input type="radio" id="no" name="indexationState" value="2">
            <label for="no">Non</label>';
        }
        $retour.='<p>Visible : ';

        if($blogPublication == 2)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationState" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationState" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        elseif($blogPublication == 3)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationState" value="2">
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationState" value="3" checked>
            <label for="etat_publication_no">Non</label>';
        }
        else
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationState" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationState" value="3">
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
        $retour .= self::formulairePagesAdminSubmitTraduction();
        $retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }

    public function formulairePagesAdminAlimentationTraduction()
    {
        $val=self::gestionPagesAdminTraduction();

        $fichiersFormulairesDb = $val['filesDb'];
        $urlFormulairesDb = $val['urlDb'];
        $titreMetaFormulairesDb = $val['metaTitleDb'];
        $descriptionMetaFormulairesDb = $val['metaDescriptionDb'];
        $titrePageFormulairesDb = $val['pageTitleDb'];
        $messageFormulairesDb = $val['messageDb'];
        $donneesStructureEtatIndexationDb = $val['indexationStateDb'];
        $blogPublicationDb = $val['publicationStateDb'];

        if(!empty($this->sousAction) && $this->sousAction == 'gestion_blog_retour')
        {
            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['metaTitle'];
            $descriptionMetaFormulaires = $val['metaDescription'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['IndexationState'];
            $blogPublication = $val['publicationState'];
            $retour = self::formulairePagesAdminTraductionOrigine($fichiersFormulairesDb,$urlFormulairesDb,$titreMetaFormulairesDb,$descriptionMetaFormulairesDb,$titrePageFormulairesDb,$messageFormulairesDb,$donneesStructureEtatIndexationDb,$blogPublicationDb);
            $retour .= self::formulairePagesAdminTraduction($fichiersFormulaires,$urlFormulaires,$titreMetaFormulaires,$descriptionMetaFormulaires,$titrePageFormulaires,$messageFormulaires,$donneesStructureEtatIndexation,$blogPublication);
            return $retour;
        }
        else
        {
            $retour = self::formulairePagesAdminTraductionOrigine($fichiersFormulairesDb,$urlFormulairesDb,$titreMetaFormulairesDb,$descriptionMetaFormulairesDb,$titrePageFormulairesDb,$messageFormulairesDb,$donneesStructureEtatIndexationDb,$blogPublicationDb);
            $retour .= self::formulairePagesAdminTraduction();
            return $retour;
        }
    }
    
}