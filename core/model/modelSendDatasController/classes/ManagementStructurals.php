<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

class ManagementStructurals implements \Core\model\modelSendDatasController\interfaces\ManagementStructuralsInterfaces
{
    private $ManagementStructuralsFormateInterface;
    private $lastArray = [];
    private $arrayMethod = [];
    private static $array = [];
    private static $numberMethodsInsert = 0;
    private static $numberMethodsToInsert = 0;

    public function __construct(
            \Core\model\modelFormate\interfaces\ManagementStructuralsFormateInterface $ManagementStructuralsFormateInterface
    ) {
        $this->ManagementStructuralsFormateInterface = $ManagementStructuralsFormateInterface;
    }

    private function isInDbTrue(
            string $completePathClassesDb,
            string $completePathClasses,
            string $completePathInterfacesDb,
            string $completePathInterfaces
    ) {
        if ($completePathClassesDb === $completePathClasses && $completePathInterfacesDb === $completePathInterfaces) {
            return true;
        }
        return false;
    }

    private function deleteBadScannedDirectory(string $directoryClasses)
    {
        return array_diff(scandir("$_SERVER[DOCUMENT_ROOT]/$directoryClasses"), array('..', '.', 'index.html'));
    }

    private function isCoupleClassesInterfaces(
            $explodeInterfaces,
            $explodeClasses
    ) {
        return str_starts_with(
                $explodeInterfaces[0],
                $explodeClasses[0]
        );
    }

    private function isClass(int $subType): bool
    {
        if ($subType === 1) {
            return true;
        }
        return false;
    }

    private function isInterface(int $subType): bool
    {
        if ($subType === 2) {
            return true;
        }
        return false;
    }

    private function pathAndExtension($completePath)
    {
        return explode('.', $completePath);
    }

    private function pathNameSpace($pathCompleteExplode)
    {
        return str_replace('/', "\\", ucfirst($pathCompleteExplode));
    }

    public function interfacesClassesManagement(): array
    {
        $formateFolders = $this->ManagementStructuralsFormateInterface->formateFolders();
        foreach ($formateFolders as $key2 => $allFilesInDirectories) {
            if ($this->isClass($allFilesInDirectories["pluginSubType"]) === true) {
                $newArray = $allFilesInDirectories;
            } elseif ($this->isInterface($allFilesInDirectories["pluginSubType"]) === true) {
                $scannedDirectoryClasses = $this->deleteBadScannedDirectory($newArray["pathComplete"]);
                $classPluginId = $newArray['pluginId'];
                //ex plugins/website/controller/classes
                $classPath = $newArray['path'];
                //$classPluginFolder = $newArray['pluginFolder'];
                $scannedDirectoryInterfaces = $this->deleteBadScannedDirectory($allFilesInDirectories["pathComplete"]);
                //var_dump($scannedDirectoryInterfaces);
                foreach ($scannedDirectoryClasses as $key => $value) {
                    $explodeClasses = $this->pathAndExtension($value);
                    $pathComplete = "$newArray[pathComplete]/$value";
                    $pathCompleteExplode = $this->pathAndExtension($pathComplete);
                    $completePathClasses = $pathCompleteExplode[0];
                    $pathCompleteWithoutExtension = $this->pathNameSpace($pathCompleteExplode[0]);
                    if (empty($scannedDirectoryInterfaces[$key])) {
                        $interfacesName = null;
                        $interfacesPath = null;
                        $completePathInterfaces = null;
                        $interfacesNameSpace = null;
                        $rc1 = new \ReflectionClass($pathCompleteWithoutExtension);
                        if (!empty($rc1->getInterfaces())) {
                            $interfacesImplementedName = $rc1->getInterfaces();
                            $interfacesImplementedType = 1;
                            //echo "aucune correspondance pour $value mais des interfaces implémentées<br>";
                        } else {
                            $interfacesImplementedName = null;
                            $interfacesImplementedType = 2;
                            //echo "aucune correspondance pour $value et aucune interface implémentée<br>";
                        }
                    } else {

                        $explodeInterfaces = $this->pathAndExtension($scannedDirectoryInterfaces[$key]);
                        $interfacesName = $explodeInterfaces[0];
                        $interfacesImplementedName = $explodeInterfaces[0];
                        $interfacesImplementedType = 3;
                        $interfacesPath = "$allFilesInDirectories[path]";
                        $completePathInterfaces = ucfirst("$newArray[pathFolderPath]/$allFilesInDirectories[path]/$explodeInterfaces[0]");
                        $interfacesNameSpace = $this->pathNameSpace($completePathInterfaces);
                        $arrayDb = $this->ManagementStructuralsFormateInterface->searchClassesInterfacsDb(
                                $explodeClasses[0],
                                $classPath,
                                $explodeInterfaces[0],
                                $allFilesInDirectories["path"],
                                $classPluginId
                        );
                    }
                    $this->lastArray[] = [
                        "classesName" => $explodeClasses[0],
                        "classesPath" => $classPath,
                        "classesPathComplete" => $pathComplete,
                        "classesPathNameSpace" => $pathCompleteWithoutExtension,
                        "interfacesName" => $interfacesName,
                        "interfacesPath" => $interfacesPath,
                        "interfacesPathComplete" => $completePathInterfaces,
                        "interfacesPathNameSpace" => $interfacesNameSpace,
                        "interfacesImplementedName" => $interfacesImplementedName,
                        "interfacesImplementedType" => $interfacesImplementedType,
                        "pluginId" => $classPluginId,
                        "pluginFolder" => $newArray['pluginFolder'],
                        "pluginPath" => $newArray['pluginPath'],
                        "countDb" => $arrayDb[0]['count'],
                    ];
                }
                unset($newArray);
            }
        }
        return $this->lastArray;
    }

