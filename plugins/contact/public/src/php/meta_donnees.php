<?php

$pages_menu_titre_meta = '';

$affichage_page = $db->prepare('SELECT contact_menu_titre_meta,contact_menu_description_meta,contact_menu_titre_page,
contact_menu_message1_page
FROM contact_menu
LEFT JOIN pays_langues ON pays_langues_id = contact_menu_langue_pays
WHERE contact_menu_url = :contact_menu_url AND pays_langues_abrege = :pays_langues_abrege AND contact_menu_titre_meta <> :contact_menu_titre_meta');

$affichage_page->bindParam(':contact_menu_url', $var_titre_url, PDO::PARAM_STR);
$affichage_page->bindParam(':contact_menu_titre_meta', $pages_menu_titre_meta, PDO::PARAM_STR);
$affichage_page->bindParam(':pays_langues_abrege', $countryLanguageAbbreviated, PDO::PARAM_STR);

$affichage_page->execute();

$count = $affichage_page->rowCount();

if($count == 0)
{
$affichage_ancienne_page = $db->prepare('SELECT anciennes_url_titre_meta,anciennes_url_description_meta,anciennes_url_titre_page,anciennes_url_message1_page
FROM anciennes_url
LEFT JOIN pays_langues ON pays_langues_id = anciennes_url_langue_pays
WHERE anciennes_url_url = :anciennes_url_url AND pays_langues_abrege = :pays_langues_abrege');

$affichage_ancienne_page->bindParam(':anciennes_url_url', $var_titre_url, PDO::PARAM_STR);
$affichage_ancienne_page->bindParam(':pays_langues_abrege', $countryLanguageAbbreviated, PDO::PARAM_STR);

$affichage_ancienne_page->execute();

$count2 = $affichage_ancienne_page->rowCount();

if($count2 > 0)
{
$affichage_ancienne_page_d = $affichage_ancienne_page->fetch(PDO::FETCH_ASSOC);

$titre_meta = $affichage_ancienne_page_d['anciennes_url_titre_meta'];
$metaDescription = $affichage_ancienne_page_d['anciennes_url_description_meta'];
$titre_page = $affichage_ancienne_page_d['anciennes_url_titre_page'];
$message_page = $affichage_ancienne_page_d['anciennes_url_message1_page'];
$robots = '<meta name="robots" content="noindex"/>
';

$canonique = "<link rel='canonical' href='$affichage_ancienne_page_d[anciennes_url_nouvelle]'/>";
$affichage_ancienne_page->closeCursor();
}
else
{

$var_titre_url = '';
$pages_menu_titre_meta = '';

$affichage_page = $db->prepare('SELECT contact_menu_titre_meta,contact_menu_description_meta,contact_menu_titre_page,
contact_menu_message1_page
FROM contact_menu
LEFT JOIN pays_langues ON pays_langues_id = contact_menu_langue_pays
WHERE contact_menu_url = :contact_menu_url AND pays_langues_abrege = :pays_langues_abrege AND contact_menu_titre_meta <> :contact_menu_titre_meta');

$affichage_page->bindValue(':pages_menu_url', $var_titre_url, PDO::PARAM_STR);
$affichage_page->bindValue(':contact_menu_titre_meta', $pages_menu_titre_meta, PDO::PARAM_STR);
$affichage_page->bindValue(':pays_langues_abrege', $countryLanguageAbbreviated, PDO::PARAM_STR);

$affichage_page->execute();


$affichage_page_d = $affichage_page->fetch(PDO::FETCH_ASSOC);

$titre_meta = $affichage_page_d['contact_menu_titre_meta'];
$metaDescription = $affichage_page_d['contact_menu_description_meta'];
$titre_page = $affichage_page_d['contact_menu_titre_page'];
$message_page = $affichage_page_d['contact_menu_message1_page'];
$affichage_page->closeCursor();
}
}
else
{
$affichage_page_d = $affichage_page->fetch(PDO::FETCH_ASSOC);

$titre_meta = $affichage_page_d['contact_menu_titre_meta'];
$metaDescription = $affichage_page_d['contact_menu_description_meta'];
$titre_page = $affichage_page_d['contact_menu_titre_page'];
$message_page = $affichage_page_d['contact_menu_message1_page'];

$affichage_page->closeCursor();
}
/*
$titre_page_formate = $formatagetextes->traitementAjoutCode($titre_page);
$message_page_formate = $formatagetextes->traitementAjoutCode($message_page);

$page_titre = $formatagetextes->traitementTitre($titre_meta);
$page_description = $formatagetextes->traitementDescription($description);
*/