<?php

namespace Plugins\blog\controller\classes;

class BlogController implements \Plugins\blog\controller\interfaces\BlogControllerInterface
{
    private $ArrayInterface;
    private $BlogViewInterface;
    private $BlogInterface;
    private $countryLanguage;
    private int $currentPage = 1;
    private $slug;
    private $rootForm;
    private $categoryId;

    public function __construct(
            \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface $BlogInterface,
            \Plugins\blog\views\interfaces\BlogViewInterface $BlogViewInterface,
            \Core\model\modelSendDatasController\interfaces\ArraysInterface $ArrayInterface
    )
    {
        $this->BlogInterface = $BlogInterface;
        $this->BlogViewInterface = $BlogViewInterface;
        $this->ArrayInterface = $ArrayInterface;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setSlugName($slug)
    {
        $this->slug = $slug;
    }

    public function setRootForm($rootForm)
    {
        $this->rootForm = $rootForm;
    }

    public function setCategoryId($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    protected function filetotab($array)
    {
        if (is_string($array)) {
            return $this->ArrayInterface->filetotab($array);
        }
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog = null)
    {
        $traductionStatiqueBlog = "plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
        return $this->filetotab($traductionStatiqueBlog);
    }

    public function showPage()
    {
        $urlTitle = $this->slug;
        $blog = $this->BlogInterface->showPagesBlog($this->countryLanguage, $this->setTraductionStatiqueBlog($this->countryLanguage), $this->rootForm,$urlTitle);
        return $this->BlogViewInterface->showBlogArticles($blog);
    }

    public function index()
    {
        if (!empty($this->categoryId)) {
            $blog = $this->BlogInterface->showHomeBlog($this->countryLanguage, $this->setTraductionStatiqueBlog($this->countryLanguage), $this->rootForm, $this->categoryId);
        } else {
            $blog = $this->BlogInterface->showHomeBlog($this->countryLanguage, $this->setTraductionStatiqueBlog($this->countryLanguage), $this->rootForm);
        }
        return $this->BlogViewInterface->showBlogArticles($blog);
    }
}