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

    public function groupPages()
    {
        $countryLanguage = $this->ManagementUrlInterface->countryLanguage();
        $group = "";
        $slug = "";
        $array = [];
        //si pas accueil mais une page requete suivante :
        if (!$this->ManagementUrlTitleInterface->isHomePage()) {
            $type = 2;
            if ($this->ManagementUrlInterface->hasQueryParams() === true) {
                $params = $this->ManagementUrlInterface->slugPart();
                //var_dump($params);
                if (!empty($params["slugGroup"])) {
                    //$test = $this->RootingManagerInterface->slugGroupSearchManager($params["slugGroup"], $countryLanguage, $type);
                    //var_dump($test);
                    $group = $params["slugGroup"];
                    //$array['slug'] = $params["slug"];
                    //recherche dans slugs si rien recherche dans slugs_groups type 2 (pages)
                } else {

                    if (!empty($params["group"])) {
                        $group = $params["group"];
                        $array['groupPage'] = $params["group"];
                    }
                    if (!empty($params["slug"])) {
                        $slug = $params["slug"];
                        $array['slug'] = $params["slug"];
                    }
                }
            }
            //$groupPages = $this->RootingManagerInterface->slugGroupSearchManager($group, $countryLanguage, $type);
            $groupPagesDatas = $this->RootingManagerInterface->groupPagesSearchManager($group, $countryLanguage, $type);
            if(!empty($groupPagesDatas))
            {
                $array['groupPage'] = $group;
                $array['slug'] = "";
            }
            else
            {
                $groupPagesDatas = $this->RootingManagerInterface->slugGroupSearchManager($group, $countryLanguage, $type);
            }
            var_dump($groupPagesDatas);
        } else {
            $type = 1;
            $groupPagesDatas = $this->RootingManagerInterface->homeManager($group, $countryLanguage, $type);
        }
        if (!empty($groupPagesDatas)) {
            foreach ($groupPagesDatas as $datas) {
                $array["pluginId"] = $datas->plugins_id;
                $array["pluginPath"] = $datas->plugins_path;
                $array["pluginFolder"] = $datas->plugins_dossier;
                $array["controllerPath"] = $datas->controller_listing_path;
                $array["controllerName"] = $datas->controller_listing_name;
                $array["controllerCompletePath"] = '' . $datas->plugins_path . '/' . $datas->plugins_dossier . '/' . $datas->controller_listing_path . '/' . $datas->controller_listing_name . '';
                $array["controllerCompletePathFormate"] = $this->ClassesNamespace->formatNameSpace($array["controllerCompletePath"]);
            }
            //print_r($array);
            return $array;
        } else {
            echo'erreurPage';
        }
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

    public function path()
    {
        var_dump($this->groupPages());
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