<?php
declare(strict_types=1);

namespace Plugins\website\privates\src\model\classes ;

use \Plugins\website\hybrid\src\model\classes\Pages ;
use \Plugins\website\privates\src\modelManager\interfaces\PagesManagerAdminInterface ;
use \Plugins\website\privates\src\modelManager\classes\PagesManagerAdmin ;

class PagesAdmin extends Pages
{
    private $retour_d = '';
    private int $boucle = 1;
    private $suivant_lien='';
    private $precedent_lien='';
    private $retour2='';
    private $page_courante_categorie='';
    private $blogId;
    private $donneesStructureId;
    private $group;

    public function setPagesManagerPrivate(PagesManagerAdminInterface $pagesManager)
    {
        $this->pagesManager=$pagesManager;
        return $this->pagesManager;
    }

    public function getPagesManager()
    {
        return self::setPagesManagerPrivate(new PagesManagerAdmin);
    }

    public function setPagesAdmin()
    {
        return $this->getPagesManager()->pagesManagerAdmin($this->langageCountryAbbreviated,$this->pluginId);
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

    public function setTraductionStatiquePages($traduction_statique_pages)
    {
        $this->traduction_statique_pages=$traduction_statique_pages;
    }

    private function traductionStatiquePagesLangue()
    {
        $traductionStatique = $this->traduction_statique_pages[$this->langageCountryAbbreviated];
        $this->traductionStatique = $traductionStatique;
    }

    public function afficherExtraitPagesAdmin()
    {
        $pagesAdmin=self::setPagesAdmin();

        parent::valueBegin();
        parent::valueEnd();

        self::traductionStatiquePagesLangue();

        $this->retour_d .='<div id = "corps_page"><article>';

        $nb_total_mess = self::pagesCount($pagesAdmin);

        foreach($pagesAdmin as $pagesAdminDatas)
        {
            if(empty($tableau_mess_id[$pagesAdminDatas->pages_id]))
            {
                $this->numberPages++;

                if(!empty($partie1[$this->numberPages-1]) && ($this->numberPages-1 >= $this->begin && $this->numberPages-1 <= $this->end))
                {
                    $nb_moins1 = $this->numberPages-1;
                    //echo 'pas vide '.$partie1[$nb_moins1].' * et '.$nb_moins1.' supérieur ou égal '.$this->begin.' * et inférieur ou égal '.$this->end.' --'.$pagesAdminDatas->donnees_structure_titre_page.' <br/>';
                    $this->retour_d .= $partie1[$this->numberPages-1] .= $partie2[$nb_moins1];
                    unset($partie1[$nb_moins1]);
                    unset($partie2[$nb_moins1]);
                }

                $partie1[$this->numberPages] = '<section class = "pages_section"><br/>';
                
                $partie2[$this->numberPages] ='<h2 class="pages_h2">'.$pagesAdminDatas->donnees_structure_titre_page.'</h2>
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
                <input type="hidden" name="donnees_structure_groupe" value="'.$pagesAdminDatas->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$pagesAdminDatas->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$pagesAdminDatas->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$pagesAdminDatas->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Supprimer la page" />
                </form>';
                if($pagesAdminDatas->donnees_structure_etat == 2)
                {
                $partie2[$this->numberPages].= '<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_desactivation" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesAdminDatas->pages_id.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_groupe" value="'.$pagesAdminDatas->donnees_structure_groupe.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="'.$pagesAdminDatas->donnees_structure_langue_pays.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$pagesAdminDatas->pays_langues_abrege.'" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="'.$pagesAdminDatas->donnees_structure_url.'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Désactiver la page" />
                </form>';
                }
                if($pagesAdminDatas->donnees_structure_etat == 2 OR $pagesAdminDatas->donnees_structure_etat == 3)
                {
                $partie2[$this->numberPages].='<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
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

            if($this->boucle == $nb_total_mess && ($this->numberPages >= $this->debut && $this->numberPages <= $this->end))
            {
                $this->retour_d .= $partie1[$this->numberPages] .= $partie2[$this->numberPages]; 
            }

            if($this->numberPages >= $this->end+1 OR $nb_total_mess == $this->boucle)
            {
                $numberPagesShow = ceil($nb_total_mess/$this->numberShow);

                for($i=1;$i<=$numberPagesShow;$i++)
                {
                    if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                    {
                        $valeur_precedent = $this->currentPage - 1;
                        $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Précédent').'">
                        </form>';

                    }

                    if($i != $this->currentPage)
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

                    if($this->currentPage != $numberPagesShow && ($this->currentPage != ($i+1)))
                    {
                        $valeur_suivant = $this->currentPage + 1;
                        $this->suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_suivant.','.$this->page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst('Suivant').'">
                        </form>';
                    }
                    if($i == $numberPagesShow)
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
                    $valeur['titre_page']=$datas->donnees_structure_titre_page;
                    $valeur['message']=$datas->donnees_structure_message;
                    $valeur['donnees_structure_id']=$datas->donnees_structure_id;
                    $valeur['indexationStatus']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatus']=$datas->donnees_structure_etat;
                    $valeur['donnees_structure_home']=$datas->donnees_structure_home;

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
                    $valeur['pageTitleDb']=$datas->donnees_structure_titre_page;
                    $valeur['messageDb']=$datas->donnees_structure_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStatusDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb']=$datas->donnees_structure_etat;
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
                    $valeur['pageTitleDb']=$datas->donnees_structure_titre_page;
                    $valeur['messageDb']=$datas->donnees_structure_message;
                    $valeur['donnees_structure_idDb']=$datas->donnees_structure_id;
                    $valeur['indexationStatusDb']=$datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb']=$datas->donnees_structure_etat;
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
            $valeur['indexationStatus'] = $_POST['indexationState'];
            $valeur['publicationStatus'] = $_POST['publicationState'];
            $valeur['sous_action'] = $_POST['sous_action'];

            //$valeur = $this->post;

        }
        return $valeur;
    }

    private function formulairePagesAdminSubmitModification($donneesStructureId=null,$ancienneUrl=null,$donneesStructureHome=null)
    {        
        $retour = '<input type="hidden" name="action" value="gestion_pages_modification" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$this->pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langageCountryAbbreviated.'" class="valeur_action"/>
        <input type="hidden" name="ancienne_url" value="'.$ancienneUrl.'" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_home" value="'.$donneesStructureHome.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_transmission" value="Modifier" />
        <input type="reset" value="Réinitialiser">';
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

        if($statePublication == 2)
        {
            $retour.='<input type="radio" id="etat_publication_yes" name="publicationStatus" value="2" checked>
            <label for="etat_publication_yes">Oui</label>
            <input type="radio" id="etat_publication_no" name="publicationStatus" value="3">
            <label for="etat_publication_no">Non</label>';
        }
        
        elseif($statePublication == 3)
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
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $statePublication = $val['publicationStatus'];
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
            $id = '<input type="hidden" name="pagesId" value="'.$this->pagesId.'" class="valeur_action"/>';
            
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
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langageCountryAbbreviated.'" class="valeur_action"/>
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
        <p><input type="radio" id="yes" name="indexationStatus" value="1" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="indexationStatus" value="2">
        <label for="no">Non</label></p>
        <p>Visible :</p>
        <p>
        <input type="radio" id="yes" name="publicationStatus" value="2" checked>
        <label for="yes">Oui</label>
        <input type="radio" id="no" name="publicationStatus" value="3">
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
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];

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
        <input type="hidden" name="langue_pays_abrege" value="'.$this->langageCountryAbbreviated.'" class="valeur_action"/>
        <input type="hidden" name="pagesId" value="'.$this->pagesId.'" class="valeur_action"/>
        <input type="hidden" name="group" value="'.$this->group.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_transmission" value="Traduire" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }
    
    public function formulairePagesAdminTraductionOrigine($fichiersFormulairesDb=null,$urlFormulairesDb=null,$titreMetaFormulairesDb=null,$descriptionMetaFormulairesDb=null,$titrePageFormulairesDb=null,$messageFormulairesDb=null,$donneesStructureEtatIndexationDb=null,$blogPublicationDb=null)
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
        <p><span class="formulaire_blog_traduction">Message de la page</span> :<br/>'.self::bbcode($messageFormulairesDb).'</p></fieldset>';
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
        $retour .= self::formulairePagesAdminSubmitTraduction();
        $retour .= '</form>';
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
        $donneesStructureEtatIndexationDb = $val['indexationStatusDb'];
        $blogPublicationDb = $val['publicationStatusDb'];

        if(!empty($this->sousAction) && $this->sousAction == 'gestion_blog_retour')
        {
            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['metaTitle'];
            $descriptionMetaFormulaires = $val['metaDescription'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['IndexationStatus'];
            $blogPublication = $val['publicationStatus'];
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