<?php
declare(strict_types=1);

class DonneesSite
{

    public function requeteAffichagePageActuellePrepare()
    {
    $db = PDO2::getInstance();
    $affichage_page = $db->prepare('SELECT meta_donnees_include,meta_donnees_titre_meta,meta_donnees_description_meta,
meta_donnees_titre_page,meta_donnees_message
FROM meta_donnees
LEFT JOIN pays_langues ON pays_langues_id = meta_donnees_pays_langues
WHERE meta_donnees_url = :meta_donnees_url AND pays_langues_abrege = :pays_langues_abrege');

return $affichage_page;
    }


    public function requeteAffichagePageActuelleRequete($var_titre_url,$langue_pays_abrege)
    {
        $affichage_page->bindParam(':meta_donnees_url', $var_titre_url, PDO::PARAM_STR);
//$affichage_page->bindParam(':meta_donnees_titre_meta', $pages_menu_titre_meta, PDO::PARAM_STR);
$affichage_page->bindParam(':pays_langues_abrege', $langue_pays_abrege, PDO::PARAM_STR);

$affichage_page->execute();

$count = $affichage_page->rowCount();
    }


    public function requeteAffichagePageAncienne($var_titre_url,$langue_pays_abrege)
    {
        $db = PDO2::getInstance();

        $affichage_page = $db->prepare('SELECT anciennes_url_fichier,anciennes_url_titre_meta,anciennes_url_description_meta,
anciennes_url_titre_page,anciennes_url_message1_page,anciennes_url_nouvelle
FROM anciennes_url
LEFT JOIN pays_langues ON pays_langues_id = anciennes_url_langue_pays
WHERE anciennes_url_url = :anciennes_url_url AND pays_langues_abrege = :pays_langues_abrege');

$affichage_page->bindParam(':anciennes_url_url', $var_titre_url, PDO::PARAM_STR);
$affichage_page->bindParam(':pays_langues_abrege', $langue_pays_abrege, PDO::PARAM_STR);

$affichage_page->execute();

$count = $affichage_page->rowCount();

return [$count,$affichage_page];
    }

    public function selectionAffichage($var_titre_url,$langue_pays_abrege,$nb_titre,$explode_titre)
    {
       //$donneessite = new DonneesSite;

        [$count,$affichage_page] = self::requeteAffichagePageActuelle($var_titre_url,$langue_pays_abrege);

        if($count != 0)
        {
                    $affichage_page_d = $affichage_page->fetch(PDO::FETCH_ASSOC);
$formatagetextes = new FormatageTextes;     
$titre_meta = $affichage_page_d['meta_donnees_titre_meta'];
$description = $affichage_page_d['meta_donnees_description_meta'];
$titre_page = $affichage_page_d['meta_donnees_titre_page'];
$message_page = $affichage_page_d['meta_donnees_message'];
$includes = $affichage_page_d['meta_donnees_include'];
$robots = '';
$canonique = '';

$affichage_page->closeCursor();
        }
        else
        {                

        if($count == 0)
        {
            [$count,$affichage_page] = self::requeteAffichagePageAncienne($var_titre_url,$langue_pays_abrege);
        }
        if($count !=0)
        {
$affichage_page_d = $affichage_page->fetch(PDO::FETCH_ASSOC);
$formatagetextes = new FormatageTextes;
$titre_meta = $affichage_page_d['anciennes_url_titre_meta'];
$description = $affichage_page_d['anciennes_url_description_meta'];
$titre_page = $affichage_page_d['anciennes_url_titre_page'];
$message_page = $affichage_page_d['anciennes_url_message1_page'];
$includes = $affichage_page_d['anciennes_url_fichier'];

$robots = '<meta name="robots" content="noindex"/>';

$canonique = "<link rel='canonical' href='$affichage_page_d[anciennes_url_nouvelle]'/>";

$affichage_page->closeCursor();
        }
        else
        {
$var_titre_url = '';
    [$count,$affichage_page] = self::requeteAffichagePageActuelle($var_titre_url,$langue_pays_abrege);

                    $affichage_page_d = $affichage_page->fetch(PDO::FETCH_ASSOC);
$formatagetextes = new FormatageTextes;     
$titre_meta = $affichage_page_d['meta_donnees_titre_meta'];
$description = $affichage_page_d['meta_donnees_description_meta'];
$titre_page = $affichage_page_d['meta_donnees_titre_page'];
$message_page = $affichage_page_d['meta_donnees_message'];
$includes = $affichage_page_d['meta_donnees_include'];
$robots = '';
$canonique = '';

$affichage_page->closeCursor();
        }
        }
        return [$count,$titre_meta,$description,$titre_page,$message_page,$robots,$canonique,$includes];
    }
}