<?php
declare(strict_types=1);

namespace Plugins\blog\publics\src\model\classes ;

use \Plugins\blog\publics\src\modelManager\interfaces\CommentairesManagerInterface ;
use \Plugins\blog\publics\src\modelManager\classes\CommentairesManager ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;

class Commentaires
{
    private int $boucle = 1;
    private $precedent_lien = '';
    private $suivant_lien = '';
    private int $nb_afficher_commentaires = 2;
    private $retour_encode='';
    private string $username = '';
    private string $comment = '';
    private string $paysLanguesAbrege;
    private $adress1 = '';
    private $adress2 = '';
    private $adress3 = '';
    protected $traductionStatiqueBlog;
    private $action;
    private string $titreUrl;
    private $currentPage;
    private $numberShow = 2;

    private static $GetGestionBbCode;

    public function __construct()
    {
    }

    public function setCommentairesManager(CommentairesManagerInterface $commentairesManager)
    {
        $this->commentairesManager=$commentairesManager;
        return $this->commentairesManager;
    }

    public function getCommentairesManager()
    {
        return self::setCommentairesManager(new CommentairesManager);
    }

    private function setAffichageCommentairesManager($debut)
    {
        return $this->getCommentairesManager()->affichageCommentairesManager($this->paysLanguesAbrege,$this->url,$debut,$this->nb_afficher_commentaires);
    }

    private function setInsertCommentsManager()
    {
        return $this->getCommentairesManager()->insertCommentsManager($this->username,$this->comment,$this->adress1,$this->adress2,$this->adress3,$this->paysLanguesAbrege,$this->titreUrl);
    }

    public function count($datas)
    {
        return $this->getCommentairesManager()->count($datas);
    }

    public function setUrl($url)
    {
        $this->url=$url;
    }
    public function setTitreUrl($titreUrl)
    {
        $this->titreUrl=$titreUrl;
    }

    public function setPaysLanguesAbrege($paysLanguesAbrege)
    {
        $this->paysLanguesAbrege=$paysLanguesAbrege;
    }

    public function setPageActuelle($currentPage)
    {
        $this->currentPage=$currentPage;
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

    public function code_apercu($texte)
    {
        return $this->getGestionBbCode()->code_apercu($texte);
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

    public function affichageCommentaires()
    {
        $begin=self::valueBegin();
        $valeur_precedent = self::previous();
        $valeur_suivant = self::next();

        $affichageCommentaire = self::setAffichageCommentairesManager($begin);
        $nb_total_mess = self::count($affichageCommentaire);
        $return2 = '';
        
        foreach($affichageCommentaire as $affichage_blog_menu_d)
        {
            $date_creation_com = self::showDate($affichage_blog_menu_d->blog_messages_commentaires_date);

            $this->retour_encode .= '<section class = "blog_section_commentaire">'.self::bbcode($this->traductionStatiqueBlog[$this->paysLanguesAbrege][18]).' : '.$date_creation_com.'<br/>';

            $affichage_message = self::code_apercu($affichage_blog_menu_d->blog_messages_commentaires_commentaire);

            $this->retour_encode .='<h2 class="blog_h2">'.$affichage_blog_menu_d->blog_messages_commentaires_pseudo.'</a></h2>
            <p>'.$affichage_message.'</p></section>';

            if($this->boucle == $nb_total_mess)
            {
                $nb_pages_afficher = ceil($affichage_blog_menu_d->nb_ct/$this->nb_afficher_commentaires);

                for($i=1;$i<=$nb_pages_afficher;$i++)
                {
                    if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
                    {
                        $this->precedent_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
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
                        $this->suivant_lien = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "'.$valeur_suivant.','.$this->url.'">
                        '.self::submitNext().'
                        </form>';
                    }
                    if($i == $nb_pages_afficher)
                    {
                        $this->retour_encode .= '<div id = "numeros_de_page">'.$this->precedent_lien.''.$return2.''.$this->suivant_lien.'</div>';
                    }
                }
            }
            $this->boucle++;
        }

        return $this->retour_encode;
    }

    public function insertComments()
    {
        $nb_errors = self::setInsertCommentsManager();

        if($nb_errors == 0)
        {
            $return = '<p>'.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][23].'</p>';
        }
        else
        {
            $return = '<p>'.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][24].'</p>';
        }
        return $return;
    }

    public function affichageFormulaire()
    {
        $return = '<form id = "formulaire" class="formulaire_commentaires" method="post" action="" name="formulaire_ajout_commentaire">
        <fieldset><legend>Formulaire</legend>
        <label for="pseudo">Pseudo</label><input type="text" size = "50" maxlenght="100" id="pseudo" name="pseudo" value="'.$this->username.'">'.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][10].'<br/>
        <label for="commentaire">Votre commentaire</label><textarea cols="50" rows="10" id="commentaire" maxlenght="300" name="commentaire">'.$this->comment.'</textarea> (Max 300 caractères)<br/>
        <p id = "adresse1"><label for="adresse1_lab">Adresse 1 *</label><input type="text" id="adresse1_lab" name="adresse1" maxlength="50" value="Adresse" tabindex="7"> ('.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][10].')</p>
        <p id = "adresse2"><label for="adresse2_lab">Adresse 2 *</label><input type="text" id="adresse2_lab" name="adresse2" maxlength="50" value="'.$this->adress2.'" tabindex="8"> ('.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][10].')</p>
        <p id = "adresse3"><label for="adresse3_lab">Adresse 3 *</label><input type="text" id="adresse3_lab" name="adresse3" maxlength="50" value="'.$this->adress3.'" tabindex="9"> ('.$this->traductionStatiqueBlog[$this->paysLanguesAbrege][10].')</p>
        </fieldset>
        <input class = "ajout_commentaire" type="hidden" name="action" value="ajout_commentaire" />
        <p id = "envoiok"><input type="hidden" id="envoiok_lab" name="envoiok" value="envoiok"/></p>
        <input id = "bouton" class = "soumission_formulaire_commentaire" type="submit" name="gestion_pages_ajout" value="Envoyer" />
        </form>';

        return $return;
    }

    public function traitementFormulaire()
    {
        
        $return = '';

        if(!empty($this->action))
        {
            $nb_errors = self::setInsertCommentsManager();
            $return .= self::insertComments();
            if($nb_errors > 0)
            {
                $return .= self::affichageFormulaire();
            }
        }
        elseif(empty($this->action))
        {
            $return .= self::affichageFormulaire();
        }
        return $return;
    }
}