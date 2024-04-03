<!DOCTYPE html>
<?php

use Core\dic\classes\DicMetaData;

$metaData = new DicMetaData();
echo $metaData->htmlLang();
?>
<head>
    <meta charset="utf-8">
    <base href="<?php echo $root ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <script src="core/libs/jquery/jquery_dernier.js"></script>
    <?php
    include 'core/libs/jquery/jqueryuimin.php';
    echo'<link rel="stylesheet" href="core/libs/jquery/jquery-ui.min.css">';

    //use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

    $PluginsIncludeFilesController = 'Core\controller\classes\PluginsIncludeFilesController';

    $dic = new \Core\dic\classes\DIC();
    //$dic->setNewArrayInjection();
    //$pluginsIncludeFiles = $dic->resolveDependance($key);
    $pluginsIncludeFiles = $dic->resolveDependance($PluginsIncludeFilesController);
//$countryLanguageAbbreviated = $languageSelected->countryLanguageAbbreviated();
//$countryLanguageId = $languageSelected->countryLanguageId();
//$pluginsIncludeFiles = new PluginsIncludeFiles();
    $pluginsIncludeFiles->setSitePart(1);
    $pluginsIncludeFiles->setStructuralDivision(1);
    $pluginsIncludeFiles->setTypesExtension(2);
    $pluginsIncludeFiles->setUrl($urlTitle);

    [$finalValue] = $pluginsIncludeFiles->elementsPlugin();

    if (!empty($finalValue)) {
        foreach ($finalValue as $key => $value) {
            echo'<script src="' . $value . '"></script>';
        }
        unset($value);
        unset($finalValue);
        //unset($typeExtension);
        unset($key);
    }

    unset($pluginsIncludeFiles);

    //$pluginsIncludeFiles = new PluginsIncludeFiles();
    $dic = new \Core\dic\classes\DIC();
    $pluginsIncludeFiles = $dic->resolveDependance($PluginsIncludeFilesController);
    //$dic->setNewArrayInjection();
    //$pluginsIncludeFiles = $dic->getInstance($key);
    $pluginsIncludeFiles->setSitePart(1);
    $pluginsIncludeFiles->setStructuralDivision(15);
    $pluginsIncludeFiles->setTypesExtension(3);
    $pluginsIncludeFiles->setUrl($urlTitle);

    [$finalValue] = $pluginsIncludeFiles->elementsPlugin();

    if (!empty($finalValue)) {
        foreach ($finalValue as $key => $valeur) {
            include'' . ($valeur) . '';
        }
        unset($valeur);
        unset($finalValue);
        //unset($typeExtension);
        unset($key);
    }

    unset($pluginsIncludeFiles);

    echo $metaData->metaTitle();
    echo $metaData->metaDescription();

    $PluginsIncludeFilesCss = 'Core\model\modelSendDatasController\classes\PluginsIncludeFilesCss';

    $dic = new \Core\dic\classes\DIC();
    $pluginsIncludeFilesCss = $dic->resolveDependance($PluginsIncludeFilesCss);

    $pluginsIncludeFilesCss->setSitePart(1);
    $pluginsIncludeFilesCss->setStructuralDivision(15);
    $pluginsIncludeFilesCss->setTypesExtension(1);
    $pluginsIncludeFilesCss->elementsPluginCss();
    /*
      use Core\model\modelSendDatasController\classes\PluginsIncludeFilesCss;

      $inclusionFilesSystemPluginsCss = new PluginsIncludeFilesCss();
      $inclusionFilesSystemPluginsCss->setSitePart(1);
      $inclusionFilesSystemPluginsCss->setStructuralDivision(15);
      $inclusionFilesSystemPluginsCss->setTypesExtension(1);
      $inclusionFilesSystemPluginsCss->elementsPluginCss();
     */
    //$pluginsIncludeFiles = new PluginsIncludeFiles();
    $dic = new \Core\dic\classes\DIC();
    //$dic->setNewArrayInjection();
    //$pluginsIncludeFiles = $dic->getInstance($key);
    $pluginsIncludeFiles = $dic->resolveDependance($PluginsIncludeFilesController);
    $pluginsIncludeFiles->setSitePart(1);
    $pluginsIncludeFiles->setStructuralDivision(15);
    $pluginsIncludeFiles->setTypesExtension(2);
    $pluginsIncludeFiles->setUrl($urlTitle);

    if ($urlTitle == '') {
        $pluginsIncludeFiles->setMultipleShow(1);
    }

    [$finalValue, $typeExtension] = $pluginsIncludeFiles->elementsPlugin();

    if (!empty($finalValue)) {
        foreach ($finalValue as $key => $value) {
            if ($typeExtension[$key] == 2) {
                echo'<script src="' . $value . '"></script>';
            }
        }
        unset($value);
        unset($finalValue);
        unset($typeExtension);
        unset($key);
    }

    unset($pluginsIncludeFiles);

    if (!empty($metaData->metaCanonical())) {
        echo $metaData->metaCanonical();
        //unset($canonical);
    }
    if (!empty($hreflang_lang)) {
        echo $hreflang_lang;
        unset($hreflang_lang);
    }
    echo $metaData->metaBots();
    ?>
    <link rel="icon" type="image/x-icon" href="core/allFiles/pictures/amacvpav6.ico">
    <script src="core/publics/src/js/menu.js"></script>
</head>