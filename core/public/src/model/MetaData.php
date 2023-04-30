<?php
declare(strict_types=1);

class MetaData
{
    private string $var_titre_url;
    private $meta_data_display;

    public function __construct($var_titre_url,$langue_pays_abrege,$query_params,$url_en_cours,MetaDataManagerInterface $meta_data_manager)
    {
        $this->var_titre_url=$var_titre_url;
        $this->langue_pays_abrege=$langue_pays_abrege;
        $this->query_params=$query_params;
        $this->url_en_cours=$url_en_cours;

        $this->meta_data_display=$meta_data_manager->MetaDataDisplayExecute($var_titre_url,$langue_pays_abrege);
    }

    public function MetaDataDisplay()
    {
        $meta_title = '';
        $description = '';
        $page_title = '';
        $message_page = '';
        $includes = '';
        $robots = '';
        $canonique = '';

        //$datas = $this->meta_data_display();

        if(!empty($this->meta_data_display))
        {
            foreach($this->meta_data_display as $meta_data_display_data)
            //while($meta_data_display_data = $this->meta_data_display->fetch(PDO::FETCH_ASSOC))
            {
                $meta_title = $meta_data_display_data->donnees_structure_titre_meta;
                $description = $meta_data_display_data->donnees_structure_description_meta;
                $page_title = $meta_data_display_data->donnees_structure_titre_page;
                $message_page = $meta_data_display_data->donnees_structure_message;
                $includes = $meta_data_display_data->donnees_structure_fichier;

                if($meta_data_display_data->donnees_structure_etat == 2 OR (empty($this->query_params)))
                {
                    $robots = '<meta name="robots" content="noindex" />';
                }

                if(!empty($meta_data_display_data->canonical_nouveau_url) && ($this->url_en_cours != $meta_data_display_data->canonical_nouveau_url))
                {
                    $canonique = '<link rel="canonical" href="$meta_data_display_data->canonical_nouveau_url"/>';
                }
            }
        }

        $count = '';

        return [$count,$meta_title,$description,$page_title,$robots,$canonique,$includes,$message_page];
    }
}