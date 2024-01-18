<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\views ;

class ResourcesViews extends \Plugins\gamePart\hybrid\views\ResourcesViews
{
    private $ResourcesInterface;

    private function resources(\Plugins\gamePart\publics\src\model\interfaces\ResourcesInterface $ResourcesInterface)
    {
        $this->ResourcesInterface=$ResourcesInterface;
        return $this->ResourcesInterface;
    }
    public function resourcesAllocation()
    {
        return self::resources(new \Plugins\gamePart\publics\src\model\classes\Resources);
    }
    private function showResources()
    {
        $resources=self::resourcesAllocation();
        $resources->setMemberId($this->memberId);
        return $resources->showResources();
    }
    public function showResourcesList()
    {
        $showResources=self::showResources();
        $return='<table id="madivbis">
                 <tr><th>quantité en stock</th><th>quantité en vente</th><th>stockage maximal</th></tr>';
        foreach($showResources as $showResourcesDatas)
        {
            if(empty($idd[$showResourcesDatas->game_part_resources_id]))
            {
                $return.='<th colspan="3">'.$showResourcesDatas->game_part_resources_name.' </th>
                          <td><form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=vendre_ressources">
                          <input type = "hidden" name = "ressource" value = "'.$showResourcesDatas->game_part_resources_list_id.'">
                          <input type = "hidden" name = "ressource_type" value = "'.$showResourcesDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesDatas->game_part_resources_name.'">
                          <input type = "hidden" name = "type_vente" value = "1">
                          <input type = "hidden" name = "vente" value = "1">
                          <button type="submit" class="button positive">Vendre des ressources</button>
                          </form>
			  <form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=acheter_ressources">
			  <input type = "hidden" name = "ressource" value = "'.$showResourcesDatas->game_part_resources_list_id.'">
			  <input type = "hidden" name = "ressource_type" value = "'.$showResourcesDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesDatas->game_part_resources_name.'">
                          <button type="submit" class="button positive">Acheter des ressources</button>
                          </form>
			  <form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=modifier_vente_ressources">
			  <input type = "hidden" name = "ressource" value = "'.$showResourcesDatas->game_part_resources_list_id.'">
			  <input type = "hidden" name = "ressource_type" value = "'.$showResourcesDatas->game_part_resources_list_type.'">
                          <input type = "hidden" name = "territoire" value = "'.$showResourcesDatas->game_part_resources_list_territory.'">
                          <input type = "hidden" name = "ressource_nom" value = "'.$showResourcesDatas->game_part_resources_name.'">
                          <input type = "hidden" name = "type_vente" value = "2">
                          <button type="submit" class="button positive">Réduire les ventes</button>
                          </form>
			  </td>';

            }
            $return.='<tr><td>'.floor($showResourcesDatas->game_part_resources_list_amount).'</td> <td>'.$showResourcesDatas->game_part_resources_list_sell.'</td>
            <td>'.$showResourcesDatas->game_part_resources_list_max_amount.'</td>
            <td>Territoire : '.$showResourcesDatas->game_part_territories_name.'</td>';
            $return.='</tr>';
            $idd[$showResourcesDatas->game_part_resources_id] = $showResourcesDatas->game_part_resources_id;
        }
        $return.='</table>';
        return $return;
    }
}