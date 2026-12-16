<div id="languagesCountriesTranslationForm">
<div class="languagesTranslationForm"></div>
<div class="countriesTranslationForm"></div>
</div>
<script>
var url_c = <?php echo json_encode($countryLanguageAbbreviated); ?>;
CountriesLanguagesTranslation("plugins/multiLanguage/privates/src/ajax/aj_langues_formulaires_traduction.php", "plugins/multiLanguage/privates/src/ajax/aj_pays_formulaires_traduction.php", ".languagesTranslationForm", "#languagesTranslationForm", ".countriesTranslationForm", "#countriesTranslationForm", "",<?php echo json_encode($group); ?>);
</script>