<?php

declare(strict_types=1);

namespace Core\views\classes;

class ManagementStructuralsView implements \Core\views\interfaces\ManagementStructuralsViewInterface
{
    public function indexForm(
            string $rootForm,
            string $analysisInterfacesClasses = "Analyser les classes et interfaces",
            string $analysisMethod = "Analyser les méthodes dans les classes",
            string $manageSlugGroup = "Gestion des groups de slug",
            string $manageLinkControllerInterfacesSlugGroup = "Gestion des liens entre controller, interfaces et slug group"
    ): string {
        return '<form method="post" action="' . $rootForm . 'management-structurals-analysis-interfaces-classes" name="formulaire_gestion_page">
<input type="hidden" name="action" value="management-structurals-analysis-interfaces-classes" />
<input type="submit" name="gestion_pages" value="' . $analysisInterfacesClasses . '" />
</form>
<form method="post" action="' . $rootForm . 'management-structurals-analysis-method" name="formulaire_gestion_page">
<input type="hidden" name="action" value="management-structurals-analysis-method" />
<input type="submit" name="gestion_pages" value="' . $analysisMethod . '" />
</form>
<form method="post" action="' . $rootForm . 'management-structurals-manage-slug-group" name="formulaire_gestion_page">
<input type="hidden" name="action" value="management-structurals-manage-slug-group" />
<input type="submit" name="gestion_pages" value="' . $manageSlugGroup . '" />
</form>
<form method="post" action="' . $rootForm . 'management-structurals-link-controller-interfaces-slug-group" name="formulaire_gestion_page">
<input type="hidden" name="action" value="management-structurals-link-controller-interfaces-slug-group" />
<input type="submit" name="gestion_pages" value="' . $manageLinkControllerInterfacesSlugGroup . '" />
</form>';
    }

    public function showClassesInterfaces()
    {
        
    }

    public function returnInterfacesClassesAnalyzis(
            $rootForm,
            $analysisInterfacesClasses
    ) {
        return '<form method="post" action="' . $rootForm . 'management-structurals-analysis-interfaces-classes" name="formulaire_gestion_page">
<input type="hidden" name="action" value="management-structurals-analysis-interfaces-classes" />
<input type="submit" name="gestion_pages" value="' . $analysisInterfacesClasses . '" />
</form>';
    }

    public function insertInterfacesClassesTrue(
            string $classesName,
            string $interfaceName
    ): string {
        return "<p>Insertion réalisée avec succès pour la classe <span class='className'>$classesName</span> et l'interface <span class = 'interfaceName'>$interfaceName</span></p>";
    }

    public function insertInterfacesClassesFalse(
            string $classesName,
            string $interfaceName
    ): string {
        return "<p>Insertion échouée pour la classe <span class='className'>$classesName</span> et l'interface <span class = 'interfaceName'>$interfaceName</span></p>";
    }

    public function hasnoInterface(string $classesName): string
    {
        return "<p>Aucune correspondance pour <span class='className'>$classesName</span> et aucune interface implémentée</p>";
    }

    public function hasInterface(string $classesName): string
    {
        return "<p>Aucune correspondance pour <span class='className'>$classesName</span> mais des interfaces implémentées</p>";
    }

    public function insertionNeeded(
            string $classesName,
            string $interfaceName
    ): string {
        return "<p>La classe <span class='className'>$classesName</span> sera insérée dans la base de données avec comme interface <span class = 'interfaceName'>$interfaceName</span></p>";
    }

    public function noInsertionNeeded(string $classesName): string
    {
        return "<p><span class='className'>$classesName</span> déjà présent dans la base de données</p>";
    }

    public function beginContent(): string
    {
        return "<div id='content'>";
    }

    public function endContent(): string
    {
        return "</div>";
    }

    public function formConfirmInsertInterfacesClasses(string $rootForm): string
    {
        return'<form method="post" class="insertInterfacesClassesForm">
            <input type="hidden" name="action" value="gestion_pages" />
            <input type="hidden" name="rootForm" value="' . $rootForm . '" />
<input type="submit" class="insertInterfacesClassesSubmit" name="gestion_pages" value="Insérer les interfaces et classes" />
        </form>';
    }

    public function submitReturnManagementAnalyzis(string $rootForm): string
    {
        return'<form method="post" action="' . $rootForm . 'management-structurals" name="formulaire_gestion_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour à la gestion de la structure" />
</form>';
    }

    public function submitReturnHome(string $rootForm): string
    {
        return'<form method="post" class="returnHomeForm" action = "' . $rootForm . '">
            <input type="hidden" name="action" value="gestion_pages" />
            <input type="hidden" name="rootForm" value="' . $rootForm . '" />
<input type="submit" class="returnHomeSubmit" name="gestion_pages" value="Retour à la partie administration" />
        </form>';
    }

