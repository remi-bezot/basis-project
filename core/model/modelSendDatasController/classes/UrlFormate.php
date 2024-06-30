<?php

namespace Core\model\modelSendDatasController\classes;

class UrlFormate implements \Core\model\modelSendDatasController\interfaces\UrlFormateInterfaces
{
    private $ManagementUrlTitleInterface;
    private $ClassesNamespace;
    private $ManagementUrlInterface;
    private $RootingManagerInterface;

    public function __construct(
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface $ManagementUrlTitleInterface,
            \Core\model\modelManager\interfaces\RootingManagerInterface $RootingManagerInterface,
            ClassesNamespace $ClassesNamespace
    )
    {
        $this->ManagementUrlInterface = $ManagementUrlInterface;
        $this->RootingManagerInterface = $RootingManagerInterface;
        $this->ClassesNamespace = $ClassesNamespace;
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
    }

    public function titlePartWithoutBeginEndSlash($string)
    {
        return trim($string, '/');
    }

    public function countryLanguage()
    {
        $array = array("fr-FR", "fr-EN");
        //$this->explodeTitlePartWithoutEndSlash();
        $configLangue = 1;
        if ($configLangue == 1) {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
            }
        } else {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
            }
        }
        return $this->defaultCountryLanguage();
    }

    public function groupPages()
    {
        $group = "";
        $slug = "";
        $array = [];
        //si pas accueil mais une page requete suivante :
        if(!$this->ManagementUrlTitleInterface->isHomePage())
        {
        
        $type = 2;
        if ($this->ManagementUrlInterface->hasQueryParams() === true) {
            $params = $this->ManagementUrlInterface->params();
            var_dump($params);
            if(!empty($params["slugGroup"]))
            {
                $test = $this->RootingManagerInterface->slugGroupSearchManager($params["slugGroup"], "fr-FR",$type);
                var_dump($test);
                //recherche dans slugs si rien recherche dans slugs_groups type 2 (pages)
            }
            else
            {
            
            if (!empty($params["group"])) {
                $group = $params["group"];
            }
            if (!empty($params["slug"])) {
                $slug = $params["slug"];
            }
            }
        }
        $groupPages = $this->RootingManagerInterface->slugGroupSearchManager($group, "fr-FR",$type);
        var_dump($groupPages);
        }
        else
        {
            $type = 1;
            $groupPages = $this->RootingManagerInterface->homeManager($group, "fr-FR",$type);
            var_dump($groupPages);
        }
        /*
        foreach ($groupPages as $datas) {
            $array["groupPagesId"] = $datas->slug_id;
        }
        */
        //si page accueil requete suivante :
        return $array;
    }

    private function createSlug($arrayAll = null)
    {
        $arraySlug = [];
        if (!empty($_POST)) {
            foreach ($_POST as $keyPost => $postValues) {
                $arraySlug[$keyPost] = $postValues;
            }
        }
        if (!empty($arrayAll)) {
            foreach ($arrayAll as $keyArrayAll => $postArrayAllValues) {
                $arraySlug[$keyArrayAll] = $postArrayAllValues;
            }
        }
        return $arraySlug;
    }

    private function createAllSlug($params)
    {
        if (!empty($params['url_part'])) {
            $uri = $this->ManagementUrlInterface->titlePartWithoutBeginEndSlash($params['url_part']);
            return $this->ManagementUrlInterface->explodeTitlePartWithoutBeginEndSlash($uri);
        } else {
            return "";
        }
    }

    private function createSlugsReturn($params)
    {
        $number = $this->numberSlugs($params);
        if ($number === 0) {
            $array["groupName"] = "";
            $array["slugName"] = "";
        } else {
            $slug = $this->createAllSlug($params);
            if ($number === 1) {
                $array["groupName"] = implode("", $slug);
                $array["slugName"] = "";
            }
            if ($number > 1) {
                $lastKey = array_key_last($slug);
                $array["groupName"] = implode("/", array_slice($slug, 0, $lastKey));
                $array["slugName"] = implode("", array_slice($slug, $lastKey));
            }
        }
        return $array;
    }

    private function numberSlugs($params)
    {
        $slug = $this->createAllSlug($params);
        if (is_array($slug)) {
            return count($slug);
        }
        if ($slug === "") {
            return 0;
        }
        if ($slug !== "") {
            return 1;
        }
    }

    private function realSlug()
    {
        $groupName = "pages";
        $countryLanguage = "fr-FR";
        $slugName = "equipe";
        $slug = [];
        foreach ($this->RootingManagerInterface->slugManager($groupName, $countryLanguage, $slugName) as $datas) {
            $slug['pluginId'] = $datas->plugins_id;
            $slug['countryLanguage'] = $datas->pays_langues_abrege;
            $slug['slugText'] = $datas->slug_name;
        }
        return $slug;
    }

    public function path()
    {
        print_r($this->groupPages());
        if ($this->ManagementUrlInterface->hasQueryParams() === true) {
            $params = $this->ManagementUrlInterface->params();
            if (!empty($params['country_language'])) {
                $array['country_language'] = $params['country_language'];
            } else {
                $array['country_language'] = "fr-FR";
            }
            $slug = $this->createSlugsReturn($params);
            //print_r($slug);
            $uri = $this->createAllSlug($params);
            $test = $this->numberSlugs($params);
            //var_dump($test);
            if (!empty($this->RootingManagerInterface->rootingManager($slug, $array['country_language']))) {
                foreach ($this->RootingManagerInterface->rootingManager($slug, $array['country_language']) as $value) {
                    if (!empty($value->plugins_path)) {
                        $pluginFolderName = ucfirst($value->plugins_path);
                    } else {
                        $pluginFolderName = "";
                    }
                    $namespaceController[] = $this->ClassesNamespace->formatNameSpace("$pluginFolderName/$value->plugins_dossier/$value->controller_listing_path/$value->controller_listing_name");
                    $method[] = $value->method_listing_name;
                    //$slug[] = "";
                }
            } else {
                $namespaceController = "";
                $method = "";
            }
            $arrayAll = [
                "countryLanguage" => $array['country_language'],
                "url" => $slug['slugName']
            ];
            //print_r($namespaceController);
            $array["controller"] = $namespaceController;
            $array["method"] = $method;
            $array["slug"] = $this->createSlug($arrayAll);

            return $array;
        }
    }
}