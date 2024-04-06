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
    
    public function test()
    {
        echo'oui';
    }
}