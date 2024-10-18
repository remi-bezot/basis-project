<?php

declare(strict_types=1);

namespace Plugins\website\views\classes;

class HomePageView implements \Plugins\website\views\interfaces\HomePageViewInterface
{
    private $ManagementBbCodeInterface;
    private string $return = "";

    public function __construct(
            \Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface $ManagementBbCodeInterface
    )
    {
        $this->ManagementBbCodeInterface = $ManagementBbCodeInterface;
    }

    public function showHomePages(array $values): string
    {
        $this->return .= "<div id = 'corps_page'><article>";
        foreach ($values as $datas) {
            $this->return .= "<h2 class = 'titre2'>$datas[title]</h2>";
            $this->return .= "<div class='texte'>$datas[message]</div>";
        }
        unset($values);
        unset($datas);
        $this->return .= "</article></div>";
        return $this->return;
    }
}