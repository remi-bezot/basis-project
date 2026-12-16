<?php

namespace Core\model\modelSendDatasController\classes;

class UrlFormate implements \Core\model\modelSendDatasController\interfaces\UrlFormateInterfaces
{
    private $countryLanguage;
    private $settersValuesManagerInterface;
    private $pluginsInterface;
    private $ManagementUrlTitleInterface;
    private $ClassesNamespace;
    private $ManagementUrlInterface;
    private $RootingManagerInterface;
    private int $i = 0;
    private string $group = "";
    private string $groupPageName = "";
    private int $groupPageId = 0;
    private string $slugName = "";
    private int $slugId = 0;
    private static $createGroupPageSlug;

    public function __construct(
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlTitleInterface,
            \Core\model\modelManager\interfaces\RootingManagerInterface $RootingManagerInterface,
            ClassesNamespace $ClassesNamespace,
            \Core\model\modelSendDatasController\interfaces\PluginsInterface $pluginsInterface,
            \Core\model\modelManager\interfaces\settersValuesManagerInterface $settersValuesManagerInterface,
            \Core\model\modelSendDatasController\interfaces\CountryLanguageInterface $countryLanguage
    ) {
        $this->ManagementUrlInterface = $ManagementUrlInterface;
        $this->RootingManagerInterface = $RootingManagerInterface;
        $this->ClassesNamespace = $ClassesNamespace;
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
        $this->pluginsInterface = $pluginsInterface;
        $this->settersValuesManagerInterface = $settersValuesManagerInterface;
        $this->countryLanguage = $countryLanguage;
    }

    public function titlePartWithoutBeginEndSlash($string)
    {
        return trim($string, '/');
    }

    public function createGroupPageSlug($countryLanguage)
    {
        $type = 0;
        $slugGroupNameString = "";
        $metaDataTitle = "";
        $metaDataDescription = "";
        $structuralDatasId = "";
        if ($this->ManagementUrlTitleInterface->isHomePage($countryLanguage) === true) {
            $groupPagesDatas = $this->settersValuesManagerInterface->settersValuesPageManager("", "", $countryLanguage, 1);
            //$groupPagesDatas = $this->settersValuesManagerInterface->settersValuesHomePageManager($countryLanguage);
            //var_dump($setters);
            //$groupPagesDatas = $this->RootingManagerInterface->slugGroupPagesSearchManager("", $countryLanguage);
            foreach ($groupPagesDatas as $datas) {
                $type = $datas->slug_group_type;
                $this->groupPageId = $datas->slug_group_id;
                $metaDataTitle = $datas->meta_datas_title;
                $metaDataDescription = $datas->meta_datas_description;
                $structuralDatasId = $datas->structural_datas_id;
            }
        } else {
            $params = $this->ManagementUrlInterface->groupPagePart($countryLanguage);
            $groupPagesDatas = null;
            //$groupPagesDatas = $this->RootingManagerInterface->slugGroupPagesSearchManager($params, $countryLanguage);
            //var_dump($groupPagesDatas);
            if (!empty($groupPagesDatas)) {
                foreach ($groupPagesDatas as $datas) {
                    $type = $datas->slug_group_type;
                    $this->groupPageName = $datas->slug_group_name;
                    $this->groupPageId = $datas->slug_group_id;
                    $slugGroupNameString = $datas->slug_group_name;
                    $metaDataTitle = $datas->meta_datas_title;
                    $metaDataDescription = $datas->meta_datas_description;
                    $structuralDatasId = $datas->structural_datas_id;
                }
            } else {
                $separator = "/";
                $arraySlugGroup = explode($separator, $params);

                unset($params);
                unset($separator);
                $countSlugGroup = count($arraySlugGroup);
                if ($countSlugGroup === 1) {
                    unset($countSlugGroup);
                    $groupPageSlug = $arraySlugGroup[0];
                    $groupPagesDatas = $this->settersValuesManagerInterface->settersValuesPageManager($groupPageSlug, "", $countryLanguage, 2);
                    if (!empty($groupPagesDatas)) {
                        foreach ($groupPagesDatas as $datas) {
                            $this->groupPageName = $datas->slug_group_name;
                            $this->groupPageId = $datas->slug_group_id;
                            $type = $datas->slug_group_type;
                            $slugGroupNameString = $datas->slug_group_name;
                            $metaDataTitle = $datas->meta_datas_title;
                            $metaDataDescription = $datas->meta_datas_description;
                            $structuralDatasId = $datas->structural_datas_id;
                        }
                    } elseif (empty($groupPagesDatas)) {
                        unset($groupPagesDatas);
                        $groupPagesDatas = $this->settersValuesManagerInterface->settersValuesPageManager($this->groupPageName, $groupPageSlug, $countryLanguage, 3);
                        if (!empty($groupPagesDatas)) {
                            foreach ($groupPagesDatas as $datas) {
                                $this->slugName = $datas->slug_name;
                                $this->slugId = $datas->slug_id;
                                $type = $datas->slug_group_type;
                                $metaDataTitle = $datas->meta_datas_title;
                                $metaDataDescription = $datas->meta_datas_description;
                                $structuralDatasId = $datas->structural_datas_id;
                            }
                        }
                    }
                } else {
                    $slug = implode("", array_splice($arraySlugGroup, -1));
                    $groupPages = implode("/", $arraySlugGroup);
                    //$groupPagesDatas = $this->RootingManagerInterface->createSlugGroupPagesSearchManager($groupPages, $countryLanguage, $last);
                    $groupPagesDatas = $this->settersValuesManagerInterface->settersValuesPageManager($groupPages, $slug, $countryLanguage, 3);
                    //var_dump($groupPagesDatas);
                    if (!empty($groupPagesDatas)) {
                        foreach ($groupPagesDatas as $datas) {
                            //var_dump($datas->slug_group_type);
                            $type = $datas->slug_group_type;
                            $this->groupPageName = $datas->slug_group_name;
                            $this->slugName = $datas->slug_name;
                            $this->slugId = $datas->slug_id;
                            $slugGroupNameString = implode(",", $arraySlugGroup);
                            $metaDataTitle = $datas->meta_datas_title;
                            $metaDataDescription = $datas->meta_datas_description;
                            $structuralDatasId = $datas->structural_datas_id;
                        }
                    }
                }
            }
        }
        $newArray["slugGroupPagesInformations"] = [
            "groupPageType" => $type,
            "groupPageName" => htmlspecialchars($this->groupPageName),
            "groupPageNameString" => htmlspecialchars($slugGroupNameString),
            "groupPageId" => $this->groupPageId,
            "slugName" => htmlspecialchars($this->slugName),
            "slugId" => $this->slugId,
            "metaDataTitle" => $metaDataTitle,
            "metaDataDescription" => $metaDataDescription,
            "structuralDatasId" => $structuralDatasId,
        ];
        return $newArray;
    }

