<?php

namespace Core\views\classes;

class PluginsManagementView implements \Core\views\interfaces\PluginsManagementViewInterface
{
    public function submitAddPlugin($rootForm)
    {
        return '<form method="post" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="" />
<input type="submit" name="gestion_pages" value="Ajouter des plugins" />
</form>';
    }

    public function indexActive(
            $rootForm,
            $pluginTranslation,
            $managementPluginId,
            $i,
            $pluginsDefault
    ): string {
        $return = '<div class="content ' . $i . '"><span class="pluginStatusFormateActive">' . $pluginTranslation . '</span>
                    <form method="post" action="' . $rootForm . 'update-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="submit" name="gestion_pages" value="Modifier les plugins" />
</form>';
        if ($pluginsDefault !== 1) {
            $return .= '<form method="post" action="' . $rootForm . 'remove-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="submit" name="gestion_pages" value="supprimer des plugins" />
</form>
<form method="post" class="desactivationPluginForm" action="' . $rootForm . 'desactivate-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitDesactivation" />
<input type="submit" class="desactivationPluginSubmit" name="desactivatePlugin" value="Désactiver le plugin" />
</form>';
        }
        $return .= '<div class="returnPlugin ' . $i . '"></div></div>';
        return $return;
    }

    public function indexInactive(
            $rootForm,
            $pluginTranslation,
            $managementPluginId,
            $i,
            $pluginsDefault
    ): string {
        $return = '<div class="content ' . $i . '"><span class="pluginStatusFormateInactive">' . $pluginTranslation . '</span>
                    <form method="post" action="' . $rootForm . 'update-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="submit" name="gestion_pages" value="Modifier les plugins" />
</form>';
        if ($pluginsDefault !== 1) {
            $return .= '<form method="post" action="' . $rootForm . 'remove-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="submit" name="gestion_pages" value="supprimer des plugins" />
</form>
<form method="post" class="reactivationPluginForm" action="' . $rootForm . 'reactivate-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $managementPluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitReactivation" />
<input type="submit" class = "reactivationPluginSubmit" name="reactivatePlugin" value="Réactiver le plugin" />
</form>';
        }
        $return .= '<div class="returnPlugin ' . $i . '"></div></div>';
        return $return;
    }

    public function removePlugin()
    {
        
    }

    public function desactivate(
            $rootForm,
            $pluginId
    ) {
        return '<form method="post" class = "validateDesactivationForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $pluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitDesactivationConfirm" />
<input type="hidden" class = "pluginId" name="statusPlugin" value="2" />
<input type="submit" class = "validateDesactivationSubmit" name="validateDesactivation" value="Confirmer la désactivation" />
</form>
<form method="post" class="cancelDesactivationForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $pluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitDesactivationCancel" />
<input type="submit" class="cancelDesactivationSubmit"  name="cancelDesactivation" value="Annuler la désactivation" />
</form>';
    }

    public function reactivate(
            $rootForm,
            $pluginId
    ) {
        return '<form method="post" class = "validateReactivationForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $pluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitReactivationConfirm" />
<input type="hidden" class = "pluginId" name="statusPlugin" value="1" />
<input type="submit" class = "validateReactivationSubmit" name="validateReactivation" value="Confirmer la Réactivation" />
</form>
<form method="post" class="cancelDesactivationForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
<input type="hidden" class = "pluginId" name="managementPluginId" value="' . $pluginId . '" />
<input type="hidden" class = "pluginId" name="action" value="submitReactivationCancel" />
<input type="submit" class="cancelDesactivationSubmit" name="cancelReactivation" value="Annuler la désactivation" />
</form>';
    }

