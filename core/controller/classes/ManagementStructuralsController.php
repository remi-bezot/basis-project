<?php

namespace Core\controller\classes;

class ManagementStructuralsController implements \Core\controller\interfaces\ManagementStructuralsControllerInterfaces
{
    private $PluginsManagementControllerInterface;
    private $countriesLanguagesControllerInterfaces;
    private $ManagementStructuralsDatas;
    private $ManagementStructuralsViewInterface;
    private $rootForm;
    private $method;
    private $countryAbbreviatedSelected;
    private $lnguageAbbreviatedSelected;
    private $countryLanguage;

    public function __construct(
            \Core\views\interfaces\ManagementStructuralsViewInterface $ManagementStructuralsViewInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementStructuralsInterfaces $ManagementStructuralsDatas,
            \Core\controller\interfaces\countriesLanguagesControllerInterfaces $countriesLanguagesControllerInterfaces,
            \Core\controller\interfaces\PluginsManagementControllerInterface $PluginsManagementControllerInterface
    ) {

        $this->ManagementStructuralsViewInterface = $ManagementStructuralsViewInterface;
        $this->ManagementStructuralsDatas = $ManagementStructuralsDatas;
        $this->countriesLanguagesControllerInterfaces = $countriesLanguagesControllerInterfaces;
        $this->PluginsManagementControllerInterface = $PluginsManagementControllerInterface;
    }

    public function setRootForm(string $rootForm)
    {
        $this->rootForm = $rootForm;
    }