    public function settersValues()
    {
        $countryLanguage = $this->countryLanguage->countryLanguageAbbreviated();

        if (empty(self::$createGroupPageSlug)) {
            self::$createGroupPageSlug = $createGroupPageSlug = $this->createGroupPageSlug($countryLanguage);
        }
        $createGroupPageSlug = self::$createGroupPageSlug;
        $pluginsEverytimeString = $this->pluginsInterface->pluginsEverytimeIdString();
        $slugGroupNameArray = $createGroupPageSlug["slugGroupPagesInformations"]["groupPageName"];
        $slugGroupNameString = $createGroupPageSlug["slugGroupPagesInformations"]["groupPageNameString"];
        if ($this->ManagementUrlTitleInterface->isHomePage($countryLanguage) === true) {
            //$currentPluginsManager = $this->pluginsInterface->currentPluginsHome($countryLanguage);
            $currentPluginsId = $this->pluginsInterface->currentPluginsHomeId($countryLanguage);
            $currentPluginsIdString = $this->pluginsInterface->currentPluginsHomeString($countryLanguage);
        } else {
            $currentPluginsId = $this->pluginsInterface->currentPluginsId($countryLanguage, $slugGroupNameString);
            $currentPluginsIdString = $this->pluginsInterface->currentPluginsString($countryLanguage, $slugGroupNameString);
        }
        $allPluginsIdString = $this->pluginsInterface->allPluginsIdString($countryLanguage, $slugGroupNameString);
        $allPluginsIdArray = $this->pluginsInterface->allPluginsIdArray($countryLanguage, $slugGroupNameString);
        $arraySettersValues["settersValues"] = [
            "countryLanguage" => $countryLanguage,
            "pluginsEverytime" => $pluginsEverytimeString,
            "currentPluginsId" => $currentPluginsId,
            "currentPluginsIdString" => $currentPluginsIdString,
            "allPluginsIdArray" => $allPluginsIdArray,
            "allPluginsIdString" => $allPluginsIdString,
        ];
        unset($countryLanguage);
        unset($pluginsEverytimeString);
        unset($slugGroupNameArray);
        //unset($currentPluginsManager);
        unset($slugGroupNameString);
        foreach ($createGroupPageSlug["slugGroupPagesInformations"] as $key => $value) {
            $arraySettersValues["settersValues"][$key] = $value;
        }
        return $arraySettersValues;
    }

