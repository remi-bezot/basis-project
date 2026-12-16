<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\src\model\classes ;

class Resources extends \Plugins\gamePart\hybrid\src\model\classes\Resources implements \Plugins\gamePart\publics\src\model\interfaces\ResourcesInterface
{
    protected $memberId;
    protected $ressourcesListId;
    private $ResourcesManager;
    
    public function setMemberId($memberId)
    {
        $this->memberId=$memberId;
    }
    public function setResourcesListId($ressourcesListId)
    {
        $this->ressourcesListId=$ressourcesListId;
    }
    private function resourcesManager(\Plugins\gamePart\publics\src\modelManager\interfaces\ResourcesManagerInterface $ResourcesManager)
    {
        $this->ResourcesManager=$ResourcesManager;
        return $this->ResourcesManager;
    }
    private function resourcesManagerAllocation()
    {
        return self::resourcesManager(new \Plugins\gamePart\publics\src\modelManager\classes\resourcesManager);
    }
    private function listResourcesMemberManager()
    {
        $resources=self::resourcesManagerAllocation();
        $resources->setMemberId($this->memberId);
        return $resources->listResourcesMemberManager();
    }
    public function listResourcesMember()
    {
        $listResourcesMemberManager=self::listResourcesMemberManager();
        $return=$listResourcesMemberManager;
        return $return;
    }
    private function listResourcesManager()
    {
        $resources=self::resourcesManagerAllocation();
        $resources->setResourcesListId($this->ressourcesListId);
        return $resources->listResourcesManager();
    }
    public function sellResources()
    {
        $sellResources=self::listResourcesManager();
        $return=$sellResources;
        return $return;
    }
    public function showBuyResources()
    {
        $showResourcesManager=self::showResourcesManager();
        $return=$showResourcesManager;
        return $return;
    }
    public function showEditSellResources()
    {
        $showResourcesManager=self::showResourcesManager();
        $return=$showResourcesManager;
        return $return;
    }
}