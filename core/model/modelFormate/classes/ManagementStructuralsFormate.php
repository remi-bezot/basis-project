<?php

namespace Core\model\modelFormate\classes;

class ManagementStructuralsFormate implements \Core\model\modelFormate\interfaces\ManagementStructuralsFormateInterface
{
    private $ManagementStructuralsCheckInterface;
    private $ManagementStructuralManagerInterface;
    private array $arrayFolders = [];
    private array $arrayDb = [];
    private array $arrayInterfacesClasses = [];
    private array $arrayAllClasses = [];
    private $arrayMethod = [];

    public function __construct(
            \Core\model\modelManager\interfaces\ManagementStructuralsManagerInterface $ManagementStructuralManagerInterface,
            \Core\model\modelCheckDatas\interfaces\ManagementStructuralsCheckInterface $ManagementStructuralsCheckInterface
    ) {
        $this->ManagementStructuralManagerInterface = $ManagementStructuralManagerInterface;
        $this->ManagementStructuralsCheckInterface = $ManagementStructuralsCheckInterface;
    }

    private function pathNameSpace($pathCompleteExplode)
    {
        return str_replace(
                '/',
                "\\",
                ucfirst($pathCompleteExplode)
        );
    }

    public function formateFolders(): array
    {
        $datas = $this->ManagementStructuralManagerInterface->interfacesClassesExecute();
        foreach ($datas as $key => $value) {
            if (empty($value->plugins_path)) {
                $path = "$value->plugins_dossier";
            } else {
                $path = "$value->plugins_path/$value->plugins_dossier";
            }
            /*
              path => default_folders_path => controller/classes
              pluginFolder => plugins_dossier => website
              pluginPath => plugins_path => plugins
              pluginId => plugins_id => 1
              pluginSubType => default_folders_sub_type => 1
             */
            $this->arrayFolders[] = [
                "path" => "$value->default_folders_path",
                "pathFolderPath" => $path,
                "pathComplete" => "$path/$value->default_folders_path",
                "pluginFolder" => $value->plugins_dossier,
                "pluginPath" => $value->plugins_path,
                "pluginId" => $value->plugins_id,
                "pluginSubType" => $value->default_folders_sub_type,
            ];
        }
        return $this->arrayFolders;
    }

    public function searchClassesInterfacsDb(
            string $controllerListingName,
            string $controllerListingPath,
            string $interfacesListingName,
            string $interfacesListingPath,
            $pluginsId
    ): array {
        $allDatas = $this->ManagementStructuralManagerInterface->interfacesClassesDbExecute(
                $controllerListingName,
                $controllerListingPath,
                $interfacesListingName,
                $interfacesListingPath,
                $pluginsId
        );
        $this->arrayDb[] = [
            "count" => $allDatas,
        ];
        return $this->arrayDb;
    }

    public function insertInterfacesClasses(
            $controllerListingName,
            $controllerListingPath,
            $interfacesListingName,
            $interfacesListingPath,
            $pluginsId
    ): array {
        $datas = $this->ManagementStructuralManagerInterface->insertInterfacesClasses(
                $controllerListingName,
                $controllerListingPath,
                $interfacesListingName,
                $interfacesListingPath,
                $pluginsId
        );
        if (!empty($datas)) {
            $count = 1;
        } else {
            $count = 0;
        }
        $this->arrayInterfacesClasses[] = [
            "count" => $count,
        ];
        return $this->arrayInterfacesClasses;
    }

    public function allClassesFormate(): array
    {
        $allClassesFormate = $this->ManagementStructuralManagerInterface->selectAllClassesExecute();
        foreach ($allClassesFormate as $datas) {
            if (empty($datas->plugins_path)) {
                $path = "$datas->plugins_dossier";
            } else {
                $path = "$datas->plugins_path/$datas->plugins_dossier";
            }
            $this->arrayAllClasses[] = [
                "pathFolderPath" => $path,
                "pluginFolder" => $datas->plugins_dossier,
                "pluginPath" => $datas->plugins_path,
                "pluginId" => $datas->plugins_id,
                "ClassNameSpace" => $this->pathNameSpace(ucfirst("$path/$datas->controller_listing_path/$datas->controller_listing_name")),
                "ClassName" => "$path/$datas->controller_listing_path/$datas->controller_listing_name",
                "interfacesId" => $datas->interfaces_listing_id,
            ];
        }
        return $this->arrayAllClasses;
    }

    public function methodCheck(
            string $name,
            $pluginId,
            $interfaceId
    ): bool {
        $methodCheck = $this->ManagementStructuralManagerInterface->methodDbChecKExecute(
                $name,
                $pluginId,
                $interfaceId
        );
        if ($methodCheck !== null) {
            return true;
        }
        return false;
    }

    public function formMethodValues($methods)
    {
        foreach ($methods as $method) {
            //var_dump($method);
            $explodeMethods = explode(',', $method);
            $array[] = [
                "methodName" => $explodeMethods[0],
                "methodPluginId" => $explodeMethods[1],
                "methodInterfacesId" => $explodeMethods[2],
                "className" => $explodeMethods[3],
            ];
        }
        return $array;
    }

    public function insertMethod(
            $methodListingName,
            $methodListingPlugin,
            $methodListingInterface
    ): array {
        $datas = $this->ManagementStructuralManagerInterface->insertMethodExecute(
                $methodListingName,
                $methodListingPlugin,
                $methodListingInterface
        );
        if ($datas !== null) {
            $count = true;
        } else {
            $count = false;
        }
        $this->arrayMethod[] = [
            "count" => $count,
        ];
        return $this->arrayMethod;
    }
    
    public function typesSlugGroup($countryLanguage)
    {
        $datas = $this->ManagementStructuralManagerInterface->typesSlugGroupManager($countryLanguage);
        foreach($datas as $data)
        {
            $array[] = [
                "typeName"=>$data->pages_type_translation_words,
                "typeId"=>$data->pages_type_translation_pages_type
            ];
        }
        return $array;
    }
}