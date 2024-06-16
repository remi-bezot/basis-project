<?php

namespace Plugins\blog\controller\classes;

class BlogController implements \Plugins\blog\controller\interfaces\BlogControllerInterface
{
    private $BlogViewInterface;
    private $BlogInterface;

    public function __construct(
            \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface $BlogInterface,
            \Plugins\blog\views\interfaces\BlogViewInterface $BlogViewInterface
    )
    {

        $this->BlogInterface = $BlogInterface;
        $this->BlogViewInterface = $BlogViewInterface;
    }

    private function checkPages()
    {
        return $this->BlogViewInterface->afficherExtraitArticlesBlog();
    }

    public function homePage()
    {
        
    }

    public function home()
    {
        return $this->BlogViewInterface->afficherExtraitArticlesBlog();
    }

    public function render()
    {
        $this->checkPages();
    }
}