<?php
declare(strict_types=1);
namespace Core\hybrid\src\modelManager ;

use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionnee ;
use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionneeInterface ;
use \Core\hybrid\src\model\DataBaseRequestsPDOTrait ;
use \Core\hybrid\src\model\GestionUrlTitreInterface ;
use \Core\hybrid\src\model\GestionUrlTitre ;

class PluginsManager implements PluginsManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private int $status = 1;
    private int $default = 1;
    private string $langageCountryAbbreviated;
    public int $affichage_multiple = 0;

    private static $plugins_defaut;
    private static $plugins_verif;

    protected function setLangueSelectionnee(LangueSelectionneeInterface $langue_selectionnee)
    {
        $this->langue_selectionnee=$langue_selectionnee;
        return $this->langue_selectionnee;
    }

    protected function setLangueAbrege()
    {
       $this->langageCountryAbbreviated = self::setLangueSelectionnee(new LangueSelectionnee)->languageCountryAbbreviated();
    }

    private function setGestionUrlTitre(GestionUrlTitreInterface $gestion_url_titre)
    {
        $this->gestion_url_titre=$gestion_url_titre;
        return $this->gestion_url_titre;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new GestionUrlTitre);
    }

    public function getExplodeTitre()
    {
        return self::getGestionUrlTitre()->explodeTitre2();
    }

    public function getPartieTitre()
    {
        return self::getGestionUrlTitre()->partieTitre();
    }

    private function pluginParDefautPrepare()
    {
        if(empty(self::$plugins_defaut))
        {
            self::$plugins_defaut = self::getDbInstance()->prepare('SELECT plugins_id
                FROM plugins
            WHERE plugins_etat = :plugins_etat AND plugins_defaut=:plugins_defaut');
        }
        return self::$plugins_defaut;
    }

    protected function pluginParDefaut()
    {
        $plugins_defaut_prepare=self::pluginParDefautPrepare();

        $attributes = array(
            'plugins_etat'=>$this->status,
            'plugins_defaut'=>$this->default
            );

        $plugins_default = self::getDbInstance()->execute($plugins_defaut_prepare,$attributes);

        return $plugins_default;
    }

    protected function getPluginDefault()
    {
        $plugins_default = self::pluginParDefaut();
        foreach($plugins_default as $plugins)
        {
            return $plugins->plugins_id;
        }
    }

    private function verificationPluginsPrepare()
    {
        if(empty(self::$plugins_verif))
        {        
            self::$plugins_verif = self::getDbInstance()->prepare('SELECT plugins_id
            FROM plugins
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
            LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
            WHERE plugins_etat = :plugins_etat AND plugins_traduction_url=:plugins_traduction_url AND
            pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$plugins_verif;
    }

    public function verificationPluginsManager()
    {
        self::setLangueAbrege();
        $plugins_verif_prepare = self::verificationPluginsPrepare();

        $titre_explode=self::getExplodeTitre();

        $pli = 0;

        if(is_array($titre_explode))
        {
            foreach($titre_explode as $titre_explode_result)
            {
                $attributes = array(
                'plugins_etat'=>$this->status,
                'plugins_traduction_url'=>$titre_explode_result,
                'pays_langues_abrege'=>$this->langageCountryAbbreviated
                );
                $plugins_verif=self::getDbInstance()->execute($plugins_verif_prepare,$attributes);

                unset($titre_explode_result);

                $nb_total_plugins = self::getDbInstance()->rowCount($plugins_verif);

                if($nb_total_plugins >= 1)
                {
                    $pli = 1;

                    foreach($plugins_verif as $plugins_verif_d)
                    {
                        $tableau1[]=$plugins_verif_d->plugins_id;
                    }
                }
            }
            if(!empty($tableau1))
            {
            $plugin_id = end($tableau1);
            }
        }
        else
        {
            $attributes = array(
                'plugins_etat'=>$this->status,
                'plugins_traduction_url'=>$titre_explode,
                'pays_langues_abrege'=>$this->langageCountryAbbreviated
                );

            $plugins_verif=self::getDbInstance()->execute($plugins_verif_prepare,$attributes);

            $nb_total_plugins = self::getDbInstance()->rowCount($plugins_verif);
        }
        unset($titre_explode);
        unset($this->langageCountryAbbreviated);
        if($pli != 1)
        {
            if($nb_total_plugins != 0)
            {
                $i=0;

                foreach($plugins_verif as $plugins_verif_d)
                {
                    if($nb_total_plugins > 1)
                    {
                        if(empty($tableau_plugins[$plugins_verif_d->plugins_id]))
                        {
                            if($i==0)
                            {
                                $plugin_id = $plugins_verif_d->plugins_id;
                            }
                            else
                            {
                                $plugin_id .= ','.$plugins_verif_d->plugins_id.'';
                            }
                            $tableau_plugins[$plugins_verif_d->plugins_id] = 1;
                            $i++;
                        }
                    }
                    else
                    {
                        $plugin_id = $plugins_verif_d->plugins_id;
                    }
                }
            }
            else
            {
                $plugin_id=self::getPluginDefault();
            }
        }
        unset($tableau_plugins);
        unset($pli);

        return[$nb_total_plugins,$plugin_id];
    }
}