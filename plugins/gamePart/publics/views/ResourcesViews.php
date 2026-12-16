<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\views ;

class ResourcesViews extends \Plugins\gamePart\hybrid\views\ResourcesViews
{
    protected $memberId;
    protected $ressourcesListId;
    private $ResourcesInterface;

    public function setMemberId($memberId)
    {
        $this->memberId=$memberId;
    }
    public function setResourcesListId($ressourcesListId)
    {
        $this->ressourcesListId=$ressourcesListId;
    }
    private function resources(\Plugins\gamePart\publics\src\model\interfaces\ResourcesInterface $ResourcesInterface)
    {
        $this->ResourcesInterface=$ResourcesInterface;
        return $this->ResourcesInterface;
    }
    public function resourcesAllocation()
    {
        return self::resources(new \Plugins\gamePart\publics\src\model\classes\Resources);
    }
    private function listResourcesMember()
    {
        $resources=self::resourcesAllocation();
        $resources->setMemberId($this->memberId);
        return $resources->listResourcesMember();
    }
    public function showResourcesMember()
    {
        $listResourcesMember=self::listResourcesMember();
        $return='<table id="madivbis">
                 <tr><th>quantité en stock</th><th>quantité en vente</th><th>stockage maximal</th></tr>';
        foreach($listResourcesMember as $showResourcesMemberDatas)
        {
            if(empty($idd[$showResourcesMemberDatas->game_part_resources_id]))
            {
                $return.='<th colspan="3">'.$showResourcesMemberDatas->game_part_resources_name.' </th>
                          <td><form id="auth" method="post" name="auth" action="">
                          <input type = "hidden" name = "ressource" value = "'.$showResourcesMemberDatas->game_part_resources_list_id.'">
                          <input type = "hidden" name = "ressource_type" value = "'.$showResourcesMemberDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesMemberDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesMemberDatas->game_part_resources_name.'">
                          <input type = "hidden" name = "type_vente" value = "1">
                          <input type = "hidden" name = "vente" value = "1">
                          <button type="submit" class="button positive">Vendre des ressources</button>
                          </form>
			  <form id="auth" method="post" name="auth" action="">
			  <input type = "hidden" name = "ressource" value = "'.$showResourcesMemberDatas->game_part_resources_list_id.'">
			  <input type = "hidden" name = "ressource_type" value = "'.$showResourcesMemberDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesMemberDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesMemberDatas->game_part_resources_name.'">
                          <button type="submit" class="button positive">Acheter des ressources</button>
                          </form>
			  <form id="auth" method="post" name="auth" action="">
			  <input type = "hidden" name = "ressource" value = "'.$showResourcesMemberDatas->game_part_resources_list_id.'">
			  <input type = "hidden" name = "ressource_type" value = "'.$showResourcesMemberDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesMemberDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesMemberDatas->game_part_resources_name.'">
                          <input type = "hidden" name = "type_vente" value = "2">
                          <button type="submit" class="button positive">Réduire les ventes</button>
                          </form>
			  </td>';
            }
            $return.='<tr><td>'.floor($showResourcesMemberDatas->game_part_resources_list_amount).'</td> <td>'.$showResourcesMemberDatas->game_part_resources_list_sell.'</td>
            <td>'.$showResourcesMemberDatas->game_part_resources_list_max_amount.'</td>
            <td>Territoire : '.$showResourcesMemberDatas->game_part_territories_name.'</td>';
            $return.='</tr>';
            $idd[$showResourcesMemberDatas->game_part_resources_id] = $showResourcesMemberDatas->game_part_resources_id;
        }
        $return.='</table>';
        return $return;
    }
    private function sellResources()
    {
        $resources=self::resourcesAllocation();
        $resources->setResourcesListId($this->ressourcesListId);
        return $resources->listResourcesMember();
    }
    public function showSellResources()
    {
        $sellResources=self::sellResources();
    }
    public function showBuyResources()
    {
        
    }
    public function showEditSellResources()
    {
        
    }
}