    public function beginForm(string $rootForm): string
    {
        return '<form method="post" class="formInsertMethod" action = "' . $rootForm . '">
                <input type="hidden" name="rootForm" value="' . $rootForm . '"/>';
    }

    public function beginFormSlugGroup(string $rootForm): string
    {
        return '<form method="post" class="formInserSlugGroup" action = "' . $rootForm . '">
                <input type="hidden" name="rootForm" value="' . $rootForm . '"/>';
    }

    public function endForm()
    {
        return '</form>';
    }

    public function buttonSubmit(
            string $class,
            string $name,
            string $buttonValue
    ): string {
        return '<input type="submit" class="' . $class . '" name="' . $name . '" value="' . $buttonValue . '" />
        ';
    }

    public function checkAll(
            string $checkAll,
            string $actionSentence
    ): string {
        return '<p>' . $actionSentence . '</p>
            <div id = "casesGroup">
        <input type="checkbox" id="cocherTout"/><label for="cocherTout">' . $checkAll . '</label>';
    }

    public function showMethodNonAutomate(
            int $i,
            string $className,
            string $sentenceClassName,
            string $methodName,
            string $sentenceMethodName,
            string $and,
            string $dataString
    ): string {
        return '<p><input type="checkbox" id="coding[' . $i . ']" name="method[' . $i . ']" value="' . $dataString . '" />
    <label for="coding[' . $i . ']">' . $sentenceClassName . ' : ' . $className . ' ' . $and . ' ' . $sentenceMethodName . ' : ' . $methodName . '</label></p>';
    }

    public function showMethodAutomate(
            string $className,
            string $sentenceClassName,
            string $methodName,
            string $sentenceMethodName,
            string $and,
            string $dataString,
            int $i
    ): string {
        return '<p><input type = "hidden" class = "automateMethod" name = "method[' . $i . ']" value = "' . $dataString . '"></input>' . $sentenceClassName . ' : ' . $className . ' ' . $and . ' ' . $sentenceMethodName . ' : ' . $methodName . '</p>';
    }

    public function automateDivShow(): string
    {
        return "<div id = 'showAutomate'>";
    }

    public function automateShowOpen(): string
    {
        return "<input type = 'button' id = 'automateButtonShow' value = 'Voir les méthodes automatiquement insérées'/>";
    }

    public function automateHiddeDivOpen(): string
    {
        return "<input type = 'button' id = 'automateButtonHidde' value = 'Ne plus voir les méthodes automatiquement insérées'/>";
    }

    public function automateDivClose(): string
    {
        return "</div>";
    }

    public function isValidInsertMethod()
    {
        return "Insertion réalisée avec succès";
    }

    public function isNotValidInsertMethod(
            $className,
            $methodName
    ) {
        return "La méthode $methodName n'a pas été insérée pour la classe $className<br>";
    }

    public function hasNoInsert()
    {
        return "<p>Aucune méthode à insérer</p>";
    }

    public function noMethodSelected()
    {
        return "<p>Aucune sélection effectuée, aucune méthode insérée.</p>";
    }

    public function beginDivId($divId)
    {
        return"<div id = '$divId'>";
    }

    public function endDiv(): string
    {
        return '</div>';
    }

    public function buttonMethodAnalyzis(
            $rootForm,
            $analysisMethod
    ) {
        return'<form method="post" class="formReturnAnalyzisMethod" action="' . $rootForm . 'management-structurals-analysis-method" name="formulaire_gestion_page">
<input type="hidden" name="action" value="returnMethodAnalyzis" />
<input type="hidden" name="rootForm" value="' . $rootForm . '" />
<input type="submit" class="buttonReturnAnalyzisMethod" name="gestion_pages" value="' . $analysisMethod . '" />
</form>';
    }

    public function inputText(
            $text,
            $name
    ) {
        return "<p><label for=$name>$text<input type = 'text' name = $name id = $name /></label></p>";
    }

    public function typesSlugGroupView($datas)
    {
        $return = '<label for="typeForm">Choix du type : </label>
        <select id="typeForm" name = "typeForm">
        <option value="">--Choisissez le type--</option>';

        foreach ($datas as $values) {
            if (empty($arrayTypeSlugGroup[$values['typeId']])) {
                $return .= '<option name = "typeFormOp" value="' . $values['typeId'] . '">' . $values['typeName'] . '</option>';
                $arrayTypeSlugGroup[$values['typeId']] = 1;
            }
        }
        $return .= '</select>';
        return $return;
    }
}