    public function insertInterfacesClasses(
            string $classesName,
            string $classesPath,
            string $interfacesName,
            string $interfacesPath,
            $pluginId
    ) {
        $count = $this->ManagementStructuralsFormateInterface->insertInterfacesClasses(
                $classesName,
                $classesPath,
                $interfacesName,
                $interfacesPath,
                $pluginId
        );
        return $count;
    }

    private function isReservedWordsMethod($data)
    {
        $array = [
            "index",
            "show",
            "root",
            "rooting"
        ];

        if (in_array($data, $array)) {
            return true;
        } else {
            foreach ($array as $valueArray) {
                if (preg_match("/$valueArray/i", $data)) {
                    return true;
                }
            }
            return false;
        }
    }

    private function str_starts_with(
            string $haystack,
            string $needle
    ): bool {
        try {
            if (str_starts_with($haystack, $needle)) {
                return true;
            }
            return false;
        } catch (\TypeError $e) {
            return false;
        }
    }

    private function notSetter(
            $haystack,
            $needle = 'set'
    ) {
        try {
            if ($this->str_starts_with($haystack, $needle) === false) {
                return true;
            }
            return false;
        } catch (\TypeError $e) {
            return null;
        }
    }

    private function notGetter(
            $haystack,
            $needle = 'get'
    ) {
        try {
            if ($this->str_starts_with($haystack, $needle) === false) {
                return true;
            }
            return false;
        } catch (\TypeError $e) {
            return null;
        }
    }

    private function notConstruct(
            $haystack,
            $needle = '__construct'
    ) {
        try {
            if ($this->str_starts_with($haystack, $needle) === false) {
                return true;
            }
            return false;
        } catch (\TypeError $e) {
            return null;
        }
    }

    private function isValidMethod($haystack)
    {
        if (($this->notSetter($haystack) === true) && ($this->notGetter($haystack) === true) && ($this->notConstruct($haystack) === true)) {
            return true;
        } elseif (($this->notSetter($haystack) === false) OR ($this->notGetter($haystack) === false) OR ($this->notConstruct($haystack) === false)) {
            return false;
        } else {
            return null;
        }
    }

