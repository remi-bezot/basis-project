<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelSendDatasController\classes;

use \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface;
use Core\model\modelSendDatasController\interfaces\FilterInterface;
use Core\model\modelSendDatasController\classes\Filter;
use Core\model\modelSendDatasController\interfaces\FormatingTextInterface;
use Core\model\modelSendDatasController\classes\FormatingText;
use Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface;
use Core\model\modelSendDatasController\classes\ManagementBbCode;
use Core\model\modelSendDatasController\interfaces\DateClassInterface;
use Core\model\modelSendDatasController\classes\DateClass;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;
use Core\model\modelSendDatasController\interfaces\ArraysInterface;
use Core\model\modelSendDatasController\classes\Arrays;
use Core\model\modelSendDatasController\traits\NumberingManagementTrait;

class Blog implements BlogInterface
{
    use CountryLanguageTrait;
    use NumberingManagementTrait;

    private $FilterInterface;
    private $FormatingText;
    private $ManagementBbCode;
    private $DateClassInterface;
    private $arrays;
    protected static $GetGestionBbCode;
    protected $numberShow = 2;
    protected $currentLevel = 1;
    protected $nextLink = '';
    protected $previousLink = '';
    protected $langageCountryAbbreviated;
    protected $NumberingManagement;
    protected $return = "";
    protected $return2 = '';
    protected $categoryOk = '';
    protected $currentPageCategory = '';
    protected $traductionStatiqueBlog;
    protected $currentPage;
    protected $urlTitle;
    protected $category;
    private $FormatageTextes;
    private $langueSelectionnee;
    private static $GetLangueSelectionnee;
    private $retour_d = '';
    private int $boucle = 1;
    private $blogId;
    private $donneesStructureId;
    private $pluginId;
    private $action;
    private $sousAction;
    private $post;
    private $group;
    private $countryLanguageAbbreviated;
    private $root;
    private $BlogManager;
    private $updateDate_ok;
    private $numberPages = 0;
    private $returnDatas = "";
    private int $numberEntries = 0;
    private int $numberEntries2 = 1;
    private int $numberEntries3 = 1;
    private int $numberEntriesok = 1;
    private int $loop = 1;
    private $returnPages = "";

    public function setCategory($category)
    {
        $this->category = $category;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    //debut setters
    public function setBlogId($blogId)
    {
        $this->blogId = $blogId;
    }

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId = $donneesStructureId;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    public function setAction($action)
    {
        $this->action = $action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction = $sousAction;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setRoot($root)
    {
        $this->root = $root;
    }

    //fin setters

    private function setFilter(FilterInterface $FilterInterface)
    {
        return $this->FilterInterface = $FilterInterface;
    }

    private function filterAssignment()
    {
        return self::setFilter(new Filter);
    }

    protected function mb_substr($string, $start, $lenght, $encode)
    {
        return $this->filterAssignment()->mb_substr($string, $start, $lenght, $encode);
    }

    private function formatingText(FormatingTextInterface $FormatingText)
    {
        return $this->FormatingText = $FormatingText;
    }

    public function formatingTextAssignment()
    {
        return $this->formatingText(new FormatingText);
    }

    protected function ajoutCode($texte)
    {
        return $this->formatingTextAssignment()->traitementAjoutCode($texte);
    }

    public function managementBbCodeInterface(ManagementBbCodeInterface $ManagementBbCode)
    {
        return $this->ManagementBbCode = $ManagementBbCode;
    }

    public function managementBbCodeAssignment()
    {
        if (empty(self::$GetGestionBbCode)) {
            self::$GetGestionBbCode = $this->managementBbCodeInterface(new ManagementBbCode);
        }
        return self::$GetGestionBbCode;
    }

    protected function bbcode($texte)
    {
        return $this->managementBbCodeAssignment()->code($texte);
    }

    private function setDateClass(DateClassInterface $DateClassInterface)
    {
        return $this->DateClassInterface = $DateClassInterface;
    }

    private function getDateClass()
    {
        return self::setDateClass(new DateClass);
    }

    protected function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }

    private function arraysInterface(ArraysInterface $arrays)
    {
        return $this->arrays = $arrays;
    }

    private function arraysAssignment()
    {
        return self::arraysInterface(new Arrays);
    }

    protected function filetotab($array)
    {
        return self::arraysAssignment()->filetotab($array);
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = self::filetotab($traductionStatiqueBlog);
    }

    private function blogManager(\Plugins\blog\model\modelManager\interfaces\BlogManagerInterface $BlogManager)
    {
        return $this->BlogManager = $BlogManager;
    }

    private function blogManagerAllocation()
    {
        return self::blogManager(new \Plugins\blog\model\modelManager\classes\BlogManager);
    }

    private function setExtraitArticlesAccueil()
    {
        $blog = self::blogManagerAllocation();
        return $blog->extraitArticlesAccueilManager();
    }

    private function setExtraitArticlesBlog()
    {
        $blog = self::blogManagerAllocation();
        return $blog->extraitArticlesBlogManager();
    }

    public function blog(\Plugins\blog\model\modelManager\interfaces\BlogManagerInterface $BlogManager)
    {
        return $this->BlogManager = $BlogManager;
    }

    public function blogAllocation()
    {
        return self::blog(new \Plugins\blog\model\modelManager\classes\BlogManager);
    }

    public function setArticlesBlogCommentaires()
    {
        return self::blogAllocation()->parent::articlesBlogCommentairesManager($this->urlTitle, $this->countryLanguageAbbreviated);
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
        return $this->FormatageTextes = $FormatageTextes;
    }

    public function setLangueSelectionnee(\Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface $langueSelectionnee)
    {
        return $this->langueSelectionnee = $langueSelectionnee;
    }

    public function getLangueSelectionnee()
    {
        if (empty(self::$GetLangueSelectionnee)) {
            self::$GetLangueSelectionnee = $this->setLangueSelectionnee(new \Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage);
        }
        return self::$GetLangueSelectionnee;
    }

    public function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
    }

