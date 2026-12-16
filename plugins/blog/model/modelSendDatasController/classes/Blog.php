<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelSendDatasController\classes;

use \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface;
use Core\model\modelSendDatasController\interfaces\FormatingTextInterface;
use Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface;
use Core\model\modelSendDatasController\interfaces\DateClassInterface;
use Core\model\modelSendDatasController\traits\NumberingManagementTrait;

class Blog implements BlogInterface
{
    use NumberingManagementTrait;

    private $FormatingTextInterface;
    private $ManagementBbCodeInterface;
    private $DateClassInterface;
    private $Filter;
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
    protected $currentPage = 1;
    protected $urlTitle;
    protected $category;
    private $BlogManager;

    public function __construct(
            \Plugins\blog\model\modelManager\interfaces\BlogManagerInterface $BlogManager,
            ManagementBbCodeInterface $ManagementBbCodeInterface,
            FormatingTextInterface $FormatingTextInterface,
            \Core\model\modelSendDatasController\interfaces\FilterInterface $Filter,
            DateClassInterface $DateClassInterface
    )
    {
        $this->BlogManager = $BlogManager;
        $this->ManagementBbCodeInterface = $ManagementBbCodeInterface;
        $this->FormatingTextInterface = $FormatingTextInterface;
        $this->Filter = $Filter;
        $this->DateClassInterface = $DateClassInterface;
    }

    public function setArticlesBlogCommentaires()
    {
        return $this->BlogManager->articlesBlogCommentairesManager($this->urlTitle, $this->countryLanguageAbbreviated);
    }

    public function setArticlesBlog()
    {
        return $this->BlogManager->articlesBlogManager();
    }

    protected function numberingPages($numberPagesShow)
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

    public function isIterable($data)
    {
        if (is_iterable($data)) {
            return true;
        } else {
            return false;
        }
    }

    public function putUcfirst($value)
    {
        if (is_string($value)) {
            return ucfirst($value);
        }
        return "";
    }

    private function createCategoryForm(string $rootForm, string $submitName, int $categoryId): string
    {
        return '<form name = "formCategories" method = "POST" action = "' . $rootForm . '"><input type = "submit" value = "' . $submitName . '"><input type = "hidden" name = "categoryId" value = "' . $categoryId . '"></form> ';
    }

    private function message(string $message, $number = null): string
    {
        if ($number !== null) {
            return $this->Filter->mb_substr($this->ManagementBbCodeInterface->code($this->FormatingTextInterface->traitementAjoutCode($message)), 0, 300, 'UTF-8');
        }
        return $this->ManagementBbCodeInterface->code($this->FormatingTextInterface->traitementAjoutCode($message));
    }

    private function translationCreation(array $translationStaticBlog, string $countryLanguage): string
    {
        return $this->ManagementBbCodeInterface->code(ucfirst($translationStaticBlog[$countryLanguage][18]));
    }

    private function translationCategory(array $translationStaticBlog, string $countryLanguage): string
    {
        return $this->ManagementBbCodeInterface->code(ucfirst($translationStaticBlog[$countryLanguage][19]));
    }

    private function translationUpdate(array $translationStaticBlog, string $countryLanguage): string
    {
        return $this->ManagementBbCodeInterface->code($translationStaticBlog[$countryLanguage][20]);
    }

    private function linkUrl(string $countryLanguage, string $structuralDatas): string
    {
        return '' . $countryLanguage . '/' . $structuralDatas . '/';
    }

