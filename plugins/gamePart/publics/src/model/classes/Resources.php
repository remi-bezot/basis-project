<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\src\model\classes ;

class Resources extends \Plugins\gamePart\hybrid\src\model\classes\Resources implements \Plugins\gamePart\publics\src\model\interfaces\ResourcesInterface
{
    private $ResourcesManager;

    private function resourcesManager(\Plugins\gamePart\publics\src\modelManager\interfaces\ResourcesManagerInterface $ResourcesManager)
    {
        $this->ResourcesManager=$ResourcesManager;
        return $this->ResourcesManager;
    }
    private function resourcesManagerAllocation()
    {
        return self::resourcesManager(new \Plugins\gamePart\publics\src\modelManager\classes\resourcesManager);
    }
    private function showResourcesManager()
    {
        $resources=self::resourcesManagerAllocation();
        $resources->setMemberId($this->memberId);
        return $resources->showResourcesManager();
    }
    public function showResources()
    {
        $showResourcesManager=self::showResourcesManager();
        $return=$showResourcesManager;
        return $return;
    }
}