    public function setMethod($method)
    {
        $this->method = $method;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function setCountryAbbreviatedSelected($countryAbbreviatedSelected)
    {
        $this->countryAbbreviatedSelected = $countryAbbreviatedSelected;
    }

    public function setLanguageAbbreviatedSelected($languageAbbreviatedSelected)
    {
        $this->lnguageAbbreviatedSelected = $languageAbbreviatedSelected;
    }

    public function index()
    {
        return $this->ManagementStructuralsViewInterface->indexForm($this->rootForm);
    }

    private function managementStructuralsAnalyzisInterfacesClasses(): string
    {
        $return = $this->ManagementStructuralsViewInterface->beginContent();

        $return .= $this->ManagementStructuralsViewInterface->formConfirmInsertInterfacesClasses($this->rootForm);
        $datas = $this->ManagementStructuralsDatas->interfacesClassesManagement();

        foreach ($datas as $value) {
            if ($value['interfacesImplementedType'] === 1) {
                $return .= $this->ManagementStructuralsViewInterface->hasInterface($value["classesName"]);
            } elseif ($value['interfacesImplementedType'] === 2) {
                $return .= $this->ManagementStructuralsViewInterface->hasnoInterface($value["classesName"]);
                //echo "aucune correspondance pour $value[classesName] et aucune interface implémentée<br>";
            } elseif ($value['interfacesImplementedType'] === 3) {
                if ($value["countDb"] === 0) {
                    $return .= $this->ManagementStructuralsViewInterface->insertionNeeded(
                            $value["classesName"],
                            $value["interfacesName"]
                    );
                } else {
                    $return .= $this->ManagementStructuralsViewInterface->noInsertionNeeded($value["classesName"]);
                }
            }
        }
        $return .= $this->ManagementStructuralsViewInterface->endContent();
        return $return;
    }

    public function managementStructuralsAnalyzisInterfacesClassesShow()
    {
        $return = $this->ManagementStructuralsViewInterface->submitReturnManagementAnalyzis($this->rootForm);
        $return .= $this->ManagementStructuralsViewInterface->submitReturnHome($this->rootForm);
        $return .= $this->managementStructuralsAnalyzisInterfacesClasses();
        return $return;
    }

    public function managementStructuralsAnalyzisInterfacesClassesReturn()
    {
        return $this->managementStructuralsAnalyzisInterfacesClasses();
    }

    public function insertInterfacesClasses(): string
    {
        $datas = $this->ManagementStructuralsDatas->interfacesClassesManagement();
        $return = $this->ManagementStructuralsViewInterface->returnInterfacesClassesAnalyzis(
                $this->rootForm,
                "Retour à l'analyse"
        );
        foreach ($datas as $key => $value) {
            if ($value['interfacesImplementedType'] === 3) {
                if ($value["countDb"] === 0) {
                    $classesName = $value['classesName'];
                    $classesPath = $value['classesPath'];
                    $interfacesName = $value['interfacesName'];
                    $interfacesPath = $value['interfacesPath'];
                    $pluginId = $value['pluginId'];
                    $count = $this->ManagementStructuralsDatas->insertInterfacesClasses(
                            $classesName,
                            $classesPath,
                            $interfacesName,
                            $interfacesPath,
                            $pluginId
                    );
                    if ($count !== 0) {
                        $return .= $this->ManagementStructuralsViewInterface->insertInterfacesClassesTrue(
                                $classesName,
                                $interfacesName
                        );
                    } else {
                        $return .= $this->ManagementStructuralsViewInterface->insertInterfacesClassesFalse(
                                $classesName,
                                $interfacesName
                        );
                    }
                }
            }
        }
        return $return;
    }

    private function managementStructuralsAnalyzisMethod($divId): string
    {
        $arrayAutomate = [];
        $return = $this->ManagementStructuralsViewInterface->beginDivId($divId);
        $datas = $this->ManagementStructuralsDatas->managementMethod();
        if (!empty($datas)) {
            $return .= $this->ManagementStructuralsViewInterface->beginForm($this->rootForm);
            $return .= $this->ManagementStructuralsViewInterface->buttonSubmit(
                    "submitInsertMethod",
                    "submitInsertMethod",
                    "Confirmer"
            );
            $checkAll = "Tout cocher";
            $actionSentence = "Veuillez sélectionner les méthodes à insérer";
            $return .= $this->ManagementStructuralsViewInterface->checkAll(
                    $checkAll,
                    $actionSentence
            );
            $i = 0;
            $returnAutomate = $this->ManagementStructuralsViewInterface->automateShowOpen();
            $returnAutomate .= $this->ManagementStructuralsViewInterface->automateDivShow();
            foreach ($datas as $data) {
                $dataString = "$data[methodName],$data[pluginId],$data[interfacesId],$data[className]";
                if ($data['methodAutomate'] === true) {
                    $returnAutomate .= $this->ManagementStructuralsViewInterface->showMethodAutomate(
                            $data['className'],
                            "Classe",
                            $data['methodName'],
                            "Méthode",
                            $and = "et",
                            $dataString,
                            $i
                    );
                    $arrayAutomate[] = $data['className'];
                } else {
                    $return .= $this->ManagementStructuralsViewInterface->showMethodNonAutomate(
                            $i,
                            $data['className'],
                            "Classe",
                            $data['methodName'],
                            "Méthode",
                            $and = "et",
                            $dataString
                    );
                }
                $i++;
            }

            $returnAutomate .= $this->ManagementStructuralsViewInterface->automateDivClose();
            $return .= $this->ManagementStructuralsViewInterface->endForm();
            if (!empty($arrayAutomate)) {
                $return .= $returnAutomate;
            }
            $return .= $this->ManagementStructuralsViewInterface->endDiv();
            return $return;
        } elseif ($datas === null) {
            return "Erreur de type de données";
        } else {
            return "Aucune méthode";
        }
    }

    public function automateMethodShow(): string
    {
        return $this->ManagementStructuralsViewInterface->automateShowOpen();
    }

    public function automateMethodHidde(): string
    {
        return $this->ManagementStructuralsViewInterface->automateHiddeDivOpen();
    }

    public function insertMethod()
    {
        //$return = $this->ManagementStructuralsViewInterface->submitReturnManagementAnalyzis($this->rootForm);
        //$return .= $this->ManagementStructuralsViewInterface->submitReturnHome($this->rootForm);
        $return = $this->ManagementStructuralsViewInterface->beginDivId("contentMethod");
        if ($this->method !== null) {
            $insertMethodsNumberInsert = $this->ManagementStructuralsDatas->insertMethodsNumberInsert($this->method);
            $insertMethodsNumberToInsert = $this->ManagementStructuralsDatas->insertMethodsNumberToInsert($this->method);
            if (($insertMethodsNumberToInsert === $insertMethodsNumberInsert) && ($insertMethodsNumberToInsert !== 0)) {
                $return .= $this->ManagementStructuralsViewInterface->isValidInsertMethod();
            } elseif ($insertMethodsNumberToInsert === 0) {
                $return .= $this->ManagementStructuralsViewInterface->hasNoInsert();
            } else {
                $methodsArray = $this->ManagementStructuralsDatas->insertMethodsSArray($this->method);
                foreach ($methodsArray as $methodArray) {
                    if ($methodArray["status"] === false) {
                        $return .= $this->ManagementStructuralsViewInterface->isNotValidInsertMethod(
                                $methodArray["className"],
                                $methodArray["methodName"]
                        );
                    }
                }
            }
        } else {
            $return .= $this->ManagementStructuralsViewInterface->noMethodSelected();
        }
        $return .= $this->ManagementStructuralsViewInterface->buttonMethodAnalyzis($this->rootForm, "Réanaliser");
        $return .= $this->ManagementStructuralsViewInterface->endDiv();
        return $return;
    }

    public function managementStructuralsAnalyzisMethodShow()
    {
        $return = $this->ManagementStructuralsViewInterface->submitReturnManagementAnalyzis($this->rootForm);
        $return .= $this->ManagementStructuralsViewInterface->submitReturnHome($this->rootForm);
        $return .= $this->managementStructuralsAnalyzisMethod("contentMethod");
        return $return;
    }

    public function managementStructuralsAnalyzisMethodReturn()
    {
        return $this->managementStructuralsAnalyzisMethod("contentMethod");
    }

    public function languagesSlectionInformations()
    {
        $return = $this->countriesLanguagesControllerInterfaces->languagesSlectionInformations();
        return $return;
    }

    public function countriesSlectionInformations()
    {
        $return = $this->countriesLanguagesControllerInterfaces->countriesSlectionInformations($this->countryAbbreviatedSelected);
        return $return;
    }

    public function managementSlugsGroupsShow()
    {
        $return = '';
        //$return .= $this->ManagementStructuralsViewInterface->formCountryLanguage();
        $languagesSlectionInformations = $this->languagesSlectionInformations();

        $return .= $this->ManagementStructuralsViewInterface->submitReturnManagementAnalyzis($this->rootForm);
        $return .= $this->ManagementStructuralsViewInterface->submitReturnHome($this->rootForm);
        $return .= "<p>Veuillez sélectionner les éléments de création du slug group</p>";
        $return .= $this->ManagementStructuralsViewInterface->beginFormSlugGroup($this->rootForm);
        $return .= $this->ManagementStructuralsViewInterface->inputText("Nom slug group", "slugGroup");
        $return .= '<div class="selectionTypesSlugGroup"></div>';
        $return .= "<div class='selectionLanguages'>$languagesSlectionInformations</div>";
        $return .= '<div class="selectionCountries"></div>';
        $return .= '<div class="pluginsForm"></div>';
        $return .= $this->ManagementStructuralsViewInterface->endForm();
        return $return;
    }

    public function managementPluginsShow()
    {
        //$return = "<div id = 'contentPlugins'>";
        $return .= $this->PluginsManagementControllerInterface->selectedPluginsForm(
                $this->countryAbbreviatedSelected, $this->lnguageAbbreviatedSelected
        );
        //$return .= "</div>";
        return $return;
    }

    public function managementTypeSlugGroupShow()
    {

        $return = "";
        $datas = $this->ManagementStructuralsDatas->typesSlugGroup($this->countryLanguage);
        $return .= $this->ManagementStructuralsViewInterface->typesSlugGroupView($datas);
        /*
          $return .= $this->PluginsManagementControllerInterface->selectedPluginsForm(
          $this->countryAbbreviatedSelected,$this->lnguageAbbreviatedSelected
          );
         */
        return $return;
    }
}