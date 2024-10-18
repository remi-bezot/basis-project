<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

class HomePageView implements \Plugins\blog\views\interfaces\HomePageViewInterface
{
    private string $updateDate_ok = '';

    public function showHomePages(array $values): string
    {
        if (!empty($values)) {
            $return = "<div id = 'corps_page_blog'><article>
        <h2 class = 'titre2'>Eléments du blog</h2>";
            foreach ($values as $datas) {
                if (!empty($datas['update_date'])) {
                    $this->updateDate_ok = "$datas[translation_update] : $datas[update_date]<br>";
                }
                $return .= "<section class = 'blog_section'>$datas[translation_creation] : $datas[creation_date]<br>
            $this->updateDate_ok
            $datas[translation_category]:";
                $return .= "<div class='blog_categorie'>$datas[linkCategory]</div>
            <h2 class = 'blog_h2'><a href='$datas[country_language]/$datas[slug]'>$datas[title]</a></h2>
            <div class='texte'>$datas[message]</div></section>";
            }
            unset($datas);
            unset($values);
            $return .= "</article></div>";
            return $return;
        }
        return "";
    }
}