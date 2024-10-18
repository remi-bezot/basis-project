<?php

declare(strict_types=1);

namespace Core\dic\classes;

use \Core\dic\interfaces\ContainerDic;

class DicMenu implements ContainerDic
{
    use \Core\model\modelManager\traits\chooseTypeConnexion;

    private $db;
    private static $numberCall = 0;

    public function __construct($db = null)
    {
        $this->db = $db;
    }

    public function __destruct()
    {
        self::$numberCall++;
    }

    private function tt()
    {
        
    }

    private function settersManager()
    {
        return [
            ['setMenuDisposition' => 1],
            ['setMenuDisposition' => 3],
            ['setMenuDisposition' => 4],
            ['setMenuDisposition' => 5],
            ['setMenuDisposition' => 8],
            ['setMenuDisposition' => 9]
        ];
    }

    private function settersAll()
    {
        $array = ['MenuController' =>
            ['setMenuDisposition' => 1],
            ['setMenuDisposition' => 3],
            ['setMenuDisposition' => 4],
            ['setMenuDisposition' => 5],
            ['setMenuDisposition' => 8],
            ['setMenuDisposition' => 9]
        ];

        $produits = [
            'MenuController' => [
                ['setMenuDisposition' => 1],
                ['setMenuDisposition' => 3],
                ['setMenuDisposition' => 4]],
            'UserRights' => [
                ['setLoggedUser' => 10],
                ['quantite' => 100],
                ['prix' => 1.5]]
        ];
        return $produits;
    }

    private function countryLanguage()
    {
        return new \Core\model\modelSendDatasController\classes\CountryLanguage;
    }

    private function countryLanguageAbbreviated()
    {
        return $this->countryLanguage()->countryLanguageAbbreviated();
    }

    public function render()
    {
        $key = '\Core\controller\classes\MenuController';
        $dic = new DIC();
        $routeur = $dic->resolveDependance($key);
        $rout = $routeur->routeur();
        return $rout;
    }
}