    /* HomePageController index*/
    public function showHomePagesBlog($countryLanguage, $translationStaticBlog, $rootForm): array
    {
        
        $blogManagerDatas = $this->BlogManager->extraitArticlesAccueilManager($countryLanguage);
        
        $number = 1;
        if ($this->isIterable($blogManagerDatas)) {
            foreach ($blogManagerDatas as $datas) {
                $arrayBlogMessageIdWithBlogCategoriesId[$datas->blog_messages_id][$datas->blog_categories_id] = ucfirst($datas->blog_categories_nom);
                if (empty($arrayBlogId[$datas->blog_messages_id])) {
                    $array[] = [
                        'creation_date' => $this->DateClassInterface->showDate($datas->blog_messages_creation),
                        'update_date' => $this->DateClassInterface->showDate($datas->blog_messages_mise_jour),
                        'country_language' => $datas->pays_langues_abrege,
                        'slug' => $datas->donnees_structure_url,
                        'title' => ucfirst($datas->blog_messages_page_title),
                        'message' => $this->message($datas->blog_messages_message, 1),
                        'translation_creation' => $this->translationCreation($translationStaticBlog, $countryLanguage),
                        'translation_category' => $this->translationCategory($translationStaticBlog, $countryLanguage),
                        'translation_update' => $this->translationUpdate($translationStaticBlog, $countryLanguage),
                        'blogMessagesId' => $datas->blog_messages_id,
                        'donnees_structure_url' => $datas->donnees_structure_url,
                        'blog_messages_page_title' => $datas->blog_messages_page_title,
                        'link' => $this->linkUrl($countryLanguage, $datas->donnees_structure_url)
                    ];
                    $arrayBlogId[$datas->blog_messages_id] = $datas->blog_messages_id;
                    $number++;
                }
            }
            unset($arrayBlogId);
            unset($datas);
            unset($blogManagerDatas);
            unset($number);
            unset($countryLanguage);
            $arrayBlogCategoriesLinkConcat = "";
            $countCateg = 1;
            foreach ($arrayBlogMessageIdWithBlogCategoriesId as $blogId => $categoryIdName) {
                $arrayBlogCategoriesIdCount[$blogId] = count($categoryIdName);
                $arrayBlogCategoriesFormate[$blogId] = implode(" ", $categoryIdName);
                $arrayBlogCategoriesId[$blogId] = implode(",", array_keys($categoryIdName));
                foreach ($categoryIdName as $keyCategory => $data2) {
                    //$arrayBlogCategoriesLinkConcat .= '<form name = "formCategories" method = "POST" action = "' . $rootForm . '"><input type = "submit" value = "' . $data2 . '"><input type = "hidden" name = "categoryId" value = "' . $keyCategory . '"></form> ';
                    $arrayBlogCategoriesLinkConcat .= $this->createCategoryForm($rootForm, $data2, $keyCategory);
                    $arrayBlogCategoriesLink[$blogId] = $arrayBlogCategoriesLinkConcat;
                    if ($arrayBlogCategoriesIdCount[$blogId] === $countCateg) {
                        $arrayBlogCategoriesLinkConcat = "";
                        $countCateg = 1;
                    }
                    $countCateg++;
                }
            }
            unset($keyCategory);
            unset($data2);
            unset($rootForm);
            unset($arrayBlogMessageIdWithBlogCategoriesId);
            unset($countCateg);
            unset($arrayBlogCategoriesLinkConcat);
            unset($categoryIdName);
            unset($blogId);
            foreach ($array as $key2 => $val) {
                $array2[$key2] = [
                    'blogIdCount' => $arrayBlogCategoriesIdCount[$val['blogMessagesId']],
                    'category_id' => $arrayBlogCategoriesId[$val['blogMessagesId']],
                    'category_name' => $arrayBlogCategoriesFormate[$val['blogMessagesId']],
                    'linkCategory' => $arrayBlogCategoriesLink[$val['blogMessagesId']],
                ];
                $newArray[] = array_merge($array[$key2], $array2[$key2]);
            }
            return $newArray;
        }
        return [];
    }
    
