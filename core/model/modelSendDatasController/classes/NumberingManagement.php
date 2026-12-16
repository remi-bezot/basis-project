<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\NumberingManagementInterface;

class NumberingManagement implements NumberingManagementInterface
{
    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function mini(int $currentPage): int
    {
        return max(1, $currentPage - 2); // Évite de retourner des valeurs négatives
    }

    public function maxi(int $currentPage): int
    {
        return $currentPage + 2;
    }

    public function previous(int $currentPage): int
    {
        return max(1, $currentPage - 1); // Évite de retourner des valeurs négatives
    }

    public function next(): int
    {
        return $this->currentPage + 1;
    }

    public function submitPrevious(): string
    {
        return '<input type="submit" value="' . ucfirst('Précédent') . '">';
    }

    public function submitNext(): string
    {
        return '<input type="submit" value="' . ucfirst('Suivant') . '">';
    }

    public function numberShowPages(int $nb): int
    {
        return (int) ceil($nb / $this->numberShow);
    }

    public function valueBeginEnd(int $numberShow, int $currentPage): array
    {
        $previous = $this->previous($currentPage);
        $begin = ($previous - 1) * $numberShow + 1; // Calcul du début
        $end = min($begin + $numberShow - 1, $numberShow); // Calcul de la fin en évitant de dépasser

        return [$begin, $end];
    }

    public function valueBegin(int $numberShow, int $currentPage): int
    {
        [$begin,] = $this->valueBeginEnd($numberShow, $currentPage);
        return $begin;
    }

    public function valueEnd(int $numberShow, int $currentPage): int
    {
        [, $end] = $this->valueBeginEnd($numberShow, $currentPage);
        return $end;
    }
}