    protected function numberPages($numberPagesShow)
    {
        $previous = self::previous($this->currentPage);
        $next = self::next($this->currentPage);
        $return = '';
        $return2 = '';
        for ($i = 1; $i <= $numberPagesShow; $i++) {
            if ((($this->currentPage - 1) != 0) && ($this->currentPage != ($i - 1))) {
                $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $previous . ',' . $this->currentLevel . '' . $this->categoryOk . '' . $this->currentPageCategory . '">
                ' . self::submitPrevious() . '
                </form>';
            }
            if ($i != $this->currentPage) {
                $return2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $i . ',' . $this->currentLevel . '' . $this->categoryOk . '' . $this->currentPageCategory . '">
                <input type="submit" value="' . $i . '">
                </form>';
            } else {
                $return2 .= '' . $i . ' ';
            }
            if ($this->currentPage != $numberPagesShow && ($this->currentPage != ($i + 1))) {
                $this->nextLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $next . ',' . $this->currentLevel . '' . $this->categoryOk . '' . $this->currentPageCategory . '">
                ' . self::submitNext() . '
                </form>';
            }
            if ($i == $numberPagesShow) {
                $return .= '<div id = "numeros_de_page">' . $this->previousLink . '' . $return2 . '' . $this->nextLink . '</div>';
            }
        }
        return $return;
    }