    /*BlogController showPage*/
    public function showPagesBlog($countryLanguage, $translationStaticBlog, $rootForm,$urlTitle): array
    {
        $blogManagerDatas = $this->BlogManager->articlesBlogCommentairesManager($countryLanguage,$urlTitle);
        
        $number = 1;
        if ($this->isIterable($blogManagerDatas)) {
            foreach ($blogManagerDatas as $datas) {
                $arrayBlogMessageIdWithBlogCategoriesId[$datas->blog_messages_id][$datas->blog_categories_id] = ucfirst($datas->blog_categories_nom);
                if (empty($arrayBlogId[$datas->blog_messages_id])) {
                    $array[] = [
                        'creation_date' => $this->DateClassInterface->showDate($datas->blog_messages_creation),
                        'update_date' => $this->DateClassInterface->showDate($datas->blog_messages_mise_jour),
                        'country_language' => $datas->pays_langues_abrege,
                        'slug' => $datas->donnees_structure_url,
                        'title' => ucfirst($datas->blog_messages_page_title),
                        'message' => $this->message($datas->blog_messages_message, 1),
                        'translation_creation' => $this->translationCreation($translationStaticBlog, $countryLanguage),
                        'translation_category' => $this->translationCategory($translationStaticBlog, $countryLanguage),
                        'translation_update' => $this->translationUpdate($translationStaticBlog, $countryLanguage),
                        'blogMessagesId' => $datas->blog_messages_id,
                        'donnees_structure_url' => $datas->donnees_structure_url,
                        'blog_messages_page_title' => $datas->blog_messages_page_title,
                        'link' => $this->linkUrl($countryLanguage, $datas->donnees_structure_url)
                    ];
                    $arrayBlogId[$datas->blog_messages_id] = $datas->blog_messages_id;
                    $number++;
                }
            }
            unset($arrayBlogId);
            unset($datas);
            unset($blogManagerDatas);
            unset($number);
            unset($countryLanguage);
            $arrayBlogCategoriesLinkConcat = "";
            $countCateg = 1;
            foreach ($arrayBlogMessageIdWithBlogCategoriesId as $blogId => $categoryIdName) {
                $arrayBlogCategoriesIdCount[$blogId] = count($categoryIdName);
                $arrayBlogCategoriesFormate[$blogId] = implode(" ", $categoryIdName);
                $arrayBlogCategoriesId[$blogId] = implode(",", array_keys($categoryIdName));
                foreach ($categoryIdName as $keyCategory => $data2) {
                    //$arrayBlogCategoriesLinkConcat .= '<form name = "formCategories" method = "POST" action = "' . $rootForm . '"><input type = "submit" value = "' . $data2 . '"><input type = "hidden" name = "categoryId" value = "' . $keyCategory . '"></form> ';
                    $arrayBlogCategoriesLinkConcat .= $this->createCategoryForm($rootForm, $data2, $keyCategory);
                    $arrayBlogCategoriesLink[$blogId] = $arrayBlogCategoriesLinkConcat;
                    if ($arrayBlogCategoriesIdCount[$blogId] === $countCateg) {
                        $arrayBlogCategoriesLinkConcat = "";
                        $countCateg = 1;
                    }
                    $countCateg++;
                }
            }
            unset($keyCategory);
            unset($data2);
            unset($rootForm);
            unset($arrayBlogMessageIdWithBlogCategoriesId);
            unset($countCateg);
            unset($arrayBlogCategoriesLinkConcat);
            unset($categoryIdName);
            unset($blogId);
            foreach ($array as $key2 => $val) {
                $array2[$key2] = [
                    'blogIdCount' => $arrayBlogCategoriesIdCount[$val['blogMessagesId']],
                    'category_id' => $arrayBlogCategoriesId[$val['blogMessagesId']],
                    'category_name' => $arrayBlogCategoriesFormate[$val['blogMessagesId']],
                    'linkCategory' => $arrayBlogCategoriesLink[$val['blogMessagesId']],
                ];
                $newArray[] = array_merge($array[$key2], $array2[$key2]);
            }
            return $newArray;
        }
        return [];
    }
    
