<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\src\modelManager\classes ;

class ResourcesManager extends \Plugins\gamePart\hybrid\src\modelManager\classes\ResourcesManager implements \Plugins\gamePart\publics\src\modelManager\interfaces\ResourcesManagerInterface
{
    private static $showResourcesManagerPrepare;

    private function showResourcesManagerPrepare()
    {
        if(empty(self::$showResourcesManagerPrepare))
        {
            self::$showResourcesManagerPrepare = parent::getDbInstance()->prepare('SELECT game_part_resources_list_id,
                game_part_resources_list_type,game_part_resources_list_territory,
                game_part_resources_list_amount,game_part_resources_list_sell,game_part_resources_list_max_amount,
                game_part_resources_name,game_part_resources_id,
                game_part_territories_name
                FROM game_part_resources_list
		LEFT JOIN game_part_resources ON game_part_resources_type = game_part_resources_list_type
		LEFT JOIN game_part_territories ON game_part_territories_id = game_part_resources_list_territory
		WHERE game_part_resources_list_member = :game_part_resources_list_member ORDER BY game_part_resources_name');
        }
        return self::$showResourcesManagerPrepare;
    }
    public function showResourcesManager()
    {
        $showResourcesManagerPrepare=self::showResourcesManagerPrepare();
        $attributes = array(
            'game_part_resources_list_member'=>$this->memberId
            );
        $showResourcesManager = self::execute($showResourcesManagerPrepare,$attributes);
        return $showResourcesManager;
    }
}