    public function showHomePagesBlog()
    {
        $affichage_blog_menu = self::setExtraitArticlesAccueil();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $return = '';
        foreach ($affichage_blog_menu as $affichage_blog_menu_d) {
            $creationDate = $this->showDate($affichage_blog_menu_d->blog_messages_creation);
            if (!empty($affichage_blog_menu_d->blog_messages_mise_jour)) {
                $updateDate = self::showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $this->updateDate_ok = '' . self::bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][20]) . ' : ' . $updateDate . '<br>';
            }
            $message_page_formate = $this->ajoutCode($affichage_blog_menu_d->blog_messages_message);
            $return .= '<section class = "blog_section">' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18])) . ' : ' . $creationDate . '<br>
            ' . $this->updateDate_ok . '
            ' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][19])) . ' :';
            $return .= ' <div class="blog_categorie">' . ucfirst($affichage_blog_menu_d->blog_categories_nom) . '</div>
            <h2 class = "blog_h2">' . $this->bbcode('<a href="' . $affichage_blog_menu_d->pays_langues_abrege . '/' . $affichage_blog_menu_d->donnees_structure_url . '">' . $affichage_blog_menu_d->blog_messages_page_title . '</a>') . '</h2><div class="texte">' . self::bbcode($message_page_formate) . '</div></section>';
        }
        return $return;
    }

    public function afficherExtraitArticlesBlog()
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $affichage_blog_menu_ctx = self::setExtraitArticlesBlog();

        $begin = self::valueBegin($this->numberShow, $this->currentPage);
        $end = self::valueEnd($this->numberShow, $this->currentPage);
        foreach ($affichage_blog_menu_ctx as $affichage_blog_menu_d_2) {
            $nb_total_mess = $affichage_blog_menu_d_2->nb_ct;
            if (empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id])) {
                $this->numberPages++;
                if (!empty($partie1[$this->numberPages - 1]) && ($this->numberPages - 1 >= $begin && $this->numberPages - 1 <= $end)) {
                    $this->return .= $partie1[$this->numberPages - 1] .= $tableau_categories[$this->numberPages - 1] .= $partie2[$this->numberPages - 1];
                    unset($partie1[$this->numberPages - 1]);
                    unset($tableau_categories[$this->numberPages - 1]);
                    unset($partie2[$this->numberPages - 1]);
                }
                $category = '';
                if (!empty($affichage_blog_menu_d_2->blog_messages_mise_jour)) {
                    $this->updateDate_ok = '' . $this->bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][20]) . ' : ' . self::showDate($affichage_blog_menu_d_2->blog_messages_creation) . '<br>';
                }
                $partie1[$this->numberPages] = '<section class = "blog_section">' . $this->bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18]) . ' : ' . self::showDate($affichage_blog_menu_d_2->blog_messages_creation) . '<br>
                ' . $this->updateDate_ok . '';
                if (!empty($affichage_blog_menu_d_2->blog_messages_message)) {
                    $affichage_message = $this->bbcode($affichage_blog_menu_d_2->blog_messages_message);
                } else {
                    $affichage_message = '';
                }
                $partie2[$this->numberPages] = '<h2 class="blog_h2"><a href="' . $countryLanguageAbbreviated . '/' . $affichage_blog_menu_d_2->donnees_structure_url . '/">' . $affichage_blog_menu_d_2->blog_messages_page_title . '</a></h2>
                <p>' . self::mb_substr($affichage_message, 0, 300, 'UTF-8') . '</p></section>';
                $tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id] = $affichage_blog_menu_d_2->blog_messages_id;
            }
            if (empty($tableau_categories[$this->numberPages])) {
                $category .= $affichage_blog_menu_d_2->blog_categories_nom;
                $tableau_categories[$this->numberPages] = $category;
            } else {
                $category .= ' ' . $affichage_blog_menu_d_2->blog_categories_nom . '';
                $tableau_categories[$this->numberPages] = $category;
            }
            if ($this->loop == $nb_total_mess && ($this->numberPages >= $begin && $this->numberPages <= $end)) {
                $this->return .= $partie1[$this->numberPages] .= $tableau_categories[$this->numberPages] .= $partie2[$this->numberPages];
            }
            $this->loop++;
        }

        $numberPages_afficher = self::numberShowPages($affichage_blog_menu_d_2->nb_ct);
        $this->return .= $this->numberPages($numberPages_afficher);
        return $this->return;
    }

    public function afficherArticlesBlogCommentaires()
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $begin = self::valueBegin($this->numberShow, $this->currentPage);
        $end = self::valueEnd($this->numberShow, $this->currentPage);
        $previous = self::previous($this->currentPage);
        $next = self::next($this->currentPage);
        $mini = self::mini($this->currentPage);
        $maxi = self::maxi($this->currentPage);
        //$countryLangageAbbreviated=self::langueAbrege();
        $affichage_blog_menu = self::setArticlesBlogCommentaires();
        $commentaires = '';
        foreach ($affichage_blog_menu as $affichage_blog_menu_d) {
            $nb_total_mess = $affichage_blog_menu_d->nb_ct;
            $creationDate = $this->showDate($affichage_blog_menu_d->blog_messages_creation);
            if (!empty($affichage_blog_menu_d->blog_messages_mise_jour)) {
                $updateDate = $this->showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = '' . $this->bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][20]) . ' : ' . $updateDate . '<br>';
            } else {
                $updateDateOk = '';
            }
            $metaDatasTitle = $affichage_blog_menu_d->blog_messages_page_title;
            $metaDatasMessage = $affichage_blog_menu_d->blog_messages_message;
            if (empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id])) {
                $this->returnDatas .= '<section class = "blog_section">' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18])) . ' : ' . $creationDate . '<br>
                ' . $updateDateOk . '
                ' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][19])) . ' :';
                $this->returnDatas .= ' <div class="blog_categorie">' . ucfirst($affichage_blog_menu_d->blog_categories_nom) . '</div>
                <h2 class = "titre2">' . $this->bbcode($metaDatasTitle) . '</h2><div class="texte">' . $this->bbcode($metaDatasMessage) . '</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
            if ((empty($tabli[$affichage_blog_menu_d->blog_messages_commentaires_id]) OR ($nb_total_mess == 1)) && $affichage_blog_menu_d->nb_ct > 1) {
                if ($this->numberEntries2 >= $begin && $this->numberEntries2 <= $end) {
                    //$date_creation_com = new Datetime($affichage_blog_menu_d->blog_messages_commentaires_date);
                    $commentaires .= '<section class = "blog_section_commentaire">' . $this->bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18]) . ' : ' . $creationDate . '<br>';
                    $showMessage = $this->bbcode($affichage_blog_menu_d->blog_messages_commentaires_commentaire);
                    $commentaires .= '<h2 class="blog_h2">' . $affichage_blog_menu_d->blog_messages_commentaires_pseudo . '</a></h2>
                    <p>' . $showMessage . '</p></section>';
                }
                if ($this->numberEntriesok == $this->numberShow OR $nb_total_mess == $this->loop) {
                    if ($this->numberEntries3 == $previous && $previous != 0) {
                        $this->previousLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $this->numberEntries3 . ',' . $affichage_blog_menu_d->blog_messages_id . '">
                        ' . $this->submitPrevious() . '
                        </form>';
                    }
                    if ($this->numberEntries3 == $next && $next != 0) {
                        $this->nextLink = '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $this->numberEntries3 . ',' . $affichage_blog_menu_d->blog_messages_id . '">
                        ' . $this->submitNext() . '
                        </form>';
                    }
                    if (($this->numberEntries >= $mini && $this->numberEntries <= $maxi) OR ($this->loop == $nb_total_mess) OR ($this->numberEntries == 1)) {
                        if ($this->currentPage != $this->numberEntries3) {
                            $this->return2 .= '<form class = "form_numeros_page_commentaire" name = "form_numeros_page" action = "" method = "POST">
                            <input type = "hidden" class = "page_courante_commentaire" name = "page_courante" value = "' . $this->numberEntries3 . ',' . $affichage_blog_menu_d->blog_messages_id . '">
                            <input type="submit" value="' . $this->numberEntries3 . ' ">
                            </form>';
                        } else {
                            $this->return2 .= '' . $this->numberEntries3 . ' ';
                        }
                        $this->numberEntries = 0;
                    } else {
                        if (empty($tab_num[0])) {
                            $this->return2 .= '... ';
                        }
                        $tab_num[0] = 1;
                    }

                    $this->numberEntriesok = 1;
                    $this->numberEntries3++;
                } else {
                    $this->numberEntriesok++;
                }
                $this->numberEntries++;
                $tabli[$affichage_blog_menu_d->blog_messages_commentaires_id] = 1;
                $this->numberEntries2++;
            }
            if (($this->loop == $nb_total_mess && $this->numberEntries3 > 1) && $affichage_blog_menu_d->nb_ct > 1) {
                $this->returnPages = '<div id = "numeros_de_page">' . $this->previousLink . '' . $this->return2 . '' . $this->nextLink . '</div>';
            }
            $this->loop++;
        }
        return $this->returnDatas;
    }

    public function afficherArticlesBlog()
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $setArticlesBlog = self::setArticlesBlog();
        foreach ($setArticlesBlog as $affichage_blog_menu_d) {
            $date_creation = $this->showDate($affichage_blog_menu_d->blog_messages_creation);
            if (!empty($affichage_blog_menu_d->blog_messages_mise_jour)) {
                $updateDate = $this->showDate($affichage_blog_menu_d->blog_messages_mise_jour);
                $updateDateOk = '' . $this->bbcode($this->traductionStatiqueBlog[$countryLanguageAbbreviated][20]) . ' : ' . $updateDate . '<br>';
            } else {
                $updateDateOk = '';
            }
            $titre_page = $affichage_blog_menu_d->blog_messages_page_title;
            $message_page = $affichage_blog_menu_d->blog_messages_message;
            if (empty($tableau_blog[$affichage_blog_menu_d->blog_messages_id])) {
                $this->returnDatas .= '<section class = "blog_section">' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][18])) . ' : ' . $date_creation . '<br>
                ' . $updateDateOk . '
                ' . $this->bbcode(ucfirst($this->traductionStatiqueBlog[$countryLanguageAbbreviated][19])) . ' :';
                $this->returnDatas .= ' <div class="blog_categorie">' . ucfirst($affichage_blog_menu_d->blog_categories_nom) . '</div>
                <h2 class = "titre2">' . $this->bbcode($titre_page) . '</h2><div class="texte">' . $this->bbcode($message_page) . '</div></section>';
                $tableau_blog[$affichage_blog_menu_d->blog_messages_id] = 1;
            }
        }
        return $this->returnDatas;
    }

    private function formBodyPageTitle($titrePageFormulaires)
    {
        $return = '<p><label for="pageTitle">Titre de l\'article (Maximum 100 caractères) * :</label><br>
                <textarea id="titre_page" name="pageTitle" rows="2" cols="50" maxlength ="100">' . $titrePageFormulaires . '</textarea>
                </p>';
        return $return;
    }

    private function formBodyMessage($messageFormulaires)
    {
        $return = '<p><label for="message">Texte de l\'article * :</label><br>
                <textarea id="message" name="message" rows="20" cols="80">' . $messageFormulaires . '</textarea></p>';
        return $return;
    }

    public function afficherExtraitArticlesBlogAdmin()
    {
        $begin = self::valueBegin($this->numberShow, $this->currentPage);
        $end = self::valueEnd($this->numberShow, $this->currentPage);

        $affichage_blog_menu_ctx = self::setArticlesBlogAdmin();

        $this->retour_d .= '<div id = "corps_page_blog"><article>';

        foreach ($affichage_blog_menu_ctx as $affichage_blog_menu_d_2) {
            $nb_total_mess = $affichage_blog_menu_d_2->nb_ct;
            if (empty($tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id])) {
                $this->numberPages++;

                if (!empty($partie1[$this->numberPages - 1]) && ($this->numberPages - 1 >= $begin && $this->numberPages - 1 <= $end)) {
                    $this->retour_d .= $partie1[$this->numberPages - 1] .= $partie2[$this->numberPages - 1];

                    unset($partie1[$this->numberPages - 1]);
                    unset($partie2[$this->numberPages - 1]);
                }

                $partie1[$this->numberPages] = '<section class = "blog_section"><br>';

                $partie2[$this->numberPages] = '<h2 class="blog_h2">' . $affichage_blog_menu_d_2->blog_messages_page_title . '</h2>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="' . $affichage_blog_menu_d_2->blog_messages_id . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $affichage_blog_menu_d_2->pays_langues_abrege . '" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Modifier l\'article" />
                </form>
                <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_suppression" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="' . $affichage_blog_menu_d_2->blog_messages_id . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_groupe" value="' . $affichage_blog_menu_d_2->donnees_structure_groupe . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="' . $affichage_blog_menu_d_2->donnees_structure_langue_pays . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $affichage_blog_menu_d_2->pays_langues_abrege . '" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="' . $affichage_blog_menu_d_2->donnees_structure_url . '" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Supprimer l\'article" />
                </form>';
                if ($affichage_blog_menu_d_2->donnees_structure_etat == 2) {
                    $partie2[$this->numberPages] .= '<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_desactivation" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="' . $affichage_blog_menu_d_2->blog_messages_id . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_groupe" value="' . $affichage_blog_menu_d_2->donnees_structure_groupe . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_id" value="' . $affichage_blog_menu_d_2->donnees_structure_langue_pays . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $affichage_blog_menu_d_2->pays_langues_abrege . '" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_url" value="' . $affichage_blog_menu_d_2->donnees_structure_url . '" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Désactiver l\'article" />
                </form>';
                }
                if ($affichage_blog_menu_d_2->donnees_structure_etat == 2 OR $affichage_blog_menu_d_2->donnees_structure_etat == 3) {
                    $partie2[$this->numberPages] .= '<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="' . $affichage_blog_menu_d_2->blog_messages_id . '" class="valeur_action"/>
                <input type="hidden" name="group" value="' . $affichage_blog_menu_d_2->donnees_structure_groupe . '" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Traduire l\'article" />
                </form>
                </section>';
                }
                $tableau_mess_id[$affichage_blog_menu_d_2->blog_messages_id] = $affichage_blog_menu_d_2->blog_messages_id;
            }
            if ($this->boucle == $nb_total_mess && ($this->numberPages >= $begin && $this->numberPages <= $end)) {
                $this->retour_d .= $partie1[$this->numberPages] .= $partie2[$this->numberPages];
            }
            if ($this->numberPages >= $end + 1 OR $nb_total_mess == $this->boucle) {
                break;
            }

            $this->boucle++;
        }
        if (!empty($affichage_blog_menu_d_2)) {
            $numberPages_afficher = $this->numberShowPages($affichage_blog_menu_d_2->nb_ct);
            $this->retour_d .= $this->numberPages($numberPages_afficher);
        }

        return $this->retour_d;
    }

    private function gestionArticlesBlogAdmin()
    {
        if (empty($this->post)) {
            $donnees = self::setGestionArticlesBlogAdmin();

            foreach ($donnees as $datas) {
                if (empty($tableau[$datas->blog_messages_id])) {
                    $valeur['files'] = $datas->donnees_structure_fichier;
                    $valeur['url'] = $datas->donnees_structure_url;
                    $valeur['ancienne_url'] = $datas->donnees_structure_url;
                    $valeur['titre_meta'] = $datas->donnees_structure_titre_meta;
                    $valeur['meta_description'] = $datas->donnees_structure_description_meta;
                    $valeur['pageTitle'] = $datas->blog_messages_page_title;
                    $valeur['message'] = $datas->blog_messages_message;
                    $valeur['donnees_structure_id'] = $datas->donnees_structure_id;
                    $valeur['indexationStatus'] = $datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatus'] = $datas->donnees_structure_etat;
                    $valeur['donnees_structure_home'] = $datas->donnees_structure_home;

                    $tableau[$datas->blog_messages_id] = 1;
                }
            }
        } else {
            $valeur = $this->post;
        }
        return $valeur;
    }

    private function gestionArticlesBlogAdminTraduction()
    {
        if (empty($this->post)) {
            $donnees = self::setGestionArticlesTraductionBlogAdmin();

            foreach ($donnees as $datas) {
                if (empty($tableau[$datas->blog_messages_id])) {
                    $valeur['filesDb'] = $datas->donnees_structure_fichier;
                    $valeur['urlDb'] = $datas->donnees_structure_url;
                    $valeur['metaTitleDb'] = $datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb'] = $datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb'] = $datas->blog_messages_page_title;
                    $valeur['messageDb'] = $datas->blog_messages_message;
                    $valeur['donnees_structure_idDb'] = $datas->donnees_structure_id;
                    $valeur['indexationStatusDb'] = $datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb'] = $datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb'] = $datas->donnees_structure_home;

                    $tableau[$datas->blog_messages_id] = 1;
                }
            }
        } else {
            $donnees = self::setGestionArticlesBlogAdmin();

            foreach ($donnees as $datas) {
                if (empty($tableau[$datas->blog_messages_id])) {
                    $valeur['filesDb'] = $datas->donnees_structure_fichier;
                    $valeur['urlDb'] = $datas->donnees_structure_url;
                    $valeur['metaTitleDb'] = $datas->donnees_structure_titre_meta;
                    $valeur['metaDescriptionDb'] = $datas->donnees_structure_description_meta;
                    $valeur['pageTitleDb'] = $datas->blog_messages_page_title;
                    $valeur['messageDb'] = $datas->blog_messages_message;
                    $valeur['donnees_structure_idDb'] = $datas->donnees_structure_id;
                    $valeur['indexationStatusDb'] = $datas->donnees_structure_etat_indexation;
                    $valeur['publicationStatusDb'] = $datas->donnees_structure_etat;
                    $valeur['donnees_structure_homeDb'] = $datas->donnees_structure_home;

                    $tableau[$datas->blog_messages_id] = 1;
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

    private function formulaireBlogAdminSubmitModification($donneesStructureId = null, $ancienneUrl = null, $donneesStructureHome = null)
    {
        $retour = '<input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $this->countryLanguageAbbreviated . '" class="valeur_action"/>
        <input type="hidden" name="ancienne_url" value="' . $ancienneUrl . '" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_home" value="' . $donneesStructureHome . '" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Modifier" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }

    public function formulaireBlogAdminModification($fichiersFormulaires, $urlFormulaires, $titreMetaFormulaires, $descriptionMetaFormulaires, $titrePageFormulaires, $messageFormulaires, $donneesStructureId, $BlogMessageId, $donneesStructureEtatIndexation, $ancienneUrl, $publicationStatus, $donneesStructureHome)
    {
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        ' . self::formMetaDatasFiles($fichiersFormulaires) . '
        ' . self::formMetaDatasMetaUrl($urlFormulaires, $donneesStructureHome) . '
        ' . self::formMetaDatasMetaTitle($titreMetaFormulaires) . '
        ' . self::formMetaDatasMetaDescription($descriptionMetaFormulaires) . '
        ' . self::formMetaDatasIndexationStatus($donneesStructureEtatIndexation) . '
        ' . self::formMetaDatasPublicationStatus($publicationStatus) . '';
        $retour .= '</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        ' . self::formBodyPageTitle($titrePageFormulaires) . '
        ' . self::formBodyMessage($messageFormulaires) . '</fieldset>';
        $retour .= '' . $donneesStructureId . '';
        $retour .= '' . $BlogMessageId . '';
        $retour .= self::formulaireBlogAdminSubmitModification($donneesStructureId, $ancienneUrl, $donneesStructureHome);
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationModification($fichiersFormulaires = null, $urlFormulaires = null, $titreMetaFormulaires = null, $descriptionMetaFormulaires = null, $titrePageFormulaires = null, $messageFormulaires = null, $donneesStructureId = null, $donneesStructureEtatIndexation = null, $blogPublication = null, $donneesStructureHome = null)
    {
        if ($this->action == 'gestion_blog_modification') {
            $val = self::gestionArticlesBlogAdmin();

            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $ancienneUrl = $val['ancienne_url'];

            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];
            $donneesStructureHome = $val['donnees_structure_home'];
            if ($this->donneesStructureId == '') {
                $donneesStructureId = $val['donnees_structure_id'];
            } else {
                $donneesStructureId = $this->donneesStructureId;
            }

            $donneesStructureId = '<input type="hidden" name="donnees_structure_id" value="' . $donneesStructureId . '" class="valeur_action"/>';
            $BlogMessageId = '<input type="hidden" name="blog_messages_id" value="' . $this->blogId . '" class="valeur_action"/>';

            return self::formulaireBlogAdminModification($fichiersFormulaires, $urlFormulaires, $titreMetaFormulaires, $descriptionMetaFormulaires, $titrePageFormulaires, $messageFormulaires, $donneesStructureId, $BlogMessageId, $donneesStructureEtatIndexation, $ancienneUrl, $blogPublication, $donneesStructureHome);
        } else {
            return self::formulaireBlogAdminModification();
        }
    }

    private function formulaireBlogAdminSubmitAjout()
    {
        $retour = '<input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $this->countryLanguageAbbreviated . '" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Créer" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }

    public function formulaireBlogAdminAjout($fichiersFormulaires = null, $urlFormulaires = null, $titreMetaFormulaires = null, $descriptionMetaFormulaires = null, $titrePageFormulaires = null, $messageFormulaires = null, $donneesStructureEtatIndexation = null, $publicationStatus = null)
    {
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        ' . self::formMetaDatasFiles($fichiersFormulaires) . '
        ' . self::formMetaDatasMetaUrl($urlFormulaires) . '
        ' . self::formMetaDatasMetaTitle($titreMetaFormulaires) . '
        ' . self::formMetaDatasMetaDescription($descriptionMetaFormulaires) . '
        ' . self::formMetaDatasIndexationStatus($donneesStructureEtatIndexation) . '
        ' . self::formMetaDatasPublicationStatus($publicationStatus) . '';
        $retour .= '</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        ' . self::formBodyPageTitle($titrePageFormulaires) . '
        ' . self::formBodyMessage($messageFormulaires) . '</fieldset>';
        $retour .= self::formulaireBlogAdminSubmitAjout();
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationAjout()
    {
        if (!empty($this->sousAction) && $this->sousAction == 'gestion_blog_retour') {
            $val = self::gestionArticlesBlogAdmin();

            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['titre_meta'];
            $descriptionMetaFormulaires = $val['meta_description'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];

            return self::formulaireBlogAdminAjout($fichiersFormulaires, $urlFormulaires, $titreMetaFormulaires, $descriptionMetaFormulaires, $titrePageFormulaires, $messageFormulaires, $donneesStructureEtatIndexation, $blogPublication);
        } else {
            return self::formulaireBlogAdminAjout();
        }
    }

    private function formulaireBlogAdminSubmitTraduction()
    {
        $retour = '<input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
        <input type="hidden" name="sous_action" value="gestion_blog_traduction3" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $this->pluginId . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $this->countryLanguageAbbreviated . '" class="valeur_action"/>
        <input type="hidden" name="blog_messages_id" value="' . $this->blogId . '" class="valeur_action"/>
        <input type="hidden" name="group" value="' . $this->group . '" class="valeur_action"/>
        <input type="submit" name="gestion_blog_transmission" value="Traduire" />
        <input type="reset" value="Réinitialiser">';
        return $retour;
    }

    public function formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb = null, $urlFormulairesDb = null, $titreMetaFormulairesDb = null, $descriptionMetaFormulairesDb = null, $titrePageFormulairesDb = null, $messageFormulairesDb = null, $donneesStructureEtatIndexationDb = null, $blogPublicationDb = null)
    {
        if (empty($fichiersFormulairesDb)) {
            $fichiersFormulairesDb = 'Aucun';
        }
        $retour = '<fieldset><legend>Meta données</legend>
        <p><span class="formulaire_blog_traduction">Fichier spécifique à inclure</span> : ' . $fichiersFormulairesDb . '</p>
        <p><span class="formulaire_blog_traduction">Url</span> : ' . $urlFormulairesDb . '</p>
        <p><span class="formulaire_blog_traduction">Méta titre *</span> :<br>
        ' . $titreMetaFormulairesDb . '</p>
        <p><span class="formulaire_blog_traduction">Meta description *</span> :<br>
        ' . $descriptionMetaFormulairesDb . '</p>
        <p><span class="formulaire_blog_traduction">Indexation</span> :';
        if ($donneesStructureEtatIndexationDb == 1) {
            $retour .= 'Oui</p>';
        } elseif ($donneesStructureEtatIndexationDb == 2) {
            $retour .= 'Non</p>';
        }
        $retour .= '<p><span class="formulaire_blog_traduction">Visible</span> :';
        if ($blogPublicationDb == 2) {
            $retour .= 'Oui</p>';
        } elseif ($blogPublicationDb == 3) {
            $retour .= 'Non</p>';
        }
        $retour .= '</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        <p><span class="formulaire_blog_traduction">Titre de la page</span> :<br>' . $titrePageFormulairesDb . '</p>
        <p><span class="formulaire_blog_traduction">Message de la page</span> :<br>' . $this->bbcode($messageFormulairesDb) . '</p></fieldset>';
        //$retour .= self::formulaireBlogAdminSubmitTraduction();
        //$retour .= '</form>';
        //$retour .='<div class="affichage_message"></div>';
        return $retour;
    }

    public function formulaireBlogAdminTraduction($fichiersFormulaires = null, $urlFormulaires = null, $titreMetaFormulaires = null, $descriptionMetaFormulaires = null, $titrePageFormulaires = null, $messageFormulaires = null, $donneesStructureEtatIndexation = null, $publicationStatus = null)
    {
        $retour = '<form name="formulaire_gestion_blog" method="post" action="" class="formulaire_gestion_blog" id="formulaire_gestion_blog">';
        $retour .= '<fieldset><legend>Meta données</legend>
        ' . self::formMetaDatasFiles($fichiersFormulaires) . '
        ' . self::formMetaDatasMetaUrl($urlFormulaires) . '
        ' . self::formMetaDatasMetaTitle($titreMetaFormulaires) . '
        ' . self::formMetaDatasMetaDescription($descriptionMetaFormulaires) . '
        ' . self::formMetaDatasIndexationStatus($donneesStructureEtatIndexation) . '
        ' . self::formMetaDatasPublicationStatus($publicationStatus) . '';
        $retour .= '</fieldset>
        <fieldset>
        <legend>Corps de la page</legend>
        ' . self::formBodyPageTitle($titrePageFormulaires) . '
        ' . self::formBodyMessage($messageFormulaires) . '</fieldset>';
        $retour .= self::formulaireBlogAdminSubmitTraduction();
        $retour .= '</form>';
        return $retour;
    }

    public function formulaireBlogAdminAlimentationTraduction()
    {
        $val = self::gestionArticlesBlogAdminTraduction();

        $fichiersFormulairesDb = $val['filesDb'];
        $urlFormulairesDb = $val['urlDb'];
        $titreMetaFormulairesDb = $val['metaTitleDb'];
        $descriptionMetaFormulairesDb = $val['metaDescriptionDb'];
        $titrePageFormulairesDb = $val['pageTitleDb'];
        $messageFormulairesDb = $val['messageDb'];
        $donneesStructureEtatIndexationDb = $val['indexationStatusDb'];
        $blogPublicationDb = $val['publicationStatusDb'];

        if (!empty($val['sous_action']) && $val['sous_action'] == 'gestion_blog_traduction2') {
            $fichiersFormulaires = $val['files'];
            $urlFormulaires = $val['url'];
            $titreMetaFormulaires = $val['metaTitle'];
            $descriptionMetaFormulaires = $val['metaDescription'];
            $titrePageFormulaires = $val['pageTitle'];
            $messageFormulaires = $val['message'];
            $donneesStructureEtatIndexation = $val['indexationStatus'];
            $blogPublication = $val['publicationStatus'];
            $retour = self::formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb, $urlFormulairesDb, $titreMetaFormulairesDb, $descriptionMetaFormulairesDb, $titrePageFormulairesDb, $messageFormulairesDb, $donneesStructureEtatIndexationDb, $blogPublicationDb);
            $retour .= self::formulaireBlogAdminTraduction($fichiersFormulaires, $urlFormulaires, $titreMetaFormulaires, $descriptionMetaFormulaires, $titrePageFormulaires, $messageFormulaires, $donneesStructureEtatIndexation, $blogPublication);
            return $retour;
        } else {
            $retour = self::formulaireBlogAdminTraductionOrigine($fichiersFormulairesDb, $urlFormulairesDb, $titreMetaFormulairesDb, $descriptionMetaFormulairesDb, $titrePageFormulairesDb, $messageFormulairesDb, $donneesStructureEtatIndexationDb, $blogPublicationDb);
            $retour .= self::formulaireBlogAdminTraduction();
            return $retour;
        }
    }
}