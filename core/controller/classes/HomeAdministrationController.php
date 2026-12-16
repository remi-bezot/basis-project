<?php

namespace Core\controller\classes;

class HomeAdministrationController implements \Core\controller\interfaces\HomeAdministrationControllerInterface
{
    private $homeAdministrationViewInterface;
    private $rootForm;

    public function __construct(
            \Core\views\interfaces\HomeAdministrationViewInterface $HomeAdministrationViewInterface
    ) {
        $this->homeAdministrationViewInterface = $HomeAdministrationViewInterface;
    }

    public function setRootForm($rootForm)
    {
        $this->rootForm = $rootForm;
    }

    public function index()
    {
        return $this->homeAdministrationViewInterface->menuDefault($this->rootForm);
    }
}