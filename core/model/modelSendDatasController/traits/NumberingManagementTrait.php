<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\traits;

trait NumberingManagementTrait
{
    public function mini($currentPage)
    {
        $mini = $currentPage - 2;
        return $mini;
    }

    public function maxi($currentPage)
    {
        $maxi = $currentPage + 2;
        return $maxi;
    }

    public function valueBeginEnd($numberShow, $currentPage)
    {
        $previous = self::previous($currentPage);
        if ($numberShow == 1) {
            $begin = $currentPage;
            $end = $currentPage;
        }
        if ($numberShow > 1 && $currentPage == 1) {
            $begin = 1;
            $end = $begin * $numberShow;
        } elseif ($numberShow > 1 && $currentPage != 1) {
            $begin = ($previous * $numberShow) + 1;
            $end = ($previous * $numberShow) + $numberShow;
        }
        return [$begin, $end];
    }

    public function valueBegin($numberShow, $currentPage)
    {
        [$begin, $end] = self::valueBeginEnd($numberShow, $currentPage);
        unset($end);
        return $begin;
    }

    public function valueEnd($numberShow, $currentPage)
    {
        [$begin, $end] = self::valueBeginEnd($numberShow, $currentPage);
        unset($begin);
        return $end;
    }

    public function previous($currentPage)
    {
        return $currentPage - 1;
    }

    public function next($currentPage)
    {
        return $currentPage + 1;
    }

    public function submitPrevious()
    {
        return '<input type="submit" value="' . ucfirst('Précédent') . '">';
    }

    public function submitNext()
    {
        return '<input type="submit" value="' . ucfirst('Suivant') . '">';
    }

    public function numberShowPages($nb,$numberShow)
    {
        return ceil($nb / $numberShow);
    }

    public function numberPages($numberPagesShow, $currentPage)
    {
        $previous = self::previous($currentPage);
        $next = self::next($currentPage);
        $previousLink = "";
        $nextLink = "";
        $return = '';
        $return2 = '';
        //$numberPagesShow = self::numberShowPages($nb);
        for ($i = 1; $i <= $numberPagesShow; $i++) {
            if ((($currentPage - 1) != 0) && ($currentPage != ($i - 1))) {
                $submitPrevious = self::submitPrevious();
                $previousLink = "<form class = form_numeros_page name = form_numeros_page method = POST>
                <input type = hidden class = page_courante name = page_courante value = $previous>
                $submitPrevious
                </form>";
            }
            if ($i != $currentPage) {
                $return2 .= "<form class = form_numeros_page name = form_numeros_page method = POST>
                <input type = hidden class = page_courante name = page_courante value = $i>
                <input type=submit value=$i>
                </form>";
            } else {
                $return2 .= "$i ";
            }
            if ($currentPage != $numberPagesShow && ($currentPage != ($i + 1))) {
                $submitNext = self::submitNext();

                $nextLink = "<form class = form_numeros_page name = form_numeros_page method = POST>
                <input type = hidden class = page_courante name = page_courante value = $next>
                $submitNext
                </form>";
            }
            if ($i == $numberPagesShow) {
                $return .= "<div id = numeros_de_page>$previousLink $return2 $nextLink</div>";
            }
        }
        return $return;
    }
}