    public function groupPages()
    {
        $countryLanguage = $this->countryLanguage->countryLanguageAbbreviated();
        $array = [];
        //si pas accueil mais une page requete suivante :
        if (!$this->ManagementUrlTitleInterface->isHomePage($countryLanguage) === true) {
            $type = 3;

            if ($this->ManagementUrlInterface->hasQueryParams() === true) {
                $params = $this->ManagementUrlInterface->groupPagePart($countryLanguage);
                $separator = "/";
                $arraySlugGroup = explode($separator, $params);
                $count = count($arraySlugGroup);

                if ($count === 1) {
                    $this->group = $params;
                    $type = 2;
                    //recherche dans groupPage si rien recherche dans slugs_groups type 3 (pages)
                    $groupPagesDatas = $this->RootingManagerInterface->groupPagesSearchManager($this->group, $countryLanguage, $type);
                    if (empty($groupPagesDatas)) {
                        $type = 2;
                        $groupPagesDatas = $this->RootingManagerInterface->slugGroupSearchManager($this->group, $countryLanguage, $type);
                    }
                } else {

                    $last = implode("", array_splice($arraySlugGroup, -1));
                    $groupPages = implode("/", $arraySlugGroup);
                    $groupPagesDatas = $this->RootingManagerInterface->createSlugGroupPagesSearchManager($groupPages, $countryLanguage, $last);
                    //$groupPagesDatas = $this->RootingManagerInterface->slugGroupManager($groupPages, $last, $countryLanguage, $type);
                }
            }
        } else {
            $type = 1;
            $groupPagesDatas = $this->RootingManagerInterface->homeManager($this->group, $countryLanguage, $type);
        }
        //var_dump($groupPagesDatas);
        if (!empty($groupPagesDatas)) {
            unset($type);
            foreach ($groupPagesDatas as $datas) {
                unset($groupPagesDatas);
                $array[$this->i]["pluginId"] = $datas->plugins_id;
                $array[$this->i]["pluginPath"] = $datas->plugins_path;
                $array[$this->i]["pluginFolder"] = $datas->plugins_dossier;
                $array[$this->i]["controllerPath"] = $datas->controller_listing_path;
                $array[$this->i]["controllerName"] = $datas->controller_listing_name;
                if (empty($array[$this->i]["pluginPath"])) {
                    $pluginRoot = $array[$this->i]["pluginFolder"];
                } else {
                    $pluginRoot = '' . $array[$this->i]["pluginPath"] . '/' . $array[$this->i]["pluginFolder"] . '';
                }
                $array[$this->i]["controllerCompletePath"] = '' . $pluginRoot . '/' . $array[$this->i]["controllerPath"] . '/' . $array[$this->i]["controllerName"] . '';
                $array[$this->i]["controllerCompletePathFormate"] = $this->ClassesNamespace->formatNameSpace($array[$this->i]["controllerCompletePath"]);
                $array[$this->i]["method"] = $datas->method_listing_name;
                if (!empty($datas->plugins_traduction_url)) {
                    $url = "$countryLanguage/$datas->plugins_traduction_url/";
                } elseif (!empty($datas->slug_group_name)) {
                    $url = "$countryLanguage/$datas->slug_group_name/";
                } else {
                    $url = "$countryLanguage/";
                }

                $array[$this->i]["values"]["rootForm"] = "$url";
                $this->i++;
            }
            //var_dump($array);
            return $array;
        } else {
            echo'erreurPage';
        }
    }

    public function path()
    {
        return $this->settersValues();
    }

    public function settersMerge($values = null)
    {
        $array = $this->path();
        if (!empty($_GET)) {
            foreach ($_GET as $keyGet => $get) {
                if (!array_key_exists($get, $array["settersValues"])) {
                    $array["settersValues"][$keyGet] = htmlspecialchars($get);
                }
            }
        }
        if (!empty($_POST)) {
            foreach ($_POST as $keyPost => $post) {
                if (is_array($post)) {
                    foreach ($post as $keyPostString=>$postString) {
                        $post[$keyPostString] = htmlspecialchars($postString);
                        //var_dump($post);
                    }
                    if (!array_key_exists($keyPost, $array["settersValues"])) {
                    $array["settersValues"][$keyPost] = $post;
                    }
                } else {
                    if (!array_key_exists($keyPost, $array["settersValues"])) {
                        $array["settersValues"][$keyPost] = htmlspecialchars($post);
                    }
                }
            }
        }
        //var_dump($array);
        if (!empty($values)) {
            //var_dump($values);
            foreach ($values as $keyValues => $postValues) {
                if (is_array($postValues)) {
                    foreach ($postValues as $keyPostValuesString=>$postValuesString) {
                        $postValues[$keyPostValuesString] = htmlspecialchars($postValuesString);
                    }
                    if (!array_key_exists($keyValues, $array["settersValues"])) {
                    $array["settersValues"][$keyValues] = $postValues;
                    }
                } else {
                    if (!array_key_exists($keyValues, $array["settersValues"])) {
                        $array["settersValues"][$keyValues] = htmlspecialchars($postValues);
                    }
                }
            }
        }
        if (!empty($_COOKIE)) {
            foreach ($_COOKIE as $keyCookie => $cookie) {
                if (!array_key_exists($cookie, $array["settersValues"])) {
                    $array["settersValues"][$keyCookie] = htmlspecialchars($cookie);
                }
            }
        }
        if (!empty($_SESSION)) {
            foreach ($_SESSION as $keySession => $session) {
                if (!array_key_exists($session, $array["settersValues"])) {
                    $array["settersValues"][$keySession] = htmlspecialchars($session);
                }
            }
        }
        return $array;
    }
}