    /* BlogController index*/
    public function showHomeBlog($countryLanguage, $translationStaticBlog, $rootForm, $categoryId = null): array
    {
        if ($categoryId !== null) {
            $blogManagerDatas = $this->BlogManager->homeCategoryManager($countryLanguage, $categoryId);
        } else {
            $blogManagerDatas = $this->BlogManager->homeManager($countryLanguage);
        }
        if ($this->isIterable($blogManagerDatas)) {
            $begin = $this->valueBegin($this->numberShow, $this->currentPage);
            $end = $this->valueEnd($this->numberShow, $this->currentPage);
            $number = 1;
            foreach ($blogManagerDatas as $datas) {
                $arrayBlogMessageIdWithBlogCategoriesId[$datas->blog_messages_id][$datas->blog_categories_id] = $this->putUcfirst($datas->blog_categories_nom);
                if (empty($arrayBlogId[$datas->blog_messages_id])) {
                    if ($number >= $begin && $number <= $end) {
                        $numberPagesShow = $this->numberShowPages($datas->nb_ct, $this->numberShow);
                        $array[] = [
                            'creation_date' => $this->DateClassInterface->showDate($datas->blog_messages_creation),
                            'update_date' => $this->DateClassInterface->showDate($datas->blog_messages_mise_jour),
                            'country_language' => $datas->pays_langues_abrege,
                            'slug' => $datas->donnees_structure_url,
                            'title' => $this->putUcfirst($datas->blog_messages_page_title),
                            'message' => $this->message($datas->blog_messages_message, 1),
                            'translation_creation' => $this->translationCreation($translationStaticBlog, $countryLanguage),
                            'translation_category' => $this->translationCategory($translationStaticBlog, $countryLanguage),
                            'translation_update' => $this->translationUpdate($translationStaticBlog, $countryLanguage),
                            'blogMessagesId' => $datas->blog_messages_id,
                            'donnees_structure_url' => $datas->donnees_structure_url,
                            'blog_messages_page_title' => $datas->blog_messages_page_title,
                            'numberingPages' => $this->numberingPages($numberPagesShow),
                            'link' => $this->linkUrl($countryLanguage, $datas->donnees_structure_url)
                        ];
                    }
                    $arrayBlogId[$datas->blog_messages_id] = $datas->blog_messages_id;
                    $number++;
                }
            }
            unset($translationStaticBlog);
            unset($countryLanguage);
            unset($arrayBlogId);
            $arrayBlogCategoriesLinkConcat = "";
            $countCateg = 1;
            foreach ($arrayBlogMessageIdWithBlogCategoriesId as $blogId => $categoryIdName) {
                $arrayBlogCategoriesIdCount[$blogId] = count($categoryIdName);
                $arrayBlogCategoriesFormate[$blogId] = implode(" ", $categoryIdName);
                $arrayBlogCategoriesId[$blogId] = implode(",", array_keys($categoryIdName));
                foreach ($categoryIdName as $keyCategory => $data2) {
                    $arrayBlogCategoriesLinkConcat .= $this->createCategoryForm($rootForm, $data2, $keyCategory);
                    $arrayBlogCategoriesLink[$blogId] = $arrayBlogCategoriesLinkConcat;
                    if ($arrayBlogCategoriesIdCount[$blogId] === $countCateg) {
                        $arrayBlogCategoriesLinkConcat = "";
                        $countCateg = 1;
                    }
                    $countCateg++;
                }
            }
            unset($arrayBlogMessageIdWithBlogCategoriesId);
            unset($arrayBlogCategoriesLinkConcat);
            unset($countCateg);
            unset($categoryIdName);
            unset($blogId);
            unset($rootForm);
            unset($data2);
            unset($keyCategory);
            foreach ($array as $key2 => $val) {
                $array2[$key2] = [
                    'blogIdCount' => $arrayBlogCategoriesIdCount[$val['blogMessagesId']],
                    'category_id' => $arrayBlogCategoriesId[$val['blogMessagesId']],
                    'category_name' => $arrayBlogCategoriesFormate[$val['blogMessagesId']],
                    'linkCategory' => $arrayBlogCategoriesLink[$val['blogMessagesId']],
                ];
                $newArray[] = array_merge($array[$key2], $array2[$key2]);
            }
            return $newArray;
        }
        return [];
    }
}