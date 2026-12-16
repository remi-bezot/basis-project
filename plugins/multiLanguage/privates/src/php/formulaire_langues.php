<div id="languagesCountriesForm">
<div class="languagesForm"></div>
<div class="countriesForm"></div>
</div>
<script>
var url_c = <?php echo json_encode($countryLanguageAbbreviated); ?>;
CountriesLanguagesTranslation("plugins/multiLanguage/privates/src/ajax/aj_langues_formulaires.php", "plugins/multiLanguage/privates/src/ajax/aj_pays_formulaires.php", ".languagesForm", "#languagesForm", ".countriesForm", "#countriesForm");
</script>