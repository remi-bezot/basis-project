<?php
declare(strict_types=1);
namespace Plugins\gamePart\publics\src\modelManager\classes ;

class ResourcesManager extends \Plugins\gamePart\hybrid\src\modelManager\classes\ResourcesManager implements \Plugins\gamePart\publics\src\modelManager\interfaces\ResourcesManagerInterface
{
    protected $memberId;
    protected $ressourcesListId;
    private static $listResourcesMemberManagerPrepare;
    private static $listResourcesManagerPrepare;

    public function setMemberId($memberId)
    {
        $this->memberId=$memberId;
    }
    public function setResourcesListId($ressourcesListId)
    {
        $this->ressourcesListId=$ressourcesListId;
    }
    private function listResourcesMemberManagerPrepare()
    {
        if(empty(self::$listResourcesMemberManagerPrepare))
        {
            self::$listResourcesMemberManagerPrepare = parent::getDbInstance()->prepare('SELECT game_part_resources_list_id,
                game_part_resources_list_type,game_part_resources_list_territory,
                game_part_resources_list_amount,game_part_resources_list_sell,game_part_resources_list_max_amount,
                game_part_resources_name,game_part_resources_id,
                game_part_territories_name
                FROM game_part_resources_list
		LEFT JOIN game_part_resources ON game_part_resources_type = game_part_resources_list_type
		LEFT JOIN game_part_territories ON game_part_territories_id = game_part_resources_list_territory
		WHERE game_part_resources_list_member = :game_part_resources_list_member ORDER BY game_part_resources_name');
        }
        return self::$listResourcesMemberManagerPrepare;
    }
    public function listResourcesMemberManager()
    {
        $listResourcesMemberManagerPrepare=self::listResourcesMemberManagerPrepare();
        $attributes = array(
            'game_part_resources_list_member'=>$this->memberId
            );
        $listResourcesMemberManager = self::execute($listResourcesMemberManagerPrepare,$attributes);
        return $listResourcesMemberManager;
    }
    private function listResourcesManagerPrepare()
    {
        if(empty(self::$listResourcesManagerPrepare))
        {
            self::$listResourcesManagerPrepare = parent::getDbInstance()->prepare('SELECT game_part_resources_list_id,
                game_part_resources_list_type,game_part_resources_list_territory,
                game_part_resources_list_amount,game_part_resources_list_sell,game_part_resources_list_max_amount,
                game_part_resources_name,game_part_resources_id,
                game_part_territories_name
                FROM game_part_resources_list
		LEFT JOIN game_part_resources ON game_part_resources_type = game_part_resources_list_type
		LEFT JOIN game_part_territories ON game_part_territories_id = game_part_resources_list_territory
		WHERE game_part_resources_list_id = :game_part_resources_list_id');
        }
        return self::$listResourcesManagerPrepare;
    }
    public function listResourcesManager()
    {
        $listResourcesManagerPrepare=self::listResourcesManagerPrepare();
        $attributes = array(
            'game_part_resources_list_id'=>$this->ressourcesListId
            );
        $listResourcesManager = self::execute($listResourcesManagerPrepare,$attributes);
        return $listResourcesManager;
    }
}