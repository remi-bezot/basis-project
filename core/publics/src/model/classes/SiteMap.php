<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

class SiteMap
{
    private static $affichage_meta_donnee;
    private static $affichage_sitemap_langue;
    private int $un = 1;

    public function __construct()
    {
    }

    private function requeteAffichageSiteMapPreparee()
    {
        $db = PDO2::getInstance();
        if(empty(self::$affichage_meta_donnee))
        {
            self::$affichage_meta_donnee = $db->prepare('SELECT donnees_structure_id,donnees_structure_url,donnees_structure_fichier,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,donnees_structure_message,
            donnees_structure_etat,pays_langues_abrege
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_etat = :donnees_structure_etat AND donnees_structure_etat_indexation = :donnees_structure_etat_indexation
            ORDER BY donnees_structure_langue_pays');
        }
        return self::$affichage_meta_donnee;
    }

    public function selectionAffichage()
    {
        $affichage_meta_donnee = self::requeteAffichageSiteMapPreparee();

        $affichage_meta_donnee->bindParam(':donnees_structure_etat', $this->un, PDO::PARAM_INT);
        $affichage_meta_donnee->bindParam(':donnees_structure_etat_indexation', $this->un, PDO::PARAM_INT);
        $affichage_meta_donnee->execute();
        $count = $affichage_meta_donnee->rowCount();
        $gestion_url = new GestionUrl;
        $url_racine=$gestion_url->urlRacine();
        $i=1;

        if($count != 0)
        {
            while($affichage_meta_donnee_d = $affichage_meta_donnee->fetch(PDO::FETCH_ASSOC))
            {
                if(!empty($tab))
                {
                    if($tab[0] == $affichage_meta_donnee_d['pays_langues_abrege'])
                    {
                        $bibliotheque->appendChild($livre = $xmlFile->createElement('url'));
                        $livre->appendChild($xmlFile->createElement('loc', ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].''));
                        $tab[0]=$affichage_meta_donnee_d['pays_langues_abrege'];
                        if($count == $i)
                        {
                            $xmlFile->formatOutput = true;
                            $xmlFile->save('sitemap/sitemap_gen_'.$affichage_meta_donnee_d['pays_langues_abrege'].'.xml');
                            unset($xmlFile);

                            $bibliothequeIndex->appendChild($livreIndex = $xmlFileIndex->createElement('sitemap'));
                            $livreIndex->appendChild($xmlFileIndex->createElement('loc', ''.$url_racine.'/sitemap_gen_'.$tab[0].''));

                            $xmlFileIndex->formatOutput = true;
                            $xmlFileIndex->save('sitemap/index_gen.xml');
                            unset($i);
                            unset($count);
                            unset($bibliothequeIndex);
                            unset($livreIndex);
                            unset($xmlFileIndex);
                        }
                    }
                    else
                    {
                        $xmlFile->formatOutput = true;
                        $xmlFile->save('sitemap/sitemap_gen_'.$tab[0].'.xml');


                        $bibliothequeIndex->appendChild($livreIndex = $xmlFileIndex->createElement('sitemap'));
                        $livreIndex->appendChild($xmlFileIndex->createElement('loc', ''.$url_racine.'/sitemap_gen_'.$tab[0].''));
                        unset($xmlFile);
                        unset($bibliotheque);
                        unset($livre);

                        $xmlFile = new DOMDocument('1.0', 'utf-8');
                        $xmlFile->appendChild($bibliotheque = $xmlFile->createElement('urlset'));
                        $bibliotheque->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

                        $bibliotheque->appendChild($livre = $xmlFile->createElement('url'));
                        $livre->appendChild($xmlFile->createElement('loc', ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].''));
                    }
                }
                else
                {
                    $xmlFile = new DOMDocument('1.0', 'utf-8');
                    $xmlFile->appendChild($bibliotheque = $xmlFile->createElement('urlset'));
                    $bibliotheque->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
                    $bibliotheque->setAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');

                    $bibliotheque->appendChild($livre = $xmlFile->createElement('url'));
                    $livre->appendChild($xmlFile->createElement('loc', ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].''));
    
                    $xmlFileIndex = new DOMDocument('1.0', 'utf-8');
                    $xmlFileIndex->appendChild($bibliothequeIndex = $xmlFileIndex->createElement('sitemapindex'));
                    $bibliothequeIndex->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
                }
                $tab[0]=$affichage_meta_donnee_d['pays_langues_abrege'];
                $i++;
            }
        }
        unset($gestion_url);
        unset($url_racine);
        unset($tab);
        unset($xmlFileIndex);
        unset($bibliothequeIndex);
        $affichage_meta_donnee->closeCursor();
    }


    private function requeteAffichageSiteMapLangPreparee()
    {
        $db = PDO2::getInstance();
        if(empty(self::$affichage_sitemap_langue))
        {
            self::$affichage_sitemap_langue = $db->prepare('SELECT donnees_structure_url,donnees_structure_etat,
            donnees_structure_langues_donnees_structure,pays_langues_abrege,donnees_structure_langues_groupe
            FROM donnees_structure_langues
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langues_pays_langues
            LEFT JOIN donnees_structure ON donnees_structure_id = donnees_structure_langues_donnees_structure
            WHERE donnees_structure_etat = :donnees_structure_etat AND donnees_structure_etat_indexation = :donnees_structure_etat_indexation
            ORDER BY donnees_structure_langues_groupe');
        }
        return self::$affichage_sitemap_langue;
    }

    public function selectionAffichageLang()
    {
        $affichage_sitemap_langue = self::requeteAffichageSiteMapLangPreparee();

        $affichage_sitemap_langue->bindParam(':donnees_structure_etat', $this->un, PDO::PARAM_INT);
        $affichage_sitemap_langue->bindParam(':donnees_structure_etat_indexation', $this->un, PDO::PARAM_INT);
        $affichage_sitemap_langue->execute();
        $count = $affichage_sitemap_langue->rowCount();
        $gestion_url = new GestionUrl;
        $url_racine=$gestion_url->urlRacine();
        $i=1;

        if($count != 0)
        {
            while($affichage_meta_donnee_d = $affichage_sitemap_langue->fetch(PDO::FETCH_ASSOC))
            {
                if(empty($tab[0]))
                {
                    $tab[0] = $affichage_meta_donnee_d['donnees_structure_langues_groupe'];
                    $tab[1][] = ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].'';
                    $tab[2][] = ''.$affichage_meta_donnee_d['pays_langues_abrege'].'';
                }
                else
                {
                    if($tab[0] == $affichage_meta_donnee_d['donnees_structure_langues_groupe'])
                    {
                        $tab[1][] = ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].'';
                        $tab[2][] = ''.$affichage_meta_donnee_d['pays_langues_abrege'].'';
                    }
                    else
                    {
                        foreach($tab[1] as $key=>$value)
                        {
                            if(empty($tableau_sitemap_langues[$tab[2][$key]]))
                            {
                                ${'xmlFile_'.$tab[2][$key].''} = new DOMDocument('1.0', 'utf-8');
                                ${'xmlFile_'.$tab[2][$key].''}->appendChild(${'bibliotheque_'.$tab[2][$key].''} = ${'xmlFile_'.$tab[2][$key].''}->createElement('urlset'));
                                ${'bibliotheque_'.$tab[2][$key].''}->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
                                ${'bibliotheque_'.$tab[2][$key].''}->setAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
                            }
                            ${'bibliotheque_'.$tab[2][$key].''}->appendChild(${'url_'.$tab[2][$key].''} = ${'xmlFile_'.$tab[2][$key].''}->createElement('url'));
                            ${'url_'.$tab[2][$key].''}->appendChild(${'xmlFile_'.$tab[2][$key].''}->createElement('loc', ''.$value.''));

                            foreach($tab[1] as $key2=>$value2)
                            {
                                ${'url_'.$tab[2][$key].''}->appendChild(${'xhtml_'.$tab[2][$key].''} = ${'xmlFile_'.$tab[2][$key].''}->createElement('xhtml:link'));
                                ${'xhtml_'.$tab[2][$key].''}->setAttribute('rel', 'alternate');
                                ${'xhtml_'.$tab[2][$key].''}->setAttribute('hreflang', ''.$tab[2][$key2].'');
                                ${'xhtml_'.$tab[2][$key].''}->setAttribute('href', ''.$value2.'');
                                $tableau_sitemap_langues[$tab[2][$key]] = $tab[2][$key];
                            }
                        }                        
                        unset($tab[1]);
                        unset($tab[2]);
                        $tab[1][] = ''.$url_racine.'/'.$affichage_meta_donnee_d['pays_langues_abrege'].'/'.$affichage_meta_donnee_d['donnees_structure_url'].'';
                        $tab[2][] = ''.$affichage_meta_donnee_d['pays_langues_abrege'].'';
                    }
                    $tab[0] = $affichage_meta_donnee_d['donnees_structure_langues_groupe'];
                }

                if($count == $i)
                {
                    $xmlFileIndex = new DOMDocument('1.0', 'utf-8');
                    $xmlFileIndex->appendChild($bibliothequeIndex = $xmlFileIndex->createElement('sitemapindex'));
                    $bibliothequeIndex->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

                    foreach($tableau_sitemap_langues as $liste_langues)
                    {
                        unset(${'xmlFile_'.$liste_langues.''});
                        unset(${'bibliotheque_'.$liste_langues.''});
                        unset(${'url_'.$liste_langues.''});
                        unset(${'xhtml_'.$liste_langues.''});
                        $bibliothequeIndex->appendChild($livreIndex = $xmlFileIndex->createElement('sitemap'));
                        $livreIndex->appendChild($xmlFileIndex->createElement('loc', ''.$url_racine.'/sitemap_lng_'.$liste_langues.''));
                        $xmlFileIndex->formatOutput = true;
                        $xmlFileIndex->save('index_reg_lng.xml');
                    }
                    unset($tableau_sitemap_langues);
                    unset($liste_langues);
                    unset($xmlFileIndex);
                    unset($bibliothequeIndex);
                    unset($livreIndex);
                }
                else
                {
                    $i++;
                }
            }
            unset($tab);
        }
        unset($count);
        unset($i);
        unset($gestion_url);
        unset($url_racine);
        $affichage_sitemap_langue->closeCursor();
    }
}