    public function managementMethod()
    {
        $allClasses = $this->ManagementStructuralsFormateInterface->allClassesFormate();
        foreach ($allClasses as $classValue) {
            $class = new \ReflectionClass($classValue['ClassNameSpace']);
            $methods = $class->getMethods(\ReflectionMethod::IS_PUBLIC);
            foreach ($methods as $method) {
                $methodName = $this->isValidMethod($method->getName());
                if ($methodName === true) {
                    $isPresentMethodDb = $this->ManagementStructuralsFormateInterface->methodCheck(
                            $method->getName(),
                            $classValue['pluginId'],
                            $classValue['interfacesId']
                    );
                    if ($isPresentMethodDb === false) {
                        if ($this->isReservedWordsMethod($method->getName()) === true) {
                            $status = true;
                        } else {
                            $status = false;
                        }
                        $this->arrayMethod[] = [
                            "methodName" => $method->getName(),
                            "classNameSpace" => $classValue['ClassNameSpace'],
                            "className" => $classValue['ClassName'],
                            "interfacesId" => $classValue['interfacesId'],
                            "pluginId" => $classValue['pluginId'],
                            "methodAutomate" => $status
                        ];
                    }
                } elseif ($methodName === null) {
                    return null;
                }
            }
        }
        return $this->arrayMethod;
    }

    public function insertMethods($method)
    {
        if (empty(self::$array) && empty(self::$numberMethodsInsert) && empty(self::$numberMethodsToInsert)) {
            $methodsListing = $this->ManagementStructuralsFormateInterface->formMethodValues($method);
            $methodNameArray = [];
            $classNameArray = [];
            $methodPluginId = [];
            $methodInterfaces = [];
            foreach ($methodsListing as $methodListing) {
                $isPresentMethodDb = $this->ManagementStructuralsFormateInterface->methodCheck(
                        $methodListing["methodName"],
                        $methodListing["methodPluginId"],
                        $methodListing["methodInterfacesId"],
                );
                if ($isPresentMethodDb === false) {
                    self::$numberMethodsToInsert++;
                    //return true;
                    $insertMethod = $this->ManagementStructuralsFormateInterface->insertMethod(
                            $methodListing["methodName"],
                            $methodListing["methodPluginId"],
                            $methodListing["methodInterfacesId"],
                    );
                    foreach ($insertMethod as $valuesMethod) {
                        if ((!in_array($methodListing["methodName"], $methodNameArray)) &&
                                (!in_array($methodListing["methodName"], $methodNameArray)) &&
                                (!in_array($methodListing["methodName"], $methodNameArray)) &&
                                (!in_array($methodListing["methodName"], $methodNameArray))) {
                            $methodNameArray[] = $methodListing["methodName"];
                            $classNameArray[] = $methodListing["className"];
                            $methodPluginId[] = $methodListing["methodPluginId"];
                            $methodInterfaces[] = $methodListing["methodInterfacesId"];

                            if ($valuesMethod["count"] === true) {
                                self::$numberMethodsInsert++;
                                $status = true;
                            } else {
                                $status = false;
                            }
                            self::$array[] = [
                                "status" => $status,
                                "methodName" => $methodListing["methodName"],
                                "className" => $methodListing["className"],
                            ];
                        }
                    }
                }
            }
        }
        return [self::$array, self::$numberMethodsInsert, self::$numberMethodsToInsert];
    }

    public function insertMethodsSArray($method)
    {
        return $this->insertMethods($method)[0];
    }

    public function insertMethodsNumberInsert($method)
    {
        return $this->insertMethods($method)[1];
    }

    public function insertMethodsNumberToInsert($method)
    {
        return $this->insertMethods($method)[2];
    }
    
    public function typesSlugGroup($countryLanguage)
    {
        return $this->ManagementStructuralsFormateInterface->typesSlugGroup($countryLanguage);
    }
}