    public function formAddPlugin(
            $rootForm,
            $pluginName = null,
            $pluginFolder = null,
            $pluginPath = null,
            $pluginEverytime = null,
            $pluginStatus = null,
            $pluginUrl = null,
            $pluginHome = null
    ) {
        if ($pluginEverytime === "0" OR empty($pluginEverytime)) {
            $returnPluginEverytime = '<p><legend>Plugin toujours présent ? *</legend>
      <input type="radio" name="pluginEverytime" id="pluginEverytimeYes" value="1" />
      <label for="pluginEverytimeYes">Oui</label>
      <input type="radio" name="pluginEverytime" id="pluginEverytimeNo" value="0" checked/>
      <label for="pluginEverytimeNo">Non</label></p>';
        } elseif ($pluginEverytime === "1") {
            $returnPluginEverytime = '<p><legend>Plugin toujours présent ? *</legend>
      <input type="radio" name="pluginEverytime" id="pluginEverytimeYes" value="1" checked/>
      <label for="pluginEverytimeYes">Oui</label>
      <input type="radio" name="pluginEverytime" id="pluginEverytimeNo" value="0"/>
      <label for="pluginEverytimeNo">Non</label></p>';
        }
        unset($pluginEverytime);
        if ($pluginStatus === "1" OR empty($pluginStatus)) {
            $returnPluginStatus = '<p><legend>Plugin actif ? *</legend>
      <input type="radio" name="pluginStatus" id="pluginStatusYes" value="1" checked/>
      <label for="pluginStatusYes">Oui</label>
      <input type="radio" name="pluginStatus" id="pluginStatusNo" value="2"/>
      <label for="pluginStatusNo">Non</label></p>';
        } elseif ($pluginStatus === "2") {
            $returnPluginStatus = '<p><legend>Plugin actif ? *</legend>
      <input type="radio" name="pluginStatus" id="pluginStatusYes" value="1"/>
      <label for="pluginStatusYes">Oui</label>
      <input type="radio" name="pluginStatus" id="pluginStatusNo" value="2" checked/>
      <label for="pluginStatusNo">Non</label></p>';
        }
        unset($pluginStatus);
        if ($pluginHome === "1" OR empty($pluginHome)) {
            $returnPluginHome = '<p><legend>Plugin présent sur l\accueil ? *</legend>
      <input type="radio" name="pluginHome" id="pluginHomeYes" value="1" checked/>
      <label for="pluginHomeYes">Oui</label>
      <input type="radio" name="pluginHome" id="pluginHomeNo" value="0"/>
      <label for="pluginHomeNo">Non</label></p>';
        } elseif ($pluginHome === "2") {
            $returnPluginHome = '<p><legend>Plugin actif ? *</legend>
      <input type="radio" name="pluginHome" id="pluginHomeYes" value="1"/>
      <label for="pluginHomeYes">Oui</label>
      <input type="radio" name="pluginHome" id="pluginHomeNo" value="0" checked/>
      <label for="pluginHomeNo">Non</label></p>';
        }
        unset($pluginHome);
        //$rootForm = "";
        return '<div id = "contentPlugins">
        <form method="post" class = "formAddPluginForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
            <p>La création se fait toujours avec le pays et la langue par défaut</p>
      <p><label for="pluginName">Nom du plugin : *</label>
      <input type="text" class="pluginName 0" id="pluginName" name="pluginName" value = "' . $pluginName . '"/></p>
      <p><label for="pluginUrl">Slug du plugin : *</label>
      <input type="text" class="pluginUrl 0" id="pluginUrl" name="pluginUrl" value = "' . $pluginUrl . '"/></p>
      <p><label for="pluginFolder">Dossier du plugin : *</label>
      <input type="text" id="pluginFolder" name="pluginFolder" value = "' . $pluginFolder . '"/></p>
      <p><label for="pluginPath">Chemin du plugin : *</label>
      <input type="text" id="pluginPath" name="pluginPath" value = "' . $pluginPath . '"/></p>
      ' . $returnPluginEverytime . '
      ' . $returnPluginStatus . '
      ' . $returnPluginHome . '
<input type="hidden" class = "pluginId" name="action" value="submitAddPlugin" />
<input type="hidden" class = "rootForm" name="rootForm" value="' . $rootForm . '" />
<input type="submit" class = "submitAddPluginSubmit" name="addNewPluginConfirm" value="Confirmer l\'ajout" />
</form>
<form method = "post" action = "' . $rootForm . 'management-plugins"><input type="submit" class = "return" name="return" value="Retour voir les plugins" /></form></div>';
    }

    public function nbErrors($nbError)
    {
        return "Il y a $nbError<br>";
    }

    public function pluginNameError()
    {
        return "Des erreurs pour le nom du plugin<br/>";
    }

    public function pluginFolderError()
    {
        return "Des erreurs pour le dossier du plugin<br/>";
    }

    public function pluginPathError()
    {
        return "Des erreurs pour le chemin du plugin<br/>";
    }

    public function pluginEverytimeError()
    {
        return "Des erreurs pour la présence du plugin<br/>";
    }

    public function pluginStatusError()
    {
        return "Des erreurs pour l'état du plugin<br/>";
    }

    public function pluginUrlError()
    {
        return "Des erreurs pour l'url du plugin<br/>";
    }

    public function pluginHomeError()
    {
        return "Des erreurs pour la présence sur l'accueil du plugin<br/>";
    }

    public function returnAfterErrorAddPlugin(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome,
            $rootForm
    ) {
        return '<form method="post" class = "returnAddPluginForm" action="' . $rootForm . 'add-plugins" name="formulaire_gestion_page">
        <input type="hidden" class = "pluginId" name="action" value="returnAddPlugin" />
        <input type="hidden" class = "pluginName" name="pluginName" value="' . $pluginName . '" />
        <input type="hidden" class = "pluginFolder" name="pluginFolder" value="' . $pluginFolder . '" />
        <input type="hidden" class = "pluginPath" name="pluginPath" value="' . $pluginPath . '" />
        <input type="hidden" class = "pluginEverytime" name="pluginEverytime" value="' . $pluginEverytime . '" />
        <input type="hidden" class = "pluginStatus" name="pluginStatus" value="' . $pluginStatus . '" />  
        <input type="hidden" class = "pluginUrl" name="pluginUrl" value="' . $pluginUrl . '" />
        <input type="hidden" class = "pluginHome" name="pluginHome" value="' . $pluginHome . '" />
        <input type="hidden" class = "rootForm" name="rootForm" value="' . $rootForm . '" />
<input type="submit" class = "returnAddPluginSubmit" name="validateReactivation" value="Retour" />
</form>';
    }

    public function addPluginNoError()
    {
        return "no error insert button return add more && show plugins listing && return begin";
    }

    public function addPluginErrorInsert()
    {
        return "Erreur insertion";
    }

    public function addPluginError(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome,
            $rootForm
    ) {
        return $this->returnAfterErrorAddPlugin(
                        $pluginName,
                        $pluginFolder,
                        $pluginPath,
                        $pluginEverytime,
                        $pluginStatus,
                        $pluginUrl,
                        $pluginHome,
                        $rootForm
        );
    }

    public function formListingPlugins($datas)
    {
        $return = '<label for="pluginsForm">Choix du plugin : </label>
        <select id="pluginsForm" name = "pluginsForm">
        <option value="">--Choisissez le plugin--</option>';

        foreach ($datas as $values) {
            if (empty($arrayPlugins[$values['pluginsId']])) {
                $return .= '<option name = "countriesFormOp" value="' . $values['pluginsId'] . '">' . $values['pluginsName'] . '</option>';
                $arrayPlugins[$values['pluginsId']] = 1;
            }
        }
        $return .= '</select>';
